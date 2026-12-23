<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use App\Support\DatabaseHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class CrossDatabaseAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_helper_returns_expected_driver_syntax(): void
    {
        $this->assertEquals("TO_CHAR(created_at, 'YYYY-MM')", DatabaseHelper::expressionForDriver('pgsql'));
        $this->assertEquals("strftime('%Y-%m', created_at)", DatabaseHelper::expressionForDriver('sqlite'));
        $this->assertEquals("DATE_FORMAT(created_at, '%Y-%m')", DatabaseHelper::expressionForDriver('mysql'));
        $this->assertEquals("DATE_FORMAT(created_at, '%Y-%m')", DatabaseHelper::expressionForDriver('mariadb'));

        $activeDriver = DB::connection()->getDriverName();
        $expr = DatabaseHelper::formatYearMonth('created_at');
        $this->assertEquals(DatabaseHelper::expressionForDriver($activeDriver), $expr);
    }

    public function test_superadmin_dashboard_aggregates_revenue_and_users_without_dialect_errors(): void
    {
        // 1. Create superadmin
        $superadmin = User::factory()->create([
            'role' => 'superadmin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // 2. Create client users at specific months
        $client1 = User::factory()->create([
            'role' => 'client',
            'created_at' => now()->startOfMonth()->addDays(2),
        ]);
        $client2 = User::factory()->create([
            'role' => 'client',
            'created_at' => now()->startOfMonth()->addDays(3),
        ]);
        $client3 = User::factory()->create([
            'role' => 'client',
            'created_at' => now()->subMonth()->startOfMonth()->addDays(2),
        ]);

        // 3. Create transactions with various statuses across months
        // Current month: 1 paid (150,000), 1 pending (50,000)
        $tx1 = Transaction::create([
            'id' => Str::uuid()->toString(),
            'order_id' => 'TX-TEST-001',
            'user_id' => $client1->id,
            'type' => 'purchase',
            'subtotal' => 150000,
            'ppn' => 0,
            'total' => 150000,
            'credit_used' => 0,
            'final_amount' => 150000,
            'status' => 'paid',
        ]);
        $tx1->created_at = now()->startOfMonth()->addDays(2);
        $tx1->save();

        $tx2 = Transaction::create([
            'id' => Str::uuid()->toString(),
            'order_id' => 'TX-TEST-002',
            'user_id' => $client2->id,
            'type' => 'purchase',
            'subtotal' => 50000,
            'ppn' => 0,
            'total' => 50000,
            'credit_used' => 0,
            'final_amount' => 50000,
            'status' => 'pending',
        ]);
        $tx2->created_at = now()->startOfMonth()->addDays(3);
        $tx2->save();

        // Previous month: 1 paid (300,000)
        $tx3 = Transaction::create([
            'id' => Str::uuid()->toString(),
            'order_id' => 'TX-TEST-003',
            'user_id' => $client3->id,
            'type' => 'purchase',
            'subtotal' => 300000,
            'ppn' => 0,
            'total' => 300000,
            'credit_used' => 0,
            'final_amount' => 300000,
            'status' => 'paid',
        ]);
        $tx3->created_at = now()->subMonth()->startOfMonth()->addDays(2);
        $tx3->save();

        $client3->created_at = now()->subMonth()->startOfMonth()->addDays(2);
        $client3->save();

        // 4. Request dashboard
        $response = $this->actingAs($superadmin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('months');
        $response->assertViewHas('revenueData');
        $response->assertViewHas('userData');

        $revenueData = $response->viewData('revenueData');
        $userData = $response->viewData('userData');

        // The last index (11) is current month
        $this->assertEquals(150000, $revenueData[11], 'Current month revenue must sum only paid transactions');

        // The second to last index (10) is previous month
        $this->assertEquals(300000, $revenueData[10], 'Previous month revenue must reflect paid transaction total');

        // Verify user counts
        $this->assertEquals(2, $userData[11], 'Current month should have 2 clients');
        $this->assertEquals(1, $userData[10], 'Previous month should have 1 client');
    }

    public function test_analytics_query_executes_on_postgresql_connection_if_configured(): void
    {
        try {
            DB::connection('pgsql')->getPdo();
        } catch (\Throwable $e) {
            $this->markTestSkipped('PostgreSQL is not reachable in this test environment: ' . $e->getMessage());
        }

        $monthExpr = DatabaseHelper::formatYearMonth('created_at', 'pgsql');
        $this->assertEquals("TO_CHAR(created_at, 'YYYY-MM')", $monthExpr);

        $results = DB::connection('pgsql')->table('transactions')
            ->select(
                DB::raw("{$monthExpr} as month"),
                DB::raw("SUM(CASE WHEN status = 'paid' THEN total ELSE 0 END) as revenue"),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $this->assertNotNull($results);

        $userResults = DB::connection('pgsql')->table('users')
            ->select(
                DB::raw("{$monthExpr} as month"),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->where('role', 'client')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $this->assertNotNull($userResults);
    }
}

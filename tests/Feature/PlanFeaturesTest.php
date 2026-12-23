<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ServicePlan;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PlanFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_plan_features_cast()
    {
        $service = Service::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Test Service',
            'description' => 'Test Description',
        ]);

        $plan = ServicePlan::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'service_id' => $service->id,
            'name' => 'Test Plan',
            'price' => 10,
            'duration_months' => 1,
            'currency' => 'USD',
            'features' => ['Feature 1', 'Feature 2'],
        ]);

        $this->assertIsArray($plan->features);
        $this->assertEquals('Feature 1', $plan->features[0]);
    }
}

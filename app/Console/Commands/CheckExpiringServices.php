<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:check-expiring-services')]
#[Description('Command description')]
class CheckExpiringServices extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiringServices = \App\Models\AkunService::where('status', 'active')
            ->where('active_until', '<=', now()->addDays(5))
            ->where('active_until', '>', now())
            ->get();

        foreach ($expiringServices as $service) {
            $daysLeft = now()->diffInDays($service->active_until, false);
            
            // Avoid duplicate notifications for today
            $exists = \App\Models\Notification::where('user_id', $service->user_id)
                ->where('title', 'LIKE', '%' . $service->service->name . '%')
                ->whereDate('created_at', now())
                ->exists();

            if (!$exists) {
                \App\Models\Notification::create([
                    'user_id' => $service->user_id,
                    'title' => __('Service Expiring Soon: :name', ['name' => $service->service->name]),
                    'message' => __('Your service :name will expire in :days days. Please renew it soon to avoid interruption.', [
                        'name' => $service->service->name,
                        'days' => $daysLeft
                    ]),
                    'type' => 'warning',
                ]);

                // Here we would dispatch the WebSocket event
                // event(new \App\Events\ServiceExpiring($service->user_id, $service->service->name));
            }
        }

        $this->info('Checked ' . $expiringServices->count() . ' services.');
    }
}

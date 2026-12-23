<?php

namespace App\Actions\Tenant;

use App\Enums\SubscriptionStatus;
use App\Enums\TenantStatus;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class ExtendTenantTrialAction
{
    public function handle(User $actor, Tenant $tenant, int $days, string $reason): void
    {
        Gate::forUser($actor)->authorize('access-platform-admin');

        DB::transaction(function () use ($actor, $tenant, $days, $reason): void {
            $tenant = Tenant::query()->lockForUpdate()->findOrFail($tenant->getKey());
            $subscription = $tenant->subscription()->lockForUpdate()->first();
            if ($tenant->status !== TenantStatus::Active || ! $subscription ||
                $subscription->status !== SubscriptionStatus::Trialing) {
                throw ValidationException::withMessages([
                    'subscription' => 'Somente empresas ativas em período de teste podem receber prorrogação.',
                ]);
            }

            $now = now();
            $previous = $subscription->trial_ends_at;
            $base = $previous && $previous->greaterThan($now) ? $previous : $now;
            $subscription->trial_ends_at = $base->copy()->addDays($days);
            if (! $subscription->started_at || $subscription->started_at->greaterThan($now)) {
                $subscription->started_at = $now;
            }
            $subscription->save();

            DB::table('tenant_trial_extensions')->insert([
                'tenant_id' => $tenant->getKey(),
                'actor_user_id' => $actor->getKey(),
                'previous_trial_ends_at' => $previous,
                'new_trial_ends_at' => $subscription->trial_ends_at,
                'reason' => $reason,
                'created_at' => $now,
            ]);
        }, attempts: 5);
    }
}

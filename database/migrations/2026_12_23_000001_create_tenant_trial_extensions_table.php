<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenant_trial_extensions', function (Blueprint $table): void {
            $table->id();
            $table->uuid('tenant_id')->index();
            $table->uuid('actor_user_id');
            $table->timestamp('previous_trial_ends_at')->nullable();
            $table->timestamp('new_trial_ends_at');
            $table->text('reason');
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenant_trial_extensions');
    }
};

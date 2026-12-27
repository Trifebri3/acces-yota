<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('user_id', 36)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('access_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('core_user_id')->unique();
            $table->string('yota_id', 30)->index();
            $table->string('full_name', 150);
            $table->string('email', 190)->unique();
            $table->text('avatar_url')->nullable();
            $table->string('organization_unit', 120)->default('Tim Eksekutif SIYOTA');
            $table->string('job_title', 120)->default('Executive Staff');
            $table->string('internal_role', 40)->default('internal_user')->index();
            $table->json('granted_apps')->nullable();
            $table->string('account_status', 30)->default('active')->index();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('app_shortcuts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('core_user_id')->index();
            $table->string('app_code', 30);
            $table->boolean('is_favorite')->default(false);
            $table->unsignedInteger('open_count')->default(0);
            $table->timestamp('last_opened_at')->nullable();
            $table->timestamps();

            $table->unique(['core_user_id', 'app_code']);
        });

        Schema::create('workspace_notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('core_user_id')->index();
            $table->string('source_app', 30)->index();
            $table->string('category', 40);
            $table->string('title', 180);
            $table->text('body')->nullable();
            $table->string('action_url', 500)->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('login_audit_trails', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('core_user_id')->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 300)->nullable();
            $table->string('auth_method', 40)->default('oidc_google');
            $table->timestamp('logged_in_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_audit_trails');
        Schema::dropIfExists('workspace_notifications');
        Schema::dropIfExists('app_shortcuts');
        Schema::dropIfExists('access_users');
        Schema::dropIfExists('sessions');
    }
};

<?php

namespace Tests\Feature;

use App\Models\AccessUser;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_can_view_internal_gate_and_oidc_redirect_works(): void
    {
        $this->get('/')->assertOk();

        $resp = $this->get('/auth/login');
        $resp->assertRedirect();
        $this->assertStringContainsString('client_id=yota-access', (string) $resp->headers->get('Location'));
        $this->assertStringContainsString('code_challenge_method=S256', (string) $resp->headers->get('Location'));
    }

    public function test_admin_can_launch_app_toggle_favorite_and_manage_user_access(): void
    {
        $admin = AccessUser::where('email', 'trifebriansah321@gmail.com')->firstOrFail();
        $staff = AccessUser::where('email', 'eva.salsabila@siyota.or.id')->firstOrFail();

        $this->actingAs($admin)->get('/')->assertOk();
        $this->actingAs($admin)->post('/apps/form/favorite')->assertRedirect();
        $this->actingAs($admin)->get('/launch/form')->assertRedirect(config('yota.apps.2.sso_launch_url'));

        $this->actingAs($admin)->patch("/admin/users/{$staff->id}", [
            'internal_role' => 'form_manager',
            'account_status' => 'active',
            'granted_apps' => ['form', 'p', 'adm'],
        ])->assertRedirect();

        $this->assertSame('form_manager', $staff->fresh()->internal_role);
        $this->assertSame(['form', 'p', 'adm'], $staff->fresh()->granted_apps);
    }
}

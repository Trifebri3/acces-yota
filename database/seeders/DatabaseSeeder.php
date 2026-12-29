<?php

namespace Database\Seeders;

use App\Models\AccessUser;
use App\Models\WorkspaceNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tri = AccessUser::updateOrCreate(
            ['email' => 'trifebriansah321@gmail.com'],
            [
                'core_user_id' => (string) Str::uuid(),
                'yota_id' => 'YT-000001',
                'full_name' => 'Tri Febriansyah',
                'organization_unit' => 'Board & Executive',
                'job_title' => 'Executive Director',
                'internal_role' => 'super_admin',
                'granted_apps' => ['adm', 'p', 'form', 'hub', 'edu', 'os'],
                'account_status' => 'active',
            ]
        );

        AccessUser::updateOrCreate(
            ['email' => 'eva.salsabila@siyota.or.id'],
            [
                'core_user_id' => (string) Str::uuid(),
                'yota_id' => 'YT-000101',
                'full_name' => 'Eva Salsabila',
                'organization_unit' => 'Project Management',
                'job_title' => 'Project Officer',
                'internal_role' => 'executive_staff',
                'granted_apps' => ['adm', 'p', 'form', 'os', 'hub'],
                'account_status' => 'active',
            ]
        );

        WorkspaceNotification::firstOrCreate(
            ['core_user_id' => $tri->core_user_id, 'title' => '2 Surat Menunggu Tanda Tangan Digital di ADM'],
            [
                'source_app' => 'adm',
                'category' => 'signature_required',
                'body' => 'Surat Audiensi BPBD Kab. Bandung & Surat Percepatan PFmuda 2026 menunggu tanda tangan Ed25519.',
                'action_url' => 'https://adm.siyota.or.id/dashboard',
            ]
        );

        WorkspaceNotification::firstOrCreate(
            ['core_user_id' => $tri->core_user_id, 'title' => '5 Pendaftar Baru MAGANG SIYOTA 2027 di FORM'],
            [
                'source_app' => 'form',
                'category' => 'review_required',
                'body' => 'Tahap 01 Registration membutuhkan verifikasi berkas administrasi untuk lanjut ke Tahap 03 Interview.',
                'action_url' => 'https://form.siyota.or.id',
            ]
        );
    }
}

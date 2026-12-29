<?php

return [
    'core_api_url' => rtrim((string) env('YOTA_CORE_API_URL', 'https://core.siyota.or.id/api/v1'), '/'),

    'keycloak' => [
        'base_url' => rtrim((string) env('KEYCLOAK_BASE_URL', 'https://core.siyota.or.id'), '/'),
        'realm' => (string) env('KEYCLOAK_REALM', 'yota'),
        'client_id' => (string) env('KEYCLOAK_CLIENT_ID', 'yota-access'),
        'client_secret' => (string) env('KEYCLOAK_CLIENT_SECRET', ''),
        'redirect_uri' => (string) env('KEYCLOAK_REDIRECT_URI', 'https://access.siyota.or.id/auth/callback'),
        'idp_hint' => (string) env('KEYCLOAK_IDP_HINT', 'google'),
    ],

    'apps' => [
        [
            'code' => 'adm',
            'name' => 'ADM',
            'full_name' => 'SIYOTA ADM',
            'tagline' => 'Surat & administrasi digital',
            'category' => 'Internal Workspace',
            'url' => (string) env('SIYOTA_APP_ADM_URL', 'https://adm.siyota.or.id'),
            'sso_launch_url' => rtrim((string) env('SIYOTA_APP_ADM_URL', 'https://adm.siyota.or.id'), '/').'/auth/yota/redirect',
        ],
        [
            'code' => 'p',
            'name' => 'P',
            'full_name' => 'SIYOTA Short Link',
            'tagline' => 'Pemendek tautan & QR Code',
            'category' => 'Internal Workspace',
            'url' => (string) env('SIYOTA_APP_P_URL', 'https://p.siyota.or.id'),
            'sso_launch_url' => rtrim((string) env('SIYOTA_APP_P_URL', 'https://p.siyota.or.id'), '/').'/auth/login',
        ],
        [
            'code' => 'form',
            'name' => 'FORM',
            'full_name' => 'SIYOTA Form & Workflow',
            'tagline' => 'Form builder & alur seleksi',
            'category' => 'Internal Workspace',
            'url' => (string) env('SIYOTA_APP_FORM_URL', 'https://form.siyota.or.id'),
            'sso_launch_url' => rtrim((string) env('SIYOTA_APP_FORM_URL', 'https://form.siyota.or.id'), '/').'/auth/login',
        ],
        [
            'code' => 'hub',
            'name' => 'HUB',
            'full_name' => 'YOTA Hub',
            'tagline' => 'Komunitas & keanggotaan',
            'category' => 'Ecosystem',
            'url' => (string) env('SIYOTA_APP_HUB_URL', 'https://hub.siyota.or.id'),
            'sso_launch_url' => rtrim((string) env('SIYOTA_APP_HUB_URL', 'https://hub.siyota.or.id'), '/').'/auth/login',
        ],
        [
            'code' => 'edu',
            'name' => 'EDU',
            'full_name' => 'YOTA EDU',
            'tagline' => 'Learning platform & sertifikat',
            'category' => 'Ecosystem',
            'url' => (string) env('SIYOTA_APP_EDU_URL', 'https://edu.siyota.or.id'),
            'sso_launch_url' => rtrim((string) env('SIYOTA_APP_EDU_URL', 'https://edu.siyota.or.id'), '/').'/auth/login',
        ],
        [
            'code' => 'os',
            'name' => 'OS',
            'full_name' => 'YOTA OS',
            'tagline' => 'Project & field operations',
            'category' => 'Ecosystem',
            'url' => (string) env('SIYOTA_APP_OS_URL', 'https://os.siyota.or.id'),
            'sso_launch_url' => rtrim((string) env('SIYOTA_APP_OS_URL', 'https://os.siyota.or.id'), '/').'/auth/yota/redirect',
        ],
    ],
];

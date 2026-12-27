<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AccessUser;
use App\Models\LoginAuditTrail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AccessSsoController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $state = Str::random(40);
        $nonce = Str::random(40);
        $codeVerifier = Str::random(64);
        $codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');

        $request->session()->put([
            'access_oidc_state' => $state,
            'access_oidc_nonce' => $nonce,
            'access_oidc_code_verifier' => $codeVerifier,
        ]);

        $kc = config('yota.keycloak');
        $params = [
            'client_id' => $kc['client_id'],
            'redirect_uri' => $kc['redirect_uri'],
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => $state,
            'nonce' => $nonce,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'kc_idp_hint' => $kc['idp_hint'] ?: 'google',
        ];

        $authUrl = sprintf(
            '%s/realms/%s/protocol/openid-connect/auth?%s',
            $kc['base_url'],
            $kc['realm'],
            http_build_query($params)
        );

        return redirect()->away($authUrl);
    }

    public function callback(Request $request): RedirectResponse
    {
        $expectedState = $request->session()->pull('access_oidc_state');
        $expectedNonce = $request->session()->pull('access_oidc_nonce');
        $codeVerifier = $request->session()->pull('access_oidc_code_verifier');

        abort_if(! $expectedState || $request->query('state') !== $expectedState, 403, 'Invalid OIDC state.');
        abort_if(! $request->filled('code'), 400, 'Missing authorization code.');

        $kc = config('yota.keycloak');
        $tokenResponse = Http::asForm()->timeout(10)->post(
            sprintf('%s/realms/%s/protocol/openid-connect/token', $kc['base_url'], $kc['realm']),
            [
                'grant_type' => 'authorization_code',
                'client_id' => $kc['client_id'],
                'client_secret' => $kc['client_secret'],
                'redirect_uri' => $kc['redirect_uri'],
                'code' => $request->query('code'),
                'code_verifier' => $codeVerifier,
            ]
        );

        abort_unless($tokenResponse->successful(), 401, 'OIDC token exchange failed.');

        $tokens = $tokenResponse->json();
        $accessToken = (string) ($tokens['access_token'] ?? '');
        $idToken = (string) ($tokens['id_token'] ?? '');
        $idClaims = $this->decodeJwtPayload($idToken);

        if ($expectedNonce && isset($idClaims['nonce']) && $idClaims['nonce'] !== $expectedNonce) {
            abort(403, 'Invalid OIDC nonce.');
        }

        $info = Http::withToken($accessToken)->timeout(5)
            ->get(sprintf('%s/realms/%s/protocol/openid-connect/userinfo', $kc['base_url'], $kc['realm']))
            ->throw()
            ->json();

        $coreMe = Http::withToken($accessToken)->acceptJson()->timeout(5)
            ->get(config('yota.core_api_url').'/me');
        $coreData = $coreMe->successful() ? $coreMe->json('data') : [];

        $coreUserId = (string) ($coreData['id'] ?? Str::uuid());
        $existing = AccessUser::where('core_user_id', $coreUserId)->orWhere('email', $info['email'])->first();

        $user = AccessUser::updateOrCreate(
            ['core_user_id' => $existing?->core_user_id ?? $coreUserId],
            [
                'yota_id' => (string) ($coreData['yota_id'] ?? $info['yota_id'] ?? 'YT-INTERNAL'),
                'full_name' => (string) ($coreData['full_name'] ?? $info['name'] ?? $info['email']),
                'email' => (string) $info['email'],
                'avatar_url' => (string) ($info['picture'] ?? $coreData['avatar_url'] ?? '') ?: null,
                'granted_apps' => $existing?->granted_apps ?? ['adm', 'p', 'form', 'hub', 'edu', 'os'],
                'account_status' => (string) ($coreData['account_status'] ?? 'active'),
                'last_login_at' => now(),
            ]
        );

        abort_if($user->account_status !== 'active', 403, 'Akun internal SIYOTA Anda sedang tidak aktif.');

        Auth::login($user, remember: true);
        $request->session()->regenerate();
        $request->session()->put([
            'access_oidc_sub' => (string) $info['sub'],
            'access_oidc_sid' => (string) ($idClaims['sid'] ?? ''),
            'access_oidc_access_token' => Crypt::encryptString($accessToken),
            'access_oidc_id_token' => $idToken !== '' ? Crypt::encryptString($idToken) : null,
        ]);

        LoginAuditTrail::create([
            'core_user_id' => $user->core_user_id,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 280),
            'auth_method' => 'oidc_google',
            'logged_in_at' => now(),
        ]);

        return redirect()->route('access.workspace')
            ->with('flash_success', "Selamat datang di SIYOTA Internal Workspace, {$user->full_name}!");
    }

    public function demoLogin(Request $request): RedirectResponse
    {
        abort_unless(app()->environment(['local', 'testing']), 403);

        $user = AccessUser::where('email', 'trifebriansah321@gmail.com')->first()
            ?? AccessUser::firstOrFail();

        $user->update(['last_login_at' => now()]);
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        LoginAuditTrail::create([
            'core_user_id' => $user->core_user_id,
            'ip_address' => $request->ip(),
            'user_agent' => 'Local Demo',
            'auth_method' => 'demo_local',
            'logged_in_at' => now(),
        ]);

        return redirect()->route('access.workspace')
            ->with('flash_success', "Masuk mode demo lokal sebagai {$user->full_name} ({$user->yota_id}).");
    }

    public function backchannelLogout(Request $request): Response
    {
        $logoutToken = (string) $request->input('logout_token', '');
        abort_if($logoutToken === '', 400, 'Missing logout_token.');
        $claims = $this->decodeJwtPayload($logoutToken);
        if (! empty($claims['sid'])) {
            Cache::put("oidc_revoked_sid:{$claims['sid']}", true, now()->addHours(12));
        }
        if (! empty($claims['sub'])) {
            Cache::put("oidc_revoked_sub:{$claims['sub']}", true, now()->addHours(12));
        }

        return response('', 204);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('access.workspace')
            ->with('flash_success', 'Anda telah keluar dari SIYOTA Internal Workspace.');
    }

    private function decodeJwtPayload(string $jwt): array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            return [];
        }
        $decoded = base64_decode(strtr($parts[1], '-_', '+/'), true);

        return is_string($decoded) ? (json_decode($decoded, true) ?? []) : [];
    }
}

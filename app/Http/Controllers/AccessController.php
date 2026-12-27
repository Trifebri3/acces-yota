<?php

namespace App\Http\Controllers;

use App\Models\AccessUser;
use App\Models\AppShortcut;
use App\Models\LoginAuditTrail;
use App\Models\WorkspaceNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AccessController extends Controller
{
    public function workspace(Request $request): Response|RedirectResponse
    {
        $user = $request->user();
        $nextApp = (string) $request->query('next', '');

        if ($nextApp !== '') {
            $request->session()->put('access_next_app', $nextApp);
        }

        if ($user && $request->session()->has('access_next_app')) {
            $target = (string) $request->session()->pull('access_next_app');
            if ($user->hasAppAccess($target)) {
                return $this->launch($request, $target);
            }
        }

        $allApps = collect(config('yota.apps', []));

        if (! $user) {
            return Inertia::render('Workspace', [
                'apps' => [],
                'recentApps' => [],
                'notifications' => [],
            ]);
        }

        $shortcuts = AppShortcut::where('core_user_id', $user->core_user_id)
            ->get()
            ->keyBy('app_code');

        $grantedApps = $allApps
            ->filter(fn (array $app) => $user->hasAppAccess($app['code']))
            ->map(function (array $app) use ($shortcuts) {
                $sc = $shortcuts->get($app['code']);

                return [
                    ...$app,
                    'is_favorite' => (bool) ($sc?->is_favorite ?? false),
                    'open_count' => (int) ($sc?->open_count ?? 0),
                    'last_opened_at' => $sc?->last_opened_at?->diffForHumans(),
                ];
            })
            ->values();

        $recentApps = $grantedApps
            ->filter(fn (array $a) => $a['open_count'] > 0)
            ->sortByDesc('open_count')
            ->take(4)
            ->values();

        $notifications = WorkspaceNotification::where('core_user_id', $user->core_user_id)
            ->latest()
            ->limit(5)
            ->get();

        return Inertia::render('Workspace', [
            'apps' => $grantedApps,
            'recentApps' => $recentApps,
            'notifications' => $notifications,
        ]);
    }

    public function launch(Request $request, string $code): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->hasAppAccess($code), 403, 'Anda tidak memiliki izin ke aplikasi ini.');

        $app = collect(config('yota.apps', []))->firstWhere('code', $code);
        abort_unless($app !== null, 404);

        $shortcut = AppShortcut::firstOrCreate(
            ['core_user_id' => $user->core_user_id, 'app_code' => $code],
            ['is_favorite' => false, 'open_count' => 0]
        );
        $shortcut->increment('open_count');
        $shortcut->update(['last_opened_at' => now()]);

        // Langsung arahkan ke endpoint SSO aplikasi target agar 1x login otomatis masuk tanpa login ulang
        return redirect()->away($app['sso_launch_url'] ?? $app['url']);
    }

    public function toggleFavorite(Request $request, string $code): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->hasAppAccess($code), 403);

        $shortcut = AppShortcut::firstOrCreate(
            ['core_user_id' => $user->core_user_id, 'app_code' => $code],
            ['is_favorite' => false, 'open_count' => 0]
        );
        $shortcut->update(['is_favorite' => ! $shortcut->is_favorite]);

        return back();
    }

    public function account(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null, 401);

        return Inertia::render('Account', [
            'loginHistory' => LoginAuditTrail::where('core_user_id', $user->core_user_id)
                ->latest('logged_in_at')
                ->limit(15)
                ->get(),
            'allApps' => config('yota.apps', []),
        ]);
    }

    public function notifications(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null, 401);

        return Inertia::render('Notifications', [
            'notifications' => WorkspaceNotification::where('core_user_id', $user->core_user_id)
                ->latest()
                ->get(),
        ]);
    }

    public function markNotificationRead(Request $request, WorkspaceNotification $notification): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $notification->core_user_id === $user->core_user_id, 403);

        $notification->update(['read_at' => now()]);

        return back();
    }

    public function admin(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user !== null && $user->isInternalAdmin(), 403, 'Hanya Admin Internal SIYOTA yang berhak mengakses halaman ini.');

        return Inertia::render('Admin', [
            'users' => AccessUser::orderBy('full_name')->get(),
            'allApps' => config('yota.apps', []),
            'roleOptions' => [
                ['value' => 'super_admin', 'label' => 'Super Administrator'],
                ['value' => 'executive_director', 'label' => 'Executive Director'],
                ['value' => 'executive_staff', 'label' => 'Executive Staff'],
                ['value' => 'app_admin', 'label' => 'Application Administrator'],
                ['value' => 'form_manager', 'label' => 'Form Manager'],
                ['value' => 'reviewer', 'label' => 'Reviewer'],
                ['value' => 'internal_user', 'label' => 'General Internal User'],
            ],
        ]);
    }

    public function updateUserAccess(Request $request, AccessUser $targetUser): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user !== null && $user->isInternalAdmin(), 403);

        $validated = $request->validate([
            'internal_role' => ['required', Rule::in(['super_admin', 'executive_director', 'executive_staff', 'app_admin', 'form_manager', 'reviewer', 'internal_user'])],
            'account_status' => ['required', Rule::in(['active', 'suspended', 'deactivated'])],
            'granted_apps' => ['array'],
            'granted_apps.*' => ['string', Rule::in(['adm', 'p', 'form', 'hub', 'edu', 'os'])],
        ]);

        $targetUser->update([
            'internal_role' => $validated['internal_role'],
            'account_status' => $validated['account_status'],
            'granted_apps' => array_values($validated['granted_apps'] ?? []),
        ]);

        return back()->with('flash_success', "Akses internal {$targetUser->full_name} berhasil diperbarui.");
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\WorkspaceNotification;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'core_user_id' => $user->core_user_id,
                    'yota_id' => $user->yota_id,
                    'full_name' => $user->full_name,
                    'email' => $user->email,
                    'avatar_url' => $user->avatar_url,
                    'organization_unit' => $user->organization_unit,
                    'job_title' => $user->job_title,
                    'internal_role' => $user->internal_role,
                    'granted_apps' => $user->granted_apps ?? [],
                    'is_admin' => $user->isInternalAdmin(),
                ] : null,
            ],
            'unreadCount' => $user
                ? WorkspaceNotification::where('core_user_id', $user->core_user_id)->whereNull('read_at')->count()
                : 0,
            'flash' => [
                'success' => fn () => $request->session()->get('flash_success'),
                'error' => fn () => $request->session()->get('flash_error'),
            ],
            'demoAuthEnabled' => app()->environment(['local', 'testing']),
        ];
    }
}

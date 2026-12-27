<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AccessUser extends Authenticatable
{
    use HasUuids;

    protected $table = 'access_users';

    protected $fillable = [
        'core_user_id',
        'yota_id',
        'full_name',
        'email',
        'avatar_url',
        'organization_unit',
        'job_title',
        'internal_role',
        'granted_apps',
        'account_status',
        'last_login_at',
    ];

    protected $hidden = ['remember_token'];

    protected function casts(): array
    {
        return [
            'granted_apps' => 'array',
            'last_login_at' => 'datetime',
        ];
    }

    public function isInternalAdmin(): bool
    {
        return in_array($this->internal_role, ['super_admin', 'executive_director', 'app_admin'], true);
    }

    public function hasAppAccess(string $code): bool
    {
        if ($this->internal_role === 'super_admin') {
            return true;
        }

        return in_array($code, $this->granted_apps ?? [], true);
    }
}

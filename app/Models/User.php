<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasPermissions;
use Laravel\Sanctum\HasApiTokens;

use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;


use App\Traits\Auditable;

/**
 * @method bool can(string $permission)
 * @method bool hasRole(string $role)
 * @method \Illuminate\Support\Collection getAllPermissions()
 */

class User extends Authenticatable implements JWTSubject
{
   // use HasApiTokens, HasRoles, HasPermissions, HasFactory, Notifiable;
    use HasApiTokens, HasFactory, Notifiable, HasRoles, Auditable;

    protected $guard_name = 'sanctum';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'employee_type',
        'organization',
        'federado_ldap',
        'bloqueado',
        'intentos_fallidos',
        'estado',
        'id',
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'bloqueado' => 'boolean',
            'federado_ldap' => 'boolean',
            'intentos_fallidos' => 'integer',
            'last_login' => 'datetime',
            'avatar' => 'string',
        ];
    }

    public function apps(){ 
        return $this->belongsToMany(App::class,'user_app')->withTimestamps()->withPivot(['allowed','scopes','attrs','expires_at','last_used_at']);
     }


    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

}

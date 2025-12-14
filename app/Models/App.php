<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class App extends Model
{
    protected $table = 'apps';
    protected $fillable = [
        'nombre','descripcion','icono','url_base','tipo_protocolo',
        'entity_id','client_id','client_secret','metadata_url',
        'claims_static','orden_menu','visible','creado_por','actualizado_por'
    ];
    protected $casts = [
        'visible' => 'boolean',
        'claims_static' => 'array',
        'client_secret' => 'encrypted',   // usa encriptación de Laravel
    ];

    public function users()   { return $this->belongsToMany(User::class,'user_app')->withTimestamps()->withPivot(['allowed','scopes','attrs','expires_at','last_used_at']); }
    public function roles()   { return $this->belongsToMany(\Spatie\Permission\Models\Role::class,'app_role','app_id','role_id')->withTimestamps()->withPivot('scopes'); }
}

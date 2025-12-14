<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserApp extends Model
{
    protected $table = 'user_app';
    protected $fillable = ['user_id','app_id','allowed','scopes','attrs','expires_at','last_used_at'];
    protected $casts = ['allowed'=>'boolean','scopes'=>'array','attrs'=>'array','expires_at'=>'datetime','last_used_at'=>'datetime'];
}

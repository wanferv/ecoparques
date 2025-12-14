<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoparqueUser extends Model
{
    use HasFactory;

    protected $table = 'ecoparque_user';

    protected $fillable = [
        'user_id',
        'ecoparque_id',
        'permissions'
    ];

    protected $casts = [
        'permissions' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ecoparque()
    {
        return $this->belongsTo(Ecoparque::class);
    }
}
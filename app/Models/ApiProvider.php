<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'username',
        'api_key',
        'production_key',
        'webhook_secret',
        'mode',
        'balance',
        'is_active',
    ];
}

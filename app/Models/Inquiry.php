<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'discord_handle',
        'service_type',
        'budget_range',
        'timeline',
        'message',
        'status',
    ];
}

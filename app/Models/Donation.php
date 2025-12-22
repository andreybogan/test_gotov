<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected function casts(): array
    {
        return [
            'donate_at' => 'datetime',
        ];
    }
}

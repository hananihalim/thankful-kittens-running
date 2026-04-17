<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    public function announcements()
    {
        return $this->belongsToMany(Announcement::class)
                    ->withPivot('read_at');
    }
}

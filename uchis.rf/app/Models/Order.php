<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
     protected $guarded = 'id';

    public function user()
    {
        return $this->belongsToMany(User::class);
    }

    public function course()
    {
        return $this->belongsToMany(Course::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}

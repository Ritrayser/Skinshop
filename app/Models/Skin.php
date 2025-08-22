<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skin extends Model
{
    protected $fillable = [
        'name',
        'type',
        'prise',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

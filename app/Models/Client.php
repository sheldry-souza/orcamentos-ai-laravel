<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = ['name','email','phone','company','document'];

    public function quotes() { return $this->hasMany(Quote::class); }
}

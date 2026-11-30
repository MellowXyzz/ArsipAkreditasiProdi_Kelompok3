<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Criterion extends Model
{
    protected $fillable = ['number', 'name', 'description'];

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}

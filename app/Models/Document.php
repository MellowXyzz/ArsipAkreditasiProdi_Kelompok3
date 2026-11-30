<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Number;

class Document extends Model
{
    protected $fillable = ['criterion_id', 'title', 'description', 'type',
                           'year', 'file_path', 'file_size', 'uploaded_by'];

    public function criterion() { return $this->belongsTo(Criterion::class); }
    public function uploader()  { return $this->belongsTo(User::class, 'uploaded_by'); }

    public function getSizeLabelAttribute(): string
    {
        return strtoupper(pathinfo($this->file_path, PATHINFO_EXTENSION))
            .' · '.Number::fileSize($this->file_size);
    }
}

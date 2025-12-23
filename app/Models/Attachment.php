<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['note_id', 'file_name', 'file_path', 'file_type'];

    public function note()
    {
        return $this->belongsTo(Note::class);
    }
}


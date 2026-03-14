<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sf10Upload extends Model
{
    use HasFactory;

    protected $fillable = [
    'student_id',
        'file_path',       // the stored path in storage
        'file_name',       // add this
        'original_name',   // add this
        'uploaded_at',     // optional
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
    
}

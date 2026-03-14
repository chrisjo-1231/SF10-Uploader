<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = [
    'student_number',
    'first_name',
    'last_name',
    'birthdate',
    'address',
    'parent_name',
    'parent_email',
    'parent_password',
    'photo'
];


}

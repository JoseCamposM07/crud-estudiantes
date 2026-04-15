<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class Career extends Model
{
    protected $table = "careers";

    protected $fillable = 
    [
        "id",
        "name",
        "description",
    ];

    public function student()
    {
        return $this->hasMany(Student::class);
    }
}

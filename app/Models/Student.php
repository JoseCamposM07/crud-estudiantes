<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = "students";

    protected $fillable = 
    [
        "id",
        "name",
        "email",
        "semester",
        "id_career",
    ];

    public function career()
    {
        return $this->belongsTo(Career::class, 'id_career');
    }
}

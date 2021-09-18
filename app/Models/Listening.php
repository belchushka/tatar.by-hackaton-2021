<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Listening extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = false;


    public function section()
    {
        return $this->belongsTo(Section::class);
    }

}


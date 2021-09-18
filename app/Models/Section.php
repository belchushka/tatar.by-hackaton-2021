<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $guarded = [];
    public $timestamps = false;


    public function sections()
    {
        return $this->belongsTo(Course::class);
    }

    public function video()
    {
        return $this->hasOne(Video::class);
    }

    public function test()
    {
        return $this->hasOne(Test::class);
    }

    public function listening()
    {
        return $this->hasOne(Listening::class);
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }
}

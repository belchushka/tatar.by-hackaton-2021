<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Course;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function leave(Request $request)
    {
        $user = $request->user();
        $text = $request->get("text");
        $course_id = $request->get("course_id");
        $comment = Comment::create([
            "user_id"=>$user->id,
            "text"=>$text
        ]);


        Course::find($course_id)->comments()->associate($comment);

    }
}

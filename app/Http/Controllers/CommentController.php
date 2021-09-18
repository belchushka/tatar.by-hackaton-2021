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
            "text"=>$text
        ]);

        $user->comments()->save($comment);

        Course::find($course_id)->comments()->save($comment);

    }
}

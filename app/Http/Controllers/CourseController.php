<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppendCourseRequest;
use App\Http\Requests\CreateCourseRequest;
use App\Models\Course;
use App\Models\Listening;
use App\Models\Question;
use App\Models\Section;
use App\Models\Test;
use App\Models\Video;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function courses()
    {
        return response()->json(
            [
                "courses"=>Course::all(),
            ]
        ,200);
    }

    public function append_course(AppendCourseRequest $request)
    {
        $user = $request->user();
        $course_id = $request->get("course_id");
        $user->courses()->attach($course_id);

        return response()->json([
            "status"=>"success"
        ],200);
    }

    public function create_course(CreateCourseRequest $request)
    {
        $user = $request->user();
        $course_name = $request->get("course_name");
        $course_cost = $request->get("course_cost");
        $course_key_words = $request->get("course_key_words");
        $sections = $request->get("sections");
        $course = Course::create([
           "name"=>$course_name,
           "cost"=>$course_cost,
           "key_words"=>$course_key_words,
        ]);
        foreach ($sections as $section){
            $sect = Section::create([
                "course_id"=>$course->id,
               "name"=>$section->name,
                "description"=>$section->description
            ]);

            $video = $sect->file("video");
            $video_name = $video->getClientOriginalName();
            $src = public_path("media/videos/");
            $video->moveUploadedFile($src, $video_name);

            $video = Video::create([
                "section_id"=>$sect->id,
                "src"=>$src.$video_name
            ]);



            $tests = $sect->tests;

            foreach ($tests as $test){
                $test = Test::create([
                    "section_id"=>$sect->id,
                    "name"=>$test->name,
                ]);

                $questions = $test->questions;

                foreach ($questions as $question){
                    if($question->type){
                        $quest_arr = [
                            "test_id"=>$test->id,
                          "answer"=>$question->answer,
                          "type"=>true
                        ];
                    }else {
                        $quest_arr = [
                            "test_id"=>$test->id,
                            "answer" => $question->answer,
                            "type" => false,
                            "variants" => $question->variants
                        ];
                    }
                    $quest = Question::create($quest_arr);

                }
            }
            $listenings = $sect->listenings;

            foreach ($listenings as $listening){
                $listen = Listening::create([
                    "section_id"=>$sect->id,
                    "text_to_generate" => $listening->text_to_generate,
                ]);


            }
        }
    }
}

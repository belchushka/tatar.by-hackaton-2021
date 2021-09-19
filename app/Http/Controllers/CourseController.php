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

    public static function course_create($request)
    {
        $course_name = $request->get("course_name");
        $course_key_words = $request->get("course_key_words");
        $course_description = $request->get("course_description");
        $sections = $request->get("sections");
        $course = Course::create([
           "name"=>$course_name,
           "keywords"=>$course_key_words,
            "description"=>$course_description
        ]);
        foreach ($sections as $section){

            $sect = Section::create([
                "course_id"=>$course->id,
                "name"=>$section["name"],
                "description"=>$section["description"]
            ]);

            $video = $section["video"];

            $video = Video::create([
                "section_id"=>$sect->id,
                "src"=>$video
            ]);



            $tests = $section["tests"];

            foreach ($tests as $test){
                $tes = Test::create([
                    "section_id"=>$sect->id,
                    "name"=>$test["name"],
                ]);

                $questions = $test["questions"];

                foreach ($questions as $question){

                        $quest_arr = [
                            "test_id"=>$tes->id,
                            "answer" => $question["answer"],
                            "type" => false,
                            "description"=>$question["description"],
                            "variants" => $question["variants"]
                        ];

                    $quest = Question::create($quest_arr);

                }
            }
            $listenings = $section["listenings"];

            foreach ($listenings as $listening){
                $listen = Listening::create([
                    "section_id"=>$sect->id,
                    "text_to_generate" => $listening["text_to_generate"],
                ]);


            }
        }
    }
}

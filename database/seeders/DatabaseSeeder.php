<?php

namespace Database\Seeders;

use App\Http\Controllers\CourseController;
use App\Models\Course;
use App\Models\User;
use Faker\Provider\Lorem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $data = collect([
            "course_name"=>"Татарский с нуля",
            "course_key_words"=>"привет, пока, мама, папа, почему",
            "course_description"=>"Особенности татарского языка
Начнем обучение с татарского алфавита. ",
            "sections"=>[
                [
                    "name"=>"Изучаем буквы",
                    "description"=>"В данном уроке вы узнаете о буквах татарского языка",
                    "video"=> public_path("media/videos/my_video.mp4"),
                    "tests"=>[
                        [
                                "name"=>"Твоя первая проверка знаний!",
                                "questions"=>[
                                    [
                                        "type"=>false,
                                        "description"=>"Выберите перевод слова эни",
                                        "variants"=>"мама,папа,дедушка,бабушка",
                                        "answer"=>"мама"
                                    ]

                                ]
                        ]

                    ],
                    "listenings"=>[
                        [
                            "text_to_generate"=>"Я люблю маму"
                        ]
                    ]
                ]
            ]
        ]);

        CourseController::course_create($data);
    }
}

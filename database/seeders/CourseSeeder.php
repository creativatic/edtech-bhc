<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Section;
use App\Models\Video;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::create([
            'title'          => 'Inducción de Seguridad BHC',
            'description'    => 'Curso obligatorio de inducción y normas de seguridad.',
            'thumbnail'      => 'https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg',
            'is_active'      => true,
            'total_duration' => 0,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SECCIÓN 1
        |--------------------------------------------------------------------------
        */
        $section1 = Section::create([
            'course_id' => $course->id,
            'title'     => 'Introducción',
            'order'     => 1,
        ]);

        Video::create([
            'section_id'     => $section1->id,
            'title'          => 'Bienvenida al curso',
            'video_provider' => 'vimeo',
            'video_id'       => '1151198626',
            'video_url'      => 'https://vimeo.com/1151198626',
            'duration'       => 411,
            'order'          => 1,
        ]);
        

        Video::create([
            'section_id'     => $section1->id,
            'title'          => 'Objetivos del curso',
            'video_provider' => 'vimeo',
            'video_id'       => '1151198626',
            'video_url'      => 'https://vimeo.com/1151198626',
            'duration'       => 411,
            'order'          => 2,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SECCIÓN 2
        |--------------------------------------------------------------------------
        */
        $section2 = Section::create([
            'course_id' => $course->id,
            'title'     => 'Normas de Seguridad',
            'order'     => 2,
        ]);

        Video::create([
            'section_id'     => $section2->id,
            'title'          => 'Uso correcto de EPP',
            'video_provider' => 'vimeo',
            'video_id'       => '1151198626',
            'video_url'      => 'https://vimeo.com/1151198626',
            'duration'       => 411,
            'order'          => 1,
        ]);

        Video::create([
            'section_id'     => $section2->id,
            'title'          => 'Procedimientos en campo',
            'video_provider' => 'vimeo',
            'video_id'       => '1151198626',
            'video_url'      => 'https://vimeo.com/1151198626',
            'duration'       => 411,
            'order'          => 2,
        ]);
    }
}

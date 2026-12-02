<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Counsellor;
use App\Models\Course;
use Illuminate\Support\Facades\File;

class CourseController extends Controller
{

    public function index()
    {

        $courses = json_decode(
            File::get(resource_path('data/courses.json')),
            true
        );

        return view('frontend.pages.courses.index', compact('courses'));
    }

    public function show($slug)
    {

        $courses = json_decode(
            File::get(resource_path('data/courses.json')),
            true
        );

        // Find current course
        $course = $courses->firstWhere('slug', $slug);

        // 404 if not found
        if (!$course) {
            abort(404);
        }
        // View path
        $view = 'frontend.pages.courses.' . $slug;

        // Check blade exists
        if (!view()->exists($view)) {
            abort(404, 'Course page template not found');
        }

        return view($view, [
            'course' => $course,
            'title' => $course['title']
        ]);
    }
}

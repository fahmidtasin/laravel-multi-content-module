<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::latest()->get();
        return view('courses.index', compact('courses'));
    }


    public function create()
    {
        return view('courses.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'feature_video' => 'nullable|file|mimes:mp4,mov,avi',
            'modules.*.title' => 'required|string',
            'modules.*.contents.*.type' => 'required',
            'modules.*.contents.*.value' => 'required',
        ]);

        $videoPath = null;
        if ($request->hasFile('feature_video')) {
            $videoPath = $request->file('feature_video')->store('videos','public');
        }

        $course = Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'feature_video' => $videoPath
        ]);

        foreach ($request->modules as $moduleData) {
            $module = $course->modules()->create([
                'title' => $moduleData['title']
            ]);

            foreach ($moduleData['contents'] as $content) {
                $module->contents()->create($content);
            }
        }

        return redirect()->route('courses.index')
            ->with('success','Course created successfully');
    }


    public function edit(Course $course)
    {
        $course->load('modules.contents');
        return view('courses.edit', compact('course'));
    }

   
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string',
            'modules.*.title' => 'required|string',
            'modules.*.contents.*.type' => 'required',
            'modules.*.contents.*.value' => 'required',
        ]);

        $course->update($request->only('title','description','category'));

    
        $course->modules()->delete();

        foreach ($request->modules as $moduleData) {
            $module = $course->modules()->create([
                'title' => $moduleData['title']
            ]);

            foreach ($moduleData['contents'] as $content) {
                $module->contents()->create($content);
            }
        }

        return redirect()->route('courses.index')
            ->with('success','Course updated successfully');
    }

    
    public function destroy(Course $course)
    {
        $course->delete();
        return back()->with('success','Course deleted successfully');
    }
}

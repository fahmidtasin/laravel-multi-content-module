<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('modules.contents')->latest()->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'feature_video' => 'nullable|url|max:255',
            'modules' => 'required|array|min:1',
            'modules.*.title' => 'required|string|max:255',
            'modules.*.contents' => 'required|array|min:1',
            'modules.*.contents.*.type' => 'required|in:text,image,video,link,pdf',
            'modules.*.contents.*.value' => 'required|string',
        ]);

        try {
            
            return DB::transaction(function () use ($request) {
                $course = Course::create([
                    'title' => $request->title,
                    'description' => $request->description,
                    'category' => $request->category,
                    'feature_video' => $request->feature_video
                ]);

                
                foreach ($request->modules as $moduleData) {
                    $module = $course->modules()->create(['title' => $moduleData['title']]);
                    foreach ($moduleData['contents'] as $content) {
                        $module->contents()->create($content);
                    }
                }

                return response()->json([
                    'success' => true, 
                    'message' => 'Course created successfully!', 
                    'redirect' => route('courses.index')
                ]);
            });
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    public function edit(Course $course)
    {
        $course->load('modules.contents');
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'feature_video' => 'nullable|url|max:255', 
            'modules' => 'required|array|min:1',
            'modules.*.title' => 'required|string|max:255',
            'modules.*.contents' => 'required|array|min:1',
            'modules.*.contents.*.type' => 'required|in:text,image,video,link,pdf',
            'modules.*.contents.*.value' => 'required|string',
        ]);

        try {
            return DB::transaction(function () use ($request, $course) {
               
                $course->update([
                    'title' => $request->title,
                    'description' => $request->description,
                    'category' => $request->category,
                    'feature_video' => $request->feature_video
                ]);


                $course->modules()->delete(); 

                foreach ($request->modules as $moduleData) {
                    $module = $course->modules()->create(['title' => $moduleData['title']]);
                    foreach ($moduleData['contents'] as $content) {
                        $module->contents()->create($content);
                    }
                }

                return response()->json([
                    'success' => true, 
                    'message' => 'Course updated successfully!', 
                    'redirect' => route('courses.index')
                ]);
            });
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json(['success' => false, 'message' => 'Update failed: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $course = Course::with(['modules.contents'])->findOrFail($id);
        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        
        if ($course->feature_video && !filter_var($course->feature_video, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->delete($course->feature_video);
        }
        
        $course->delete();
        
        return response()->json(['success' => true, 'message' => 'Course deleted successfully!']);
    }
}
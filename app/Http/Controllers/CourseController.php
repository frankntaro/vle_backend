<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreCourseRequest;

class CourseController extends Controller
{
    /**
     * Create a new course.
     * Accessible by instructors and administrators.
     *
     * @param  \App\Http\Requests\StoreCourseRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreCourseRequest $request)
    {
        // Get the authenticated user's ID
        $authenticatedUserId = Auth::id();

        // Use the instructor_id from the request, or default to the current user.
        $instructor_id = $request->input('instructor_id', $authenticatedUserId);

        try {
            // Create the course using the validated data from the form request.
            $course = Course::create([
                'title' => $request->title,
                'description' => $request->description,
                'category' => $request->category,
                'level' => $request->level,
                'instructor_id' => $instructor_id,
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $course->id,
                    'title' => $course->title,
                    'category' => $course->category
                ]
            ], 201); // 201 Created
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INTERNAL_SERVER_ERROR',
                    'message' => 'An unexpected error occurred.',
                ]
            ], 500);
        }
    }

    /**
     * Retrieve all courses taught by a specific instructor.
     *
     * @param  string  $user_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getInstructorCourses($user_id)
    {
        try {
            // Check if the user exists to provide a specific error response.
            $instructor = User::findOrFail($user_id);
            
            $courses = Course::where('instructor_id', $user_id)->get();

            return response()->json([
                'success' => true,
                'data' => $courses->toArray()
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'NOT_FOUND',
                    'message' => 'Instructor not found.',
                ]
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INTERNAL_SERVER_ERROR',
                    'message' => 'An unexpected error occurred.',
                ]
            ], 500);
        }
    }
}

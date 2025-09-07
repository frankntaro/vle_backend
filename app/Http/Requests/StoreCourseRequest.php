<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreCourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // Only users with the role 'admin' or 'instructor' can create a course
        $user = Auth::user();
        return $user && $user->hasAnyRole(['admin', 'instructor']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'level' => 'required|string|in:beginner,intermediate,advanced',
            // Optional: If provided, must be a valid user id
            'instructor_id' => 'nullable|integer|exists:users,id',
        ];
    }
}

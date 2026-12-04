<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // GET: Display all students
    public function index()
    {
        $students = Student::latest()->paginate(10);

        return StudentResource::collection($students);
    }

    // POST: Create a new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student = Student::create($validated);

        return (new StudentResource($student))
            ->additional([
                'message' => 'Student created successfully!',
            ])
            ->response()
            ->setStatusCode(201);
    }

    // GET: Display a single student
    public function show(Student $student)
    {
        return new StudentResource($student);
    }

    // PUT/PATCH: Update an existing student
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($validated);

        return (new StudentResource($student))
            ->additional([
                'message' => 'Student updated successfully!',
            ]);
    }

    // DELETE: Remove a student
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully!',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;

class StudentController extends Controller
{
    public function index()
    {
        return Student::all();
    }

    public function store(StoreStudentRequest $request)
    {
        $student = Student::create(
            $request->validated()
        );

        return response()->json($student, 201);
    }

    public function show(Student $student)
{
    return $student;
}
}
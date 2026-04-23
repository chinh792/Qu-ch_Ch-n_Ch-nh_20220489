<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;

class EnrollmentController extends Controller
{
    // Form đăng ký
    public function create()
    {
        $courses = Course::all();
        return view('enrollments.create', compact('courses'));
    }

    // Lưu đăng ký
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course_id' => 'required'
        ]);

        // tạo hoặc lấy student
        $student = Student::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name]
        );

        // gắn khóa học (không bị trùng)
        $student->courses()->syncWithoutDetaching([$request->course_id]);

        return redirect('/enrollments')->with('success', 'Dang ky thanh cong!');
    }

    // Danh sách học viên theo khóa
    public function index()
    {
        $courses = Course::with('students')->get();

        return view('enrollments.index', compact('courses'));
    }
}
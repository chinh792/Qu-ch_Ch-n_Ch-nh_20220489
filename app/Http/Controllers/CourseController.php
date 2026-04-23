<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('lessons');

        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->min_price && $request->max_price) {
            $query->priceBetween($request->min_price, $request->max_price);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $courses = $query->paginate(5);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = $filename;
        }

        Course::create($data);

        return redirect('/courses')->with('success','Them thanh cong');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $data['image'] = $filename;
        }

        $course->update($data);

        return redirect('/courses')->with('success','Cap nhat thanh cong');
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();
        return redirect('/courses');
    }

    public function dashboard()
    {
        $totalCourses = Course::count();
        $totalRevenue = Course::sum('price');
        $totalStudents = Student::count();

        $topCourse = Course::withCount('students')
            ->orderByDesc('students_count')
            ->first();

        return view('dashboard', compact(
            'totalCourses',
            'totalRevenue',
            'totalStudents',
            'topCourse'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Course;

class LessonController extends Controller
{
    // Danh sách lesson theo course
    public function index($course_id)
    {
        $course = Course::findOrFail($course_id);

        $lessons = Lesson::where('course_id', $course_id)
            ->orderBy('order')
            ->get();

        return view('lessons.index', compact('course', 'lessons'));
    }

    // Form thêm
    public function create($course_id)
    {
        $course = Course::findOrFail($course_id);

        return view('lessons.create', compact('course'));
    }

    // Lưu
    public function store(Request $request, $course_id)
    {
        $request->validate([
            'title' => 'required',
            'order' => 'required|numeric'
        ]);

        Lesson::create([
            'course_id' => $course_id,
            'title' => $request->title,
            'content' => $request->content,
            'video_url' => $request->video_url,
            'order' => $request->order
        ]);

        return redirect("/lessons/$course_id")->with('success', 'Them lesson thanh cong');
    }

    // Form sửa
    public function edit($id)
    {
        $lesson = Lesson::findOrFail($id);
        return view('lessons.edit', compact('lesson'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);

        $lesson->update($request->all());

        return redirect("/lessons/" . $lesson->course_id);
    }

    // Xoá
    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);
        $course_id = $lesson->course_id;

        $lesson->delete();

        return redirect("/lessons/$course_id");
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Hiển thị danh sách và phân trang
    public function index()
    {
        // Lấy 5 task mỗi trang, sắp xếp mới nhất lên đầu
        $tasks = Task::latest()->paginate(5);
        return view('tasks.index', compact('tasks'));
    }

    // Lưu Task mới vào DB
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        Task::create([
            'name' => $request->name
        ]);

        return redirect()->route('tasks.index')->with('success', 'Đã thêm công việc!');
    }

    // Cập nhật Task (Đổi tên hoặc trạng thái)
    // app/Http/Controllers/TaskController.php

    public function edit(Task $task)
    {
        // Trả về view chỉnh sửa kèm theo dữ liệu của task đó
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|max:255'
        ]);

        // Cập nhật tên và trạng thái từ form
        $task->update([
            'name' => $request->name,
            'is_completed' => $request->has('is_completed')
        ]);

        // Quay về trang chủ với thông báo thành công
        return redirect()->route('tasks.index')->with('success', 'Cập nhật công việc thành công!');
    }
    // Xóa Task
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Đã xóa công việc!');
    }
}

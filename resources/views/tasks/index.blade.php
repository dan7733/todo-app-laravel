<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do App Laravel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="bg-light">
    <div class="container mt-5" style="max-width: 800px;">
        
        <h2 class="text-center mb-4 fw-bold text-primary">
            <i class="fa-solid fa-list-check me-2"></i>Quản lý công việc
        </h2>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="card todo-card mb-4">
            <div class="card-body p-4">
                <form action="{{ route('tasks.store') }}" method="POST" class="d-flex">
                    @csrf
                    <input type="text" name="name" class="form-control form-control-lg me-3" placeholder="Hôm nay bạn cần làm gì?" required>
                    <button type="submit" class="btn btn-primary btn-lg px-4">
                        <i class="fa-solid fa-plus"></i> Thêm
                    </button>
                </form>
            </div>
        </div>

        <div class="card todo-card">
            <ul class="list-group list-group-flush rounded-3">
                @foreach($tasks as $task)
                <li class="list-group-item d-flex justify-content-between align-items-center py-3 task-item {{ $task->is_completed ? 'task-completed' : '' }}">
                    
                    <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="d-flex align-items-center flex-grow-1 me-3">
                        @csrf
                        @method('PUT')
                        
                        <input type="checkbox" name="is_completed" class="form-check-input custom-checkbox me-3 shadow-none"
                            onChange="this.form.submit()" {{ $task->is_completed ? 'checked' : '' }}>

                        <input type="text" name="name" class="form-control border-0 bg-transparent task-input {{ $task->is_completed ? 'text-decoration-line-through fw-light' : 'fw-medium' }}"
                            value="{{ $task->name }}" onBlur="this.form.submit()">
                    </form>

                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-warning btn-sm" title="Sửa">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDelete(this, event)" title="Xóa">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </li>
                @endforeach
                
                @if($tasks->isEmpty())
                <li class="list-group-item text-center text-muted py-4">
                    <i class="fa-solid fa-clipboard-list fs-1 mb-3 opacity-50 d-block"></i>
                    Chưa có công việc nào. Hãy thêm mới nhé!
                </li>
                @endif
            </ul>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $tasks->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="{{ asset('js/main.js') }}"></script>
</body>

</html>
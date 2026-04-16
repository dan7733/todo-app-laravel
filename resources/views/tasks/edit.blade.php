<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa công việc</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden animate-fade-in">
        
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 text-center">
            <h4 class="mb-0 text-primary fw-bold">
                <i class="fa-solid fa-pen-to-square me-2"></i>Chỉnh sửa công việc
            </h4>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('tasks.update', $task->id) }}" method="POST" id="editTaskForm">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="form-label fw-medium text-secondary">
                        <i class="fa-solid fa-tag me-1"></i>Tên công việc
                    </label>
                    <input type="text" name="name" id="name" 
                           class="form-control form-control-lg task-input-focus" 
                           value="{{ $task->name }}" required autofocus>
                </div>

                <div class="mb-4 form-check form-switch d-flex align-items-center p-0">
                    <input class="form-check-input custom-switch me-3 mt-0" type="checkbox" role="switch" 
                           name="is_completed" id="is_completed" {{ $task->is_completed ? 'checked' : '' }} 
                           style="width: 3em; height: 1.5em; margin-left: 0;">
                    <label class="form-check-label fw-medium cursor-pointer" for="is_completed">
                        Đánh dấu đã hoàn thành
                    </label>
                </div>

                <div class="d-flex justify-content-between pt-3 border-top">
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fa-solid fa-arrow-left me-2"></i>Quay lại
                    </a>
                    
                    <button type="submit" class="btn btn-success px-4" id="btnSave">
                        <i class="fa-solid fa-floppy-disk me-2"></i><span>Lưu thay đổi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('js/edit.js') }}"></script>

</body>
</html>
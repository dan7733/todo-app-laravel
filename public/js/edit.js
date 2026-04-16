document.addEventListener('DOMContentLoaded', function() {
    // Lấy form và nút bấm dựa vào ID
    const editForm = document.getElementById('editTaskForm');
    const btnSave = document.getElementById('btnSave');

    // Nếu tìm thấy form và nút trên trang thì mới chạy sự kiện
    if (editForm && btnSave) {
        editForm.addEventListener('submit', function() {
            // 1. Vô hiệu hóa nút bấm để người dùng không bấm đúp được nữa
            btnSave.disabled = true;
            
            // 2. Đổi màu nút từ Xanh lá (success) sang Xám (secondary)
            btnSave.classList.remove('btn-success');
            btnSave.classList.add('btn-secondary');
            
            // 3. Thay đổi chữ và thêm icon xoay vòng (Spinner) của FontAwesome
            btnSave.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-2"></i><span>Đang lưu...</span>';
        });
    }
});
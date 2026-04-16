// Hàm hiển thị cảnh báo và tạo hiệu ứng trượt/mờ dần trước khi xóa
function confirmDelete(button, event) {
    event.preventDefault(); // Chặn việc submit form xóa ngay lập tức
    
    if (confirm('Bạn có chắc chắn muốn xóa công việc này?')) {
        // Tìm thẻ <li> chứa nút bấm vừa click
        const liElement = button.closest('.task-item');
        
        // Thêm CSS trực tiếp bằng JS để tạo hiệu ứng biến mất
        liElement.style.transition = 'all 0.4s ease';
        liElement.style.opacity = '0';
        liElement.style.transform = 'translateX(-30px)';
        
        // Đợi hiệu ứng chạy xong (400ms) rồi mới thực sự gọi lệnh Xóa lên Server
        setTimeout(() => {
            button.closest('form').submit();
        }, 400);
    }
}
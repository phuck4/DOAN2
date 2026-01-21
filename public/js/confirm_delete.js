function confirmDelete(formId) {
    Swal.fire({
        title: "Bạn có chắc chắn muốn xóa?",
        text: "Dữ liệu sẽ bị xóa vĩnh viễn và không thể hoàn tác!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Xóa ngay",
        cancelButtonText: "Hủy"
    }).then((result) => {
        if (result.isConfirmed) {
            // Thay vì chuyển hướng URL, ta tìm cái Form và gửi lệnh Submit
            document.getElementById(formId).submit();
        }
    });
}
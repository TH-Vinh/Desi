function updateDate(date) {
    document.getElementById("ngay_chieu").value = date;
    document.getElementById("dateForm").submit();
}
window.onload = function() {
    const days = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
    const today = new Date();
    const currentDay = today.getDay(); // Trả về giá trị từ 0 (Chủ Nhật) đến 6 (Thứ Bảy)

    // Cập nhật các nút với ngày tương ứng
    for (let i = 0; i < 7; i++) {
        const dayButton = document.getElementById(`day${i + 1}`);
        const dayDate = new Date(today);
        dayDate.setDate(today.getDate() + i);

        // Định dạng ngày tháng: ngày/tháng/năm
        dayButton.textContent = `${days[(currentDay + i) % 7]} (${dayDate.getDate()}/${dayDate.getMonth() + 1}/${dayDate.getFullYear()})`;
    }

    // Gửi dữ liệu ngày chiếu sau khi cập nhật các nút
    sendNgayChieu(today);
}
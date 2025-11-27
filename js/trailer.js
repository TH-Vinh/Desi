document.addEventListener("DOMContentLoaded", function() {
    var trailerButtons = document.querySelectorAll('.trailer-button');
    var closeButton = document.querySelectorAll('.close-button');
    var currentIframe = null; // Biến lưu trữ iframe hiện tại

    // Khi nhấp vào nút "Xem Trailer"
    trailerButtons.forEach(function(button, index) {
        button.addEventListener('click', function() {
            var videoContainer = this.parentNode.querySelector('.video-container');
            videoContainer.style.display = 'block'; // Hiển thị video container tương ứng

            // Lưu trữ iframe hiện tại
            currentIframe = videoContainer.querySelector('iframe');
        });
    });
    // Khi nhấp vào nút đóng
    closeButton.forEach(function(button) {
        button.addEventListener('click', function() {
            var videoContainer = this.parentNode.parentNode;
            videoContainer.style.display = 'none'; // Ẩn video container khi nhấp vào nút đóng
            // Dừng video
            if (currentIframe) {
                currentIframe.contentWindow.postMessage('{"event":"command","func":"stopVideo","args":""}', '*');
            }
            // Tải lại trang
            window.location.reload();
        });
    });
});
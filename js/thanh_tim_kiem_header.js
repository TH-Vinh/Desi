document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const searchIcon = document.querySelector('.icon');

    searchIcon.addEventListener('click', function() {
        searchMovies();
    });

    searchInput.addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
            searchMovies();
        }
    });

    function searchMovies() {
        const searchText = searchInput.value.trim();
        if (searchText) {
            window.location.href = "../Home/tim_kiem_phim.php?search=" + encodeURIComponent(searchText);
        }
    }
});
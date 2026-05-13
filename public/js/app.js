(function () {
    var root = document.documentElement;
    var saved = localStorage.getItem('theme');

    if (saved) {
        root.setAttribute('data-theme', saved);
    }

    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.getElementById('darkToggle');
        var openSidebar = document.getElementById('openSidebar');
        var closeSidebar = document.getElementById('closeSidebar');
        var sidebar = document.getElementById('sidebar');

        if (toggle) {
            toggle.addEventListener('click', function () {
                var current = root.getAttribute('data-theme') || 'light';
                var next = current === 'light' ? 'dark' : 'light';
                root.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
            });
        }

        if (openSidebar && sidebar) {
            openSidebar.addEventListener('click', function () {
                sidebar.classList.add('show');
            });
        }

        if (closeSidebar && sidebar) {
            closeSidebar.addEventListener('click', function () {
                sidebar.classList.remove('show');
            });
        }
    });
})();

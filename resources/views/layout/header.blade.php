<header class="main-header">

    <!-- LEFT -->
    <div class="header-left">

        <!-- HAMBURGER -->
        <button class="header-icon" id="menuToggle">
            ☰
        </button>

    </div>

    <!-- SEARCH -->
    <div class="header-search">

        <input type="text" id="searchInput" placeholder="Cari makanan, minuman...">

        <button class="search-btn">
            🔍
        </button>

    </div>

    <!-- FAVORITE -->
    <div class="header-right">

        <button class="header-icon favorite-btn" id="favoriteToggle">
            <span id="favoriteIcon">♡</span>
        </button>

    </div>

</header>

<!-- SIDEBAR -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar-menu" id="sidebarMenu">

    <!-- TOP -->
    <div class="sidebar-header">

        <button class="close-sidebar" id="closeSidebar">
            ☰
        </button>

        <h2>Menu</h2>

    </div>

    <div class="sidebar-line"></div>

    <!-- MENU LIST -->
    <nav class="sidebar-nav">

        <a href="#" class="sidebar-item active">
            Beranda
        </a>

        <a href="#" class="sidebar-item">
            Menu
        </a>

        <a href="#" class="sidebar-item">

        </a>

        <a href="#" class="sidebar-item">

        </a>

        <a href="#" class="sidebar-item">

        </a>

        <a href="#" class="sidebar-item">

        </a>

    </nav>

</aside>

<!-- SCRIPT -->
<script>
    // SIDEBAR
    const menuToggle = document.getElementById('menuToggle');
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const closeSidebar = document.getElementById('closeSidebar');

    menuToggle.addEventListener('click', () => {
        sidebarMenu.classList.add('active');
        sidebarOverlay.classList.add('active');
    });

    closeSidebar.addEventListener('click', () => {
        sidebarMenu.classList.remove('active');
        sidebarOverlay.classList.remove('active');
    });

    sidebarOverlay.addEventListener('click', () => {
        sidebarMenu.classList.remove('active');
        sidebarOverlay.classList.remove('active');
    });
    // FAVORITE BUTTON
    const favoriteToggle = document.getElementById('favoriteToggle');
    const favoriteIcon = document.getElementById('favoriteIcon');

    let liked = false;

    favoriteToggle.addEventListener('click', () => {

        liked = !liked;

        if (liked) {

            favoriteToggle.classList.add('active-favorite');

            favoriteIcon.innerHTML = '♥';

        } else {

            favoriteToggle.classList.remove('active-favorite');

            favoriteIcon.innerHTML = '♡';

        }

    });

    // SEARCH
    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('keyup', function() {

        let filter = searchInput.value.toLowerCase();

        let items = document.querySelectorAll('.food-card, .menu-item');

        items.forEach(item => {

            let text = item.innerText.toLowerCase();

            if (text.includes(filter)) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }

        });

    });
</script>

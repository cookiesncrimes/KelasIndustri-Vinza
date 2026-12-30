<aside class="sidebar">
    <p class="sidebar-title">MENU UTAMA</p>

    <a href="/home"
       class="{{ request()->is('home') ? 'active' : '' }}">
        Home
    </a>

    <a href="/dashboard"
       class="{{ request()->is('dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="/barang"
       class="{{ request()->is('barang') ? 'active' : '' }}">
        Data Obat
    </a>

    <a href="/profile"
       class="{{ request()->is('profile') ? 'active' : '' }}">
        Profile
    </a>
</aside>
<div class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column p-4" id="sidebar">
        <!-- Logo -->
        <div class="text-center mb-5">
            <img src="{{ asset('img/icon.png') }}" class="object-fit-contain" width="100" alt="Logo">
        </div>

        <!-- Navigation -->
        <nav class="nav flex-column gap-2 flex-grow-1">
            <p class="text-uppercase text-white-50 small fw-bold mt-3 mb-1">Trah Propertindo</p>

            <a class="nav-link {{ $active == 'galeriTrah' ? 'active' : '' }}" href="{{ route('galeriTrah') }}"><i class="fa-solid fa-image me-2"></i> Galeri</a>

            <p class="text-uppercase text-white-50 small fw-bold mt-3 mb-1">Rumahgue ID</p>

            <a class="nav-link {{ $active == 'kategori' ? 'active' : '' }}" href="{{ route('kategoriRumah') }}"><i class="fa-solid fa-layer-group me-2"></i> Kategori</a>
            <a class="nav-link {{ $active == 'listRumah' ? 'active' : '' }}" href="{{ route('listRumah') }}"><i class="fa-solid fa-house me-2"></i> List Rumah</a>
            <a class="nav-link {{ $active == 'galeriRumah' ? 'active' : '' }}" href="{{ route('galeriRumah') }}"><i class="fa-solid fa-image me-2"></i> Galeri</a>
        </nav>

        <!-- Logout -->
        <div class="mt-auto pt-4">
            <a href="{{ route('logout') }}" class="btn btn-danger w-100">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow-1 p-4" style="overflow-y: auto">
        <!-- Header Page -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <!-- Title & Subtitle -->
            <div>
                <h1 class="fw-bold mb-1">@yield('title')</h1>
                <p class="text-muted mb-0">@yield('subtitle')</p>
            </div>

            <!-- Hamburger (mobile only) -->
            <button class="btn btn-outline-light bg-dark d-md-none" id="menu-toggle">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <!-- Konten halaman -->
        @yield('content')
    </main>
</div>

<!-- Overlay (untuk mobile) -->
<div class="sidebar-overlay" id="sidebar-overlay"></div>

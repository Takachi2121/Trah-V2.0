<header data-aos="fade-down" data-aos-duration="1000" data-aos-once="true">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center ms-3 py-3">
            <img src="{{ asset('img/icon.png') }}" alt="Logo Trah Propertindo" width="50" height="auto" style="transform: scale(1.2)">

            <!-- Hamburger (Mobile Only) -->
            <button class="menu-toggle d-lg-none me-3 border-0 bg-transparent" id="menuToggle">
                <i class="fas fa-bars text-white fs-3"></i>
            </button>

            <!-- Desktop Navbar -->
            <nav class="navbar flex-nowrap d-none d-lg-block">
                <ul class="list-unstyled d-flex align-items-center flex-row gap-4 m-0">
                    <li><a href="/" class="text-decoration-none text-white fw-light {{ $status === "beranda" ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ route('galeri') }}" class="text-decoration-none text-white fw-light {{ $status === "galeri" ? 'active' : '' }}">Galeri</a></li>
                    {{-- <li><a href="#type" class="text-decoration-none text-white fw-light {{ $status === "project" ? 'active' : '' }}">Project</a></li> --}}
                    {{-- <li><a href="/about-us" class="text-decoration-none text-white fw-light">Tentang Kami</a></li> --}}
                    <li class="d-none"></li>
                    {{-- <li class="d-flex flex-row position-relative align-items-center pe-5" style="margin-right: 97px">
                        <div class="contact flex-row py-2">
                            <a href="/contact" class="text-decoration-none text-white fw-light">Simulasi KPR</a>
                            <i class="fa-solid fa-arrow-right text-white"></i>
                        </div>
                    </li> --}}
                </ul>
            </nav>
        </div>
    </div>

    <!-- Sidebar Menu (Mobile Only) -->
    <div class="sidebar d-lg-none" id="sidebarMenu">
        <button class="close-btn" id="closeSidebar">&times;</button>
        <ul class="list-unstyled d-flex flex-column gap-4 ps-3 pt-5">
            <li><a href="/" class="text-white text-decoration-none fw-light">Beranda</a></li>
            <li><a href="{{ route('galeri') }}" class="text-white text-decoration-none fw-light">Galeri</a></li>
            {{-- <li><a href="#type" class="text-white text-decoration-none fw-light">Project</a></li> --}}
            {{-- <li><a href="/simulasi-kpr" class="text-white text-decoration-none fw-light">Simulasi KPR</a></li> --}}
            <li><a href="https://api.whatsapp.com/send?phone=62895359048761&text=Halo%20kak,%20saya%20mau%20tanya..." target="_blank" class="text-white text-decoration-none fw-light">Hubungi Kami</a></li>
        </ul>
    </div>
</header>

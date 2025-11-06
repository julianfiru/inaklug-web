<!DOCTYPE html>
<header class="header-gradient">
    <div class="container-fluid header-container">
        <div class="row align-items-center w-100 mx-0">
            <!-- Logo and Brand (Left) - Always Visible -->
            <div class="col header-logo-section">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('images/inaklug.png') }}" alt="Inaklug Logo" class="logo-img">
                    <span class="brand-text">Inaklug</span>
                </a>
            </div>
            
            <!-- Desktop Navigation (Center) - Hidden on Mobile/Tablet -->
            <div class="col-auto header-desktop-nav">
                <nav class="header-nav">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                        <a class="nav-link {{ request()->routeIs('layanan') ? 'active' : '' }}" href="{{ route('layanan') }}">Layanan</a>
                        <a class="nav-link {{ request()->routeIs('artikel') ? 'active' : '' }}" href="{{ route('artikel') }}">Artikel</a>
                        <a class="nav-link {{ request()->routeIs('hubungi') ? 'active' : '' }}" href="{{ route('hubungi') }}">Hubungi Kami</a>
                </nav>
            </div>
            
            <!-- Desktop Search & Button (Right) - Hidden on Mobile/Tablet -->
            <div class="col-auto header-desktop-right">
                <form class="search-form" role="search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" class="search-icon" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                    <input class="form-control search-input" type="search" placeholder="Ketik pencarian" 
                        style="background: transparent !important; 
                                border: none !important; 
                                border-bottom: 2px solid white !important; 
                                border-radius: 0 !important;
                                padding-left: 35px !important;
                                color: white !important;
                                box-shadow: none !important;">
                </form>
                <!-- Ada Bug diatas, bagian search form, jadinyav dibikin begitu, ada css nyempil -->
                
                <a href="#daftar" class="btn btn-daftar">Daftar On-Line</a>
            </div>

            <!-- Mobile/Tablet: Hamburger Menu (Right) - Visible only on Mobile/Tablet -->
            <div class="col-auto header-mobile-burger">
                <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Menu (Transparent, Slides Down from Top) -->
    <div class="mobile-dropdown" id="mobileDropdown">
        <div class="dropdown-content">
            <!-- Dropdown Navigation -->
            <nav class="dropdown-nav">
                <a class="dropdown-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="dropdown-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a>
                <a class="dropdown-link {{ request()->routeIs('layanan') ? 'active' : '' }}" href="{{ route('layanan') }}">Layanan</a>
                <a class="dropdown-link {{ request()->routeIs('artikel') ? 'active' : '' }}" href="{{ route('artikel') }}">Artikel</a>
                <a class="dropdown-link {{ request()->routeIs('hubungi') ? 'active' : '' }}" href="{{ route('hubungi') }}">Hubungi Kami</a>
            </nav>

            <!-- Dropdown Search -->
            <div class="dropdown-search">
                <div class="dropdown-search">
                    <form class="search-form-mobile" role="search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="white" class="search-icon" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                        <input class="form-control search-input-mobile" type="search" placeholder="Ketik pencarian">
                    </form>
                </div>
            </div>

            <!-- Dropdown Button -->
            <div class="dropdown-button">
                <a href="#daftar" class="btn btn-daftar-mobile">DAFTAR ON-LINE</a>
            </div>
        </div>
    </div>
</header>
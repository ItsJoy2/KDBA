
<!-- ===== HEADER ===== -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        {{-- Logo --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <span class="logo">
                <img
                    src="{{ asset('assets/images/KDBA.png') }}"
                    alt="Khagrachari District Bar Association logo"
                    width="60"
                    height="60"
                    style="width: 60px; height: 60px; object-fit: contain;">
            </span>
        </a>

        {{-- Mobile Toggle --}}
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
            aria-label="Toggle navigation">

            <i class="bi bi-list fs-3"></i>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav mx-auto">

                {{-- Home --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                {{-- About --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">
                        About
                    </a>
                </li>

                {{-- Committee --}}
                <li class="nav-item dropdown">
                    <a
                        class="nav-link dropdown-toggle"
                        href="{{ route('committee') }}"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        Committee
                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item" href="{{ route('committee') }}">
                                Current Committee
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('founders') }}">
                                Founder Committee
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('digitalization.committee') }}">
                                Digitalization Committee
                            </a>
                        </li>

                    </ul>
                </li>

                {{-- Member --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle"
                    href="#"
                    id="memberDropdown"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                        Member
                    </a>

                    <ul class="dropdown-menu" aria-labelledby="memberDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('members') }}">
                                Member Directory
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('members.deceased') }}">
                                Deceased Members
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Member Message --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('leadership.messages') }}">
                        Message
                    </a>
                </li>

                {{-- Media --}}
                <li class="nav-item dropdown">
                    <a
                        class="nav-link dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        Media
                    </a>

                    <ul class="dropdown-menu">

                        <li>
                            <a class="dropdown-item" href="{{ route('events.index') }}">
                                Events
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('gallery') }}">
                                Gallery
                            </a>
                        </li>

                    </ul>
                </li>

                {{-- Notices --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('notices') }}">
                        Notices
                    </a>
                </li>

                {{-- Articles --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('articles') }}">
                        Articles
                    </a>
                </li>

                {{-- Contact --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">
                        Contact
                    </a>
                </li>

            </ul>

            {{-- Theme Switcher + Login --}}
            <div class="d-flex align-items-center gap-2">

                {{-- Theme Switcher --}}
                <div class="dropdown">
                    <button
                        type="button"
                        class="theme-btn dropdown-toggle"
                        data-bs-toggle="dropdown"
                        aria-label="Choose theme">

                        <i id="themeIcon" class="bi bi-circle-half"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end">

                        <li>
                            <button class="dropdown-item" data-theme="light">
                                <i class="bi bi-sun-fill me-2"></i>
                                Light
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item" data-theme="dark">
                                <i class="bi bi-moon-stars-fill me-2"></i>
                                Dark
                            </button>
                        </li>

                        <li>
                            <button class="dropdown-item" data-theme="auto">
                                <i class="bi bi-circle-half me-2"></i>
                                Auto
                            </button>
                        </li>

                    </ul>
                </div>

                {{-- Login --}}
                <a href="{{ route('login') }}" class="btn btn-gold login-btn">
                    <i class="bi bi-person-lock me-1"></i>
                    Login
                </a>

            </div>

        </div>
    </div>
</nav>

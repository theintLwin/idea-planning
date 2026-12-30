{{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm">
        <div class="container">

            <a class="navbar-brand fw-bold text-primary fs-4" href="/">
                <i class="bi bi-lightbulb-fill"></i>
                IdeaSpace
            </a>

            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">

                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/#about">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('ideas*') ? 'active' : '' }}" href="/ideas">Ideas</a>
                    </li>
                     <li class="nav-item">
                            <a class="nav-link {{ request()->is('teams*') ? 'active' : '' }}"
                            href="{{ route('teams.index') }}">
                                My Teams
                            </a>
                    </li>
                </ul>


                <div class="d-flex gap-2">
                    @auth
                        
                        <li class="nav-item dropdown">
                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                {{ Auth::user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i>
                                        Edit Profile
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    
                                        <button type="submit" class="dropdown-item" data-test = 'logout-btn' form="logoutForm" >
                                            <i class="bi bi-box-arrow-right me-2"></i>
                                            Logout
                                        </button>
                                    
                                </li>
                            </ul>
                        </li>


                        <form action="/logout" method="post" id="logoutForm">
                            @csrf
                            @method('delete')
                        </form>
                    @endauth

                    @guest
                       <a href="/login"
                       class="btn btn-outline-secondary">
                        Login
                    </a>

                    <a href="/register"
                       class="btn btn-primary">
                        Get Started
                    </a>
                    @endguest
                </div>

            </div>
        </div>
    </nav>
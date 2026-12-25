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
                </ul>

                <div class="d-flex gap-2">
                    @auth
                        <a href ="{{ route('profile.edit') }}" type="submit" class="btn btn-outline-dark" >
                             Edit Profile 
                        </a>

                        <form action="/logout" method="post">
                            @csrf
                            @method('delete')
                            
                            <button type="submit" class="btn btn-outline-primary" data-test = 'logout-btn'>
                                Logout
                            </button>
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
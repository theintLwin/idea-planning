<x-layout>
    {{-- Hero Section --}}
    <section class="bg-light py-5">
        <div class="container py-5">

            <div class="row align-items-center">

                <div class="col-lg-6">

                    <span class="badge bg-primary-subtle text-primary mb-3">
                        Your Ideas. Your Future.
                    </span>

                    <h1 class="display-4 fw-bold mb-4">
                        Turn Your
                        <span class="text-primary">Ideas</span>
                        Into Reality.
                    </h1>

                    <p class="lead text-muted mb-4">
                        Every great achievement starts with an idea.
                        Capture your thoughts, organize your plans,
                        and bring your dreams to life with IdeaSpace.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">

                        @guest
                            <a href="/register"
                           class="btn btn-primary btn-lg">
                            Start Your Journey
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        @endguest

                        <a href="/ideas"
                           class="btn btn-outline-secondary btn-lg">
                            Let's create Ideas
                        </a>

                    </div>

                    <p class="text-muted mt-4 small">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        Free to get started
                    </p>

                </div>

                {{-- Hero Illustration --}}
                <div class="col-lg-6 text-center mt-5 mt-lg-0">

                    <div class="p-5 bg-white rounded-4 shadow">

                        <i class="bi bi-lightbulb-fill text-warning"
                           style="font-size: 120px;"></i>

                        <h3 class="fw-bold mt-3">
                            Think. Create. Achieve.
                        </h3>

                        <p class="text-muted">
                            Your personal space for creativity.
                        </p>

                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- Features Section --}}
    <section id="features" class="py-5">
        <div class="container py-4">

            <div class="text-center mb-5">
                <h2 class="fw-bold">Everything You Need</h2>

                <p class="text-muted">
                    Organize your thoughts and make progress every day.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">

                        <i class="bi bi-pencil-square text-primary fs-1"></i>

                        <h5 class="fw-bold mt-3">
                            Capture Ideas
                        </h5>

                        <p class="text-muted">
                            Save your creative thoughts whenever
                            inspiration strikes.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">

                        <i class="bi bi-folder2-open text-success fs-1"></i>

                        <h5 class="fw-bold mt-3">
                            Organize Easily
                        </h5>

                        <p class="text-muted">
                            Keep your ideas organized and easy
                            to find.
                        </p>

                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">

                        <i class="bi bi-rocket-takeoff text-danger fs-1"></i>

                        <h5 class="fw-bold mt-3">
                            Make It Happen
                        </h5>

                        <p class="text-muted">
                            Transform your thoughts into
                            meaningful projects.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- About Section --}}
    <section id="about" class="bg-light py-5">
        <div class="container text-center py-4">

            <h2 class="fw-bold">
                Why IdeaSpace?
            </h2>

            <p class="text-muted mx-auto mt-3"
               style="max-width: 700px;">

                IdeaSpace is your personal idea management platform.
                Whether you are planning a project, learning something new,
                or dreaming big, IdeaSpace helps you keep every idea
                in one place.

            </p>

            @guest
                <a href="/register"
               class="btn btn-primary btn-lg mt-3">
                Create Your Account
            </a>
            @endguest

        </div>
    </section>

</x-layout>
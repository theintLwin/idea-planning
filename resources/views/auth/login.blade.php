<x-layout> 

    {{-- Login Form --}}
    <div class="container pb-5">

        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4 p-md-5">

                        {{-- Form Header --}}
                        <div class="text-center mb-4">

                            <i class="bi bi-person-circle text-primary"
                               style="font-size: 60px;"></i>

                            <h2 class="fw-bold mt-3">
                                Welcome Back!
                            </h2>

                            <p class="text-muted">
                                Login to continue managing your ideas.
                            </p>

                        </div>


                        {{-- Login Form --}}
                        <form action="/login"
                              method="POST">

                            @csrf
                            {{-- Email --}}
                           <x-form.form-field label="Email Address" name="email" type="email" />

                            {{-- Password --}}
                            <x-form.form-field label="Password" name="password" type="password" />



                            {{-- Login Button --}}
                            <button type="submit"
                                    class="btn btn-primary btn-lg w-100"
                                    data-test = 'login-btn'>

                                <i class="bi bi-box-arrow-in-right"></i>
                                Login

                            </button>

                        </form>


                        {{-- Register Link --}}
                        <div class="text-center mt-4">

                            <p class="text-muted mb-0">
                                Don't have an account?

                                <a href="/register"
                                   class="text-primary fw-semibold text-decoration-none">
                                    Create Account
                                </a>
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
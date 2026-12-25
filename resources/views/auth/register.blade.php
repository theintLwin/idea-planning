<x-layout>
    
    {{-- Register Form --}}
    <div class="container pb-2">
        <div class="row">
            <div class="col">
                
            </div>
        </div>

        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">

                            <i class="bi bi-person-circle text-primary"
                               style="font-size: 60px;"></i>

                            <h2 class="fw-bold mt-3">
                                Create an Account
                            </h2>

                            <p class="text-muted">
                                Join IdeaSpace and start sharing your ideas.
                            </p>

                        </div>

                        <form action="/register"
                              method="POST">

                            @csrf

                            {{-- Name --}}
                            <x-form.form-field label="Full Name" name="name"  />

                            {{-- Email --}}
                           <x-form.form-field label="Email Address" name="email" type="email" />

                            {{-- Password --}}
                            <x-form.form-field label="Password" name="password" type="password" />


                            

                            {{-- Register Button --}}
                            <button type="submit"
                                    class="btn btn-primary btn-lg w-100" 
                                    data-test = 'register-button'>
                                <i class="bi bi-person-plus"></i>
                                Register
                            </button>

                        </form>

                        {{-- Login Link --}}
                        <div class="text-center mt-4">

                            <p class="text-muted mb-0">
                                Already have an account?

                                <a href="/login"
                                   class="text-primary fw-semibold text-decoration-none">
                                    Login
                                </a>
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</x-layout>
<x-layout>
    
    {{-- Register Form --}}
    <div class="container pb-2">
         
        <div class="row justify-content-center">

            <div class="col-md-6 col-lg-5">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <div class="text-center mb-4">

                            <i class="bi bi-person-circle text-primary"
                               style="font-size: 60px;"></i>

                            <h2 class="fw-bold mt-3">
                                Edit an Account
                            </h2>

                            <p class="text-muted">
                                Join IdeaSpace and start sharing your ideas.
                            </p>

                        </div>

                        <form action="{{ route('profile.update') }}"
                              method="POST">

                            @csrf
                            @method('PATCH')

                            {{-- Name --}}
                            <x-form.form-field label="Full Name" name="name" :dbName="$user->name" />

                            {{-- Email --}}
                           <x-form.form-field label="Email Address" name="email" type="email" :dbName="$user->email"/>

                            {{-- Password --}}
                            <x-form.form-field label="New Password" name="password" type="password" />


                            

                            {{-- Register Button --}}
                            <button type="submit"
                                    class="btn btn-primary btn-lg w-100" 
                                    data-test = 'profile-update-button'>
                                <i class="bi bi-pencil-square"></i>
                                Update
                            </button>

                        </form>

                        {{-- Login Link --}}
                        

                    </div>

                </div>

            </div>

        </div>

    </div>
</x-layout>
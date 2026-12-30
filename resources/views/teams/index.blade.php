<x-layout>
    
<div class="container py-5">

    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between
                align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-2">My Teams</h2>
            <p class="text-secondary mb-0">
                Manage your teams and collaborate on ideas together.
            </p>
        </div>

        
        <x-form.create-form-field
                for="createTeamModal"
                label="Create Team"
            />

    </div>

    {{-- Team Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle rounded-3 p-3">
                        <i class="bi bi-people fs-4 text-primary"></i>
                    </div>

                    <div>
                        <p class="text-secondary mb-1">Total Teams</p>
                        <h4 class="fw-bold mb-0">
                            {{ count($teams) }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Teams Section --}}
    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <h5 class="fw-bold mb-0">Your Workspaces</h5>

    </div>

    @forelse ($teams ?? [] as $team)

        <div class="card border-0 shadow-sm rounded-4 mb-3">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between
                            align-items-start flex-wrap gap-3">

                    <div class="d-flex gap-3">

                        <div class="bg-primary-subtle rounded-3
                                    p-3 d-flex align-items-center
                                    justify-content-center">

                            <i class="bi bi-people-fill
                                      fs-3 text-primary"></i>

                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                {{ $team->name }}
                            </h5>

                            <p class="text-secondary mb-2">
                                {{ $team->description
                                    ?? 'No description provided.' }}
                            </p>

                            <small class="text-secondary">
                                <i class="bi bi-calendar3 me-1"></i>
                                Created {{ $team->created_at->format('M d, Y') }}
                            </small>
                        </div>

                    </div>

                    <a href="{{ route('teams.show',$team) }}"
                       class="btn btn-outline-primary">
                        View Team
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>

            </div>
        </div>

    @empty

        {{-- Empty State --}}
        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center py-5">

                <div class="bg-primary-subtle rounded-circle
                            d-inline-flex align-items-center
                            justify-content-center mb-4"
                     style="width: 90px; height: 90px;">

                    <i class="bi bi-people fs-1 text-primary"></i>

                </div>

                <h4 class="fw-bold mb-2">
                    No Teams Yet
                </h4>

                <p class="text-secondary mx-auto mb-4"
                   style="max-width: 450px;">

                    You haven't joined any teams yet.
                    Create your first team and start sharing
                    ideas and collaborating with others!

                </p>

               <x-form.create-form-field
                for="createTeamModal"
                label="Create Your First Team"
            />

            </div>

        </div>

    @endforelse

    {{-- Pagination --}}
    <div class="mt-4">
        {{-- {{ $teams->links() }} --}}
    </div>

</div>

    <x-teams.createForm />

</x-layout>
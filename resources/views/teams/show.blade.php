<x-layout>

<div class="container py-5">

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Back Navigation --}}
    <div class="mb-4">
        <a href="{{ route('teams.index') }}"
           class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Back to My Teams
        </a>
    </div>

    {{-- Team Header --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 p-md-5">

            <div class="d-flex flex-column flex-md-row
                        justify-content-between gap-3">

                <div class="d-flex gap-3 align-items-start">

                    <div class="bg-primary bg-opacity-10
                                text-primary rounded-4 p-3">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>

                    <div>
                        <h2 class="fw-bold mb-2">
                            {{ $team->name }}
                        </h2>

                        <p class="text-secondary mb-2">
                            {{ $team->description ?? 'No team description available.' }}
                        </p>

                        <small class="text-secondary">
                            <i class="bi bi-calendar3 me-1"></i>
                            Created {{ $team->created_at->format('M d, Y') }}
                        </small>
                    </div>

                </div>

                {{-- Team Actions --}}
                <div class="d-flex gap-2 align-items-start">

                    <button type="button"
                            class="btn btn-outline-primary rounded-3"
                            disabled
                            title="Coming soon">
                        <i class="bi bi-person-plus me-1"></i>
                        Invite Members
                    </button>

                    <button type="button"
                            class="btn btn-light border rounded-3"
                            disabled
                            title="Coming soon">
                        <i class="bi bi-gear me-1"></i>
                        Settings
                    </button>

                </div>

            </div>
        </div>
    </div>


    {{-- Team Information --}}
    <div class="row g-4">

        {{-- Left Column --}}
        <div class="col-lg-4">

            {{-- Team Owner --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-award me-2 text-primary"></i>
                        Team Owner
                    </h5>
                </div>

                <div class="card-body px-4 pb-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle bg-primary
                                    bg-opacity-10 text-primary
                                    d-flex align-items-center
                                    justify-content-center"
                             style="width: 48px; height: 48px;">
                            <i class="bi bi-person-fill fs-4"></i>
                        </div>

                        <div>
                            <h6 class="fw-semibold mb-1">
                                {{ $team->owner->name }}
                            </h6>

                            <small class="text-secondary">
                                {{ $team->owner->email }}
                            </small>
                        </div>

                    </div>

                    <div class="mt-3">
                        <span class="badge bg-warning-subtle text-warning-emphasis
                                     rounded-pill px-3 py-2">
                            <i class="bi bi-crown me-1"></i>
                            Owner
                        </span>
                    </div>

                </div>
            </div>


            {{-- Team Members --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0
                            pt-4 px-4 d-flex justify-content-between">

                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-people me-2 text-primary"></i>
                        Members
                    </h5>

                    <span class="badge bg-primary-subtle
                                 text-primary rounded-pill">
                        {{ count($team->users) }}
                    </span>

                </div>

                <div class="card-body px-4 pb-4">

                    @forelse ($team->users as $member)

                        <div class="d-flex align-items-center
                                    justify-content-between mb-3">

                            <div class="d-flex align-items-center gap-2">

                                <div class="rounded-circle bg-light
                                            d-flex align-items-center
                                            justify-content-center"
                                     style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-secondary"></i>
                                </div>

                                <div>
                                    <h6 class="mb-0 fw-semibold">
                                        {{ $member->name }}
                                    </h6>

                                    <small class="text-secondary">
                                        {{ $member->email }}
                                    </small>
                                </div>

                            </div>

                            <span class="badge rounded-pill
                                {{ $member->pivot->role === 'owner'
                                    ? 'bg-warning-subtle text-warning-emphasis'
                                    : ($member->pivot->role === 'admin'
                                        ? 'bg-info-subtle text-info-emphasis'
                                        : 'bg-light text-dark') }}">

                                {{ ucfirst($member->pivot->role) }}

                            </span>

                        </div>

                    @empty

                        <div class="text-center py-3">
                            <i class="bi bi-people fs-2 text-secondary"></i>
                            <p class="text-secondary mt-2 mb-0">
                                No members yet.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>

        </div>


        {{-- Right Column --}}
        <div class="col-lg-8">

            {{-- Team Ideas --}}
            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0
                            pt-4 px-4">

                    <div class="d-flex justify-content-between
                                align-items-center">

                        <div>
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-lightbulb me-2 text-primary"></i>
                                Team Ideas
                            </h5>

                            <small class="text-secondary">
                                Ideas shared with this team
                            </small>
                        </div>

                        <span class="badge bg-primary-subtle
                                     text-primary rounded-pill">
                            {{ count($team->ideas) ?? 0 }} Ideas
                        </span>

                    </div>

                </div>

                <div class="card-body px-4 pb-4">

                    @forelse ($team->ideas ?? [] as $idea)

                        <div class="border rounded-3 p-3 mb-3">

                            <div class="d-flex justify-content-between
                                        align-items-start gap-2">

                                <h6 class="fw-bold mb-1">
                                    {{ $idea->title }}
                                </h6>

                                @if ($idea->status)
                                    <span class="badge bg-light text-dark">
                                        {{ $idea->status->name ?? $idea->status }}
                                    </span>
                                @endif

                            </div>

                            <p class="text-secondary small mb-0">
                                {{ Str::limit($idea->description, 120) }}
                            </p>

                        </div>

                    @empty

                        <div class="text-center py-5">

                            <div class="bg-primary bg-opacity-10
                                        text-primary rounded-circle
                                        d-inline-flex align-items-center
                                        justify-content-center mb-3"
                                 style="width: 70px; height: 70px;">

                                <i class="bi bi-lightbulb fs-2"></i>

                            </div>

                            <h6 class="fw-bold">
                                No Team Ideas Yet
                            </h6>

                            <p class="text-secondary mb-0">
                                Ideas shared with this team will appear here.
                            </p>

                        </div>

                    @endforelse

                </div>
            </div>


            {{-- Team Workspace Information --}}
            <div class="card border-0 shadow-sm rounded-4 mt-4">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="bg-success bg-opacity-10
                                    text-success rounded-3 p-3">
                            <i class="bi bi-shield-check fs-3"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">
                                Private Team Workspace
                            </h6>

                            <p class="text-secondary small mb-0">
                                Only team members can access this workspace.
                            </p>
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>
</div>

</x-layout>
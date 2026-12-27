
<x-layout>

    <div class="container py-5">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold">My Ideas 💡</h1>
                <p class="text-muted mb-0">
                    Manage your thoughts and turn them into reality.
                </p>
            </div>

            <x-form.create-form-field
                for="createIdeaModal"
                label="Create Idea"
            />
        </div>

        {{-- Status Filters --}}
        <div class="mb-4">

            <a href="/ideas"
               class="btn rounded-pill me-2 mb-2
               {{ request()->has('status') ? 'btn-outline-primary' : 'btn-primary text-white' }}">

                All
                <span class="badge text-bg-secondary">
                    {{ $statusCount->get('all') }}
                </span>
            </a>

            @foreach (App\Enums\IdeaStatus::cases() as $status)

                <x-idea-filter
                    :status="$status"
                    :statusCount="$statusCount"
                />

            @endforeach

        </div>

        {{-- Ideas Cards --}}
        <div class="row g-4">

            @forelse ($ideas as $idea)

                <div class="col-md-6 col-lg-4">

                    <x-card
                        :idea="$idea"
                        href="{{ route('ideas.show', $idea) }}"
                    >
                        @if($idea->image_path)
                        {{-- Idea Image --}}
                        <img
                            src="{{ asset('storage/' . $idea->image_path) }}"
                            class="card-img-top"
                            alt="{{ $idea->title }}"
                            style="height: 150px; object-fit: cover;"
                        >
                        @endif

                        <div class="card-body p-3">

                            {{-- Idea Title --}}
                            <h5 class="card-title fw-bold mb-2">
                                {{ $idea->title }}
                            </h5>

                            {{-- Idea Status --}}
                            <div class="mb-2">
                                <x-idea-status :idea="$idea" />
                            </div>

                            {{-- Idea Description --}}
                            <p class="card-text text-secondary mb-1">
                                {!! Str::limit($idea->formattedDescription, 120) !!}
                            </p>

                            {{-- Created Time --}}
                            <div class="border-top pt-2">

                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $idea->created_at->diffForHumans() }}
                                </small>

                            </div>

                        </div>

                    </x-card>

                </div>

            @empty

                {{-- Empty State --}}
                <div class="col-12">

                    <div class="text-center bg-white rounded-4 shadow-sm p-5">

                        <i class="bi bi-lightbulb text-warning"
                           style="font-size: 60px;"></i>

                        <h4 class="fw-bold mt-3">
                            No Ideas Yet!
                        </h4>

                        <p class="text-muted">
                            Start capturing your creative thoughts today.
                        </p>

                        <x-form.create-form-field
                            for="createIdeaModal"
                            label="Create Your First Idea"
                        />

                    </div>

                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $ideas->links() }}
        </div>

        {{-- Create Idea Modal --}}
        <x-createModal />

    </div>

</x-layout>

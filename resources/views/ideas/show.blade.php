
<x-layout>

    <style>
        .idea-page {
            background: #f8fafc;
            min-height: 100vh;
        }

        .idea-card {
            background: #fff;
            border: 1px solid #e8edf5;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, .04);
        }

        .idea-cover {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 14px;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
        }

        .step-item {
            background: #f8fafc;
            border: 1px solid #e8edf5;
            border-radius: 12px;
            padding: 14px;
            transition: .2s ease;
        }

        .step-item:hover {
            background: #f1f5f9;
            border-color: #bfdbfe;
        }

        .step-number {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .step-toggle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .2s ease;
        }

        .step-toggle:hover {
            background: #dbeafe;
        }

        .resource-item {
            background: #f8fafc;
            border: 1px solid #e8edf5;
            border-radius: 12px;
            padding: 13px;
            transition: .2s ease;
        }

        .resource-item:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .section-divider {
            border-color: #e2e8f0;
            opacity: 1;
            margin: 25px 0;
        }
    </style>

    <div class="idea-page py-5">
        <div class="container">

            {{-- Top Navigation --}}
            <div class="d-flex justify-content-between
                        align-items-center flex-wrap gap-3 mb-4">

                <a href="{{ route('ideas.index') }}"
                   class="text-decoration-none text-secondary
                          d-inline-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i>
                    Back to Ideas
                </a>

                <div class="d-flex gap-2">

                    <x-form.create-form-field
                        for="editIdeaModal"
                        label="Edit Idea"
                    />

                    <form action="{{ route('ideas.destroy', $idea) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this idea?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="btn btn-outline-danger rounded-3">
                            <i class="bi bi-trash me-1"></i>
                            Delete
                        </button>
                    </form>

                </div>
            </div>

            {{-- Main Content --}}
            <div class="row g-4">

                {{-- Left Column --}}
                <div class="col">

                    <div class="idea-card p-3 p-md-4">

                        {{-- Image --}}
                        @if($idea->image_path)
                            <div class="mb-4">
                                <img
                                    src="{{ asset('storage/' . $idea->image_path) }}"
                                    alt="{{ $idea->title }}"
                                    class="idea-cover"
                                >
                            </div>
                            

                        @endif

                        {{-- Title & Status --}}
                        <div class="mb-4">

                            <h2 class="fw-bold text-dark mb-3">
                                {{ $idea->title }}
                            </h2>

                            <div class="d-flex align-items-center
                                        flex-wrap gap-3">

                                <x-idea-status :idea="$idea" />

                                <small class="text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Created
                                    {{ $idea->created_at->diffForHumans() }}
                                </small>

                            </div>
                        </div>

                        <hr class="section-divider">

                        {{-- Description --}}
                        <section class="mb-4">

                            <h5 class="section-title mb-3">
                                <i class="bi bi-card-text text-primary me-2"></i>
                                About this idea
                            </h5>

                            <p class="text-secondary lh-lg mb-0 markdown-content">
                                {!! $idea->formattedDescription !!}
                                {{-- {!! $html !!} --}}
                            </p>

                        </section>

                        <hr class="section-divider">

                        {{-- Steps --}}
                        <section>

                            <div class="d-flex justify-content-between
                                        align-items-center mb-3">

                                <h5 class="section-title mb-0">
                                    <i class="bi bi-list-check text-primary me-2"></i>
                                    Project Steps
                                </h5>

                                <span class="badge rounded-pill
                                             bg-primary-subtle text-primary px-3 py-2">
                                    {{ $idea->steps->count() }} Steps
                                </span>

                            </div>

                            <div class="d-flex flex-column gap-2">

                                @forelse($idea->steps as $index => $step)

                                    <form action="{{ route('steps.update', $step) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <div class="step-item d-flex
                                                    align-items-center gap-3">

                                            {{-- Step Number --}}
                                            <div class="step-number"
                                                 style="background: {{ $step->completed ? '#dcfce7' : '#dbeafe' }}">

                                                @if($step->completed)

                                                    <i class="bi bi-check-lg
                                                              text-success fs-5"></i>

                                                @else

                                                    <span class="fw-bold text-primary">
                                                        {{ $index + 1 }}
                                                    </span>

                                                @endif

                                            </div>

                                            {{-- Step Details --}}
                                            <div class="flex-grow-1">

                                                <p class="mb-1 fw-semibold
                                                          {{ $step->completed
                                                            ? 'text-muted text-decoration-line-through'
                                                            : 'text-dark' }}">

                                                    {{ $step->description }}

                                                </p>

                                                {{-- <small class="{{ $step->completed
                                                    ? 'text-success'
                                                    : 'text-secondary' }}">

                                                    {{ $step->completed
                                                        ? 'Completed'
                                                        : 'Pending' }}

                                                </small> --}}

                                            </div>

                                            {{-- Completion Button --}}
                                            <button type="submit"
                                                    class="btn step-toggle border-0 p-0"
                                                    aria-label="{{ $step->completed ? 'Mark as pending' : 'Mark as completed' }}">

                                                <i class="bi {{
                                                    $step->completed
                                                    ? 'bi-check-circle-fill text-success'
                                                    : 'bi-circle text-secondary'
                                                }} fs-4"></i>

                                            </button>

                                        </div>

                                    </form>

                                @empty

                                    <div class="text-center py-4
                                                bg-light rounded-3">

                                        <i class="bi bi-list-check
                                                  text-secondary fs-2"></i>

                                        <p class="text-muted mb-0 mt-2">
                                            No steps added yet.
                                        </p>

                                    </div>

                                @endforelse

                            </div>

                        </section>

                    </div>

                </div>

                {{-- Right Column --}}
                <div class="col-lg-4">

                    {{-- Related Links --}}
                    <div class="idea-card p-4 mb-4">

                        <h5 class="section-title mb-3">
                            <i class="bi bi-link-45deg text-primary me-2"></i>
                            Related Resources
                        </h5>

                        <div class="d-flex flex-column gap-2">

                            @forelse($idea->links ?? [] as $link)

                                <a href="{{ $link }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="resource-item text-decoration-none
                                          d-flex align-items-center gap-3">

                                    <div class="rounded-3 p-2
                                                bg-primary-subtle">

                                        <i class="bi bi-globe2
                                                  text-primary fs-5"></i>

                                    </div>

                                    <div class="flex-grow-1 overflow-hidden">

                                        <span class="text-primary small
                                                     text-break">
                                            {{ $link }}
                                        </span>

                                    </div>

                                    <i class="bi bi-box-arrow-up-right
                                              text-secondary"></i>

                                </a>

                            @empty

                                <div class="text-center py-3">

                                    <i class="bi bi-link-45deg
                                              text-secondary fs-2"></i>

                                    <p class="text-muted small mb-0 mt-2">
                                        No related links added yet.
                                    </p>

                                </div>

                            @endforelse

                        </div>

                    </div>

                    {{-- Idea Information --}}
                    <div class="idea-card p-4">

                        <h5 class="section-title mb-3">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Idea Information
                        </h5>

                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-secondary small">
                                Total Steps
                            </span>

                            <span class="fw-semibold">
                                {{ $idea->steps->count() }}
                            </span>

                        </div>

                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-secondary small">
                                Completed Steps
                            </span>

                            <span class="fw-semibold text-success">
                                {{ $idea->steps->where('completed', true)->count() }}
                            </span>

                        </div>

                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-secondary small">
                                Related Links
                            </span>

                            <span class="fw-semibold">
                                {{ count($idea->links ?? []) }}
                            </span>

                        </div>

                        <hr class="section-divider">

                        <div class="mb-3">

                            <small class="text-secondary d-block mb-1">
                                Created At
                            </small>

                            <span class="small fw-medium">
                                {{ $idea->created_at->format('M d, Y') }}
                            </span>

                        </div>

                        <div>

                            <small class="text-secondary d-block mb-1">
                                Last Updated
                            </small>

                            <span class="small fw-medium">
                                {{ $idea->updated_at->diffForHumans() }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

    <x-editIdeaModal :idea="$idea" />

    {{-- Edit Idea Modal --}}
    {{-- <div class="modal fade" id="editIdeaModal" tabindex="-1"
         aria-labelledby="ideaModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content rounded-4 border-0 shadow">

                <div class="modal-header border-0 px-4 pt-4">

                    <h5 class="modal-title fw-bold" id="ideaModalLabel">
                        <i class="bi bi-pencil-square text-primary me-2"></i>
                        Edit Idea
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                    </button>

                </div>

                <div class="modal-body px-4 pb-4">

                    <form action="{{ route('ideas.update', $idea) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <x-form.form-field
                            label="Title"
                            name="title"
                            :dbName="$idea->title"
                            formName="updateIdea"
                        />

                        <x-form.form-text-area
                            label="Description"
                            name="description"
                            :dbName="$idea->description"
                            formName="updateIdea"
                        />

                        <div class="d-flex justify-content-end
                                    gap-2 mt-4">

                            <button type="button"
                                    class="btn btn-light rounded-3"
                                    data-bs-dismiss="modal">
                                Cancel
                            </button>

                            <button type="submit"
                                    class="btn btn-primary rounded-3 px-4">
                                <i class="bi bi-check-lg me-1"></i>
                                Save Changes
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div> --}}

    {{-- Reopen modal when validation fails --}}
    {{-- @if ($errors->getBag('updateIdea')->any())

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const modalElement =
                    document.getElementById('editIdeaModal');

                const modal =
                    bootstrap.Modal.getOrCreateInstance(modalElement);

                modal.show();

            });
        </script>

    @endif --}}

</x-layout>

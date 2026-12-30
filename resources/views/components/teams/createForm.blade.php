
<div class="modal fade" id="createTeamModal" tabindex="-1"
     aria-labelledby="createTeamModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow p-4">

            {{-- Modal Header --}}
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="createTeamModalLabel">
                    <i class="bi bi-people-fill me-2 text-primary"></i>
                    Create New Team
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body">

                <form action="{{ route('teams.store') }}" method="POST">
                    @csrf

                    {{-- Team Name --}}
                    <x-form.form-field
                        label="Team Name"
                        name="name"
                        formName="createTeam"
                    />

                    {{-- Team Description --}}
                    <x-form.form-text-area
                        label="Description"
                        name="description"
                        formName="createTeam"
                    />

                    {{-- Information --}}
                    <div class="alert alert-light border rounded-3 small">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        You will automatically become the owner of this team.
                        You can invite members later.
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button"
                                class="btn btn-light rounded-3"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit"
                                class="btn btn-primary rounded-3 px-4"
                                data-test="create-team">
                            <i class="bi bi-plus-lg me-1"></i>
                            Create Team
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

{{-- Auto-open modal after validation errors --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        @if ($errors->getBag('createTeam')->any() || session('openCreateTeamModal'))

            const modalElement = document.getElementById('createTeamModal');

            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            modal.show();

        @endif

    });
</script>

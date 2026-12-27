

<div class="modal fade" id="createIdeaModal" tabindex="-1"
     aria-labelledby="ideaModalLabel" aria-hidden="true"
     
     >

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4 border-0 shadow p-4">

            <!-- Modal Header -->
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="ideaModalLabel">
                    Create New Idea
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">

                <form action="{{ route('ideas.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <x-form.form-field label="Title" name="title" formName="createIdea"  />  
                    
                     <x-form.form-field label="Photo" name="photo" type="file" accept="image/" formName="createIdea" />
                   <label for="IdeaStatus"
                                       class="form-label fw-semibold">
                                    Idea Status
                    </label>
                    <div x-data="{ selected: 'pending' }"
                                class="mb-3">

                    @foreach (App\Enums\IdeaStatus::cases() as $status)

                                <button
                            type="button"
                            @click="selected = '{{ $status->value }}'"
                            :class="selected === '{{ $status->value }}'
                                ? 'btn-primary'
                                : 'btn-outline-primary'"
                            class="btn me-2 rounded-pill"
                            data-test = "btn-status-{{ $status->value }}"
                        >
                            {{ $status->name }}
                        </button>
                        <input type="hidden" name="status" :value="selected">

                    @endforeach

                </div>

                    <x-form.form-text-area label="Description" name="description" formName="createIdea" />
                    {{-- for steps --}}
                    <fieldset >
                    <legend class="label">Steps</legend>
                    <div class="mb-3" x-data = "{
                                    'newStep' : '',
                                    'steps' : []
                                    }">
                    
                    <template x-for="(step, index) in steps"> 
                        <div class="input-group input-group-lg mb-2">
                            <input type="text" name="steps[]" id="" x-model="step" class="form-control">

                            <button type="button" class="btn btn-outline-dark"
                               @click = "steps.splice(index, 1)">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        </div>
                        
                    </template>
                    <div class="input-group input-group-lg">                
                    <input type="text"
                           
                            x-model = "newStep"
                           
                            
                            class="form-control @error('steps')
                                is-invalid
                            @enderror"
                            data-test="new-step"
                            placeholder="Enter your step"
                            
                            spellcheck="false"
                            >
                    @error('steps')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror                   

                        <button type="button" class="btn btn-outline-dark"
                                @click="steps.push(newStep.trim()); newStep = '' "
                                :disabled="newStep.trim().length === 0 "
                                data-test="step-add-btn">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    
                </div>

                   </fieldset>

                   {{-- for links  --}}
                   <fieldset >
                    <legend class="label">Links</legend>
                    <div class="mb-3" x-data = "{
                                    'newLink' : '',
                                    'links' : []
                                    }">
                    
                    <template x-for="(link, index) in links"> 
                        <div class="input-group input-group-lg mb-2">
                            <input type="text" name="links[]" id="" x-model="link" class="form-control">

                            <button type="button" class="btn btn-outline-dark"
                               @click = "links.splice(index, 1)">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        </div>
                        
                    </template>
                    <div class="input-group input-group-lg">                
                    <input type="url"
                           
                            x-model = "newLink"
                            x-ref="linkInput"
                            id="link"
                            class="form-control @error('links')
                                is-invalid
                            @enderror"
                            data-test="new-link"
                            placeholder="Enter your link"
                            autocomplete="url"
                            spellcheck="false"
                            >
                    @error('links')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror                   
                        {{-- || !$refs.linkInput.checkValidity() --}}
                        <button type="button" class="btn btn-outline-dark"
                                @click="links.push(newLink.trim()); newLink = '' "
                                :disabled="newLink.trim().length === 0 "
                                data-test="link-add-btn">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    
                </div>

                   </fieldset>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button"
                                class="btn btn-light rounded-3"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit"
                                class="btn btn-primary rounded-3 px-4"
                                data-test="create-idea">
                            Create Idea
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>

 {{-- Auto-open modal when validation errors exist  --}}
{{-- @if ($errors->getBag('createIdea')->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('createIdeaModal');

            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            modal.show();
        });
    </script>
@endif --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        @if (session('openCreateIdeaModal'))
            const modalElement = document.getElementById('createIdeaModal');

            const modal = new bootstrap.Modal(modalElement);

            modal.show();
        @endif

    });
</script>
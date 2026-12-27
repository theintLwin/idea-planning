@props([
    'idea'
])

<div class="modal fade" id="editIdeaModal" tabindex="-1"
     aria-labelledby="ideaModalLabel" aria-hidden="true"
     
     >

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4 border-0 shadow p-4">

            <!-- Modal Header -->
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="ideaModalLabel">
                    Edit Idea
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">

                <form action="{{ route('ideas.update',$idea) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <x-form.form-field label="Title" name="title" formName="editIdea" :dbName="$idea->title" /> 
                    {{-- Photo part   --}}
                    <label for="photo"
                                       class="form-label fw-semibold">
                                    Photo
                    </label>
                    @if($idea->image_path)
                        <div class="mb-2 d-flex justify-content-between">
                                <img
                                    src="{{ asset('storage/' . $idea->image_path) }}"
                                    alt="{{ $idea->title }}"
                                    class="idea-cover"
                                    id="photo"
                                    style="width:200px; height:100px;"
                                    formName="editIdea"
                                >
                                <button class="btn btn-outline-dark " form="delete-image-form">Remove Image</button>
                    </div>
                        
                    @endif
                     <input label="Photo" name="photo" type="file" accept="image/" formName="editIdea" class="form-control form-control-lg mb-2 @error('photo', 'editIdea') is-invalid @enderror" />
                     @error('photo','editIdea')
                                    <div class="text-danger small mt-1 invalid-feedback">
                                        {{ $message }}
                                    </div>
                    @enderror
                     {{-- end photo part --}}
                   <label for="IdeaStatus"
                                       class="form-label fw-semibold">
                                    Idea Status
                    </label>
                    <div x-data="{ selected: @js(old('status',$idea->status)) }"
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

                    <x-form.form-text-area label="Description" name="description" formName="editIdea" :dbName="$idea->description"/>
                    {{-- for steps --}}
                    <fieldset >
                    <legend class="label">Steps</legend>
                    <div class="mb-3" x-data = "{
                                    'newStep' : '',
                                    'steps' : @js(old('steps', $idea->steps->map->only(['id', 'description', 'completed'])))
                                    }">
                    
                    <template x-for="(step, index) in steps" :key="step.id"> 
                        <div class="input-group input-group-lg mb-2">
                            <input type="text" :name="`steps[${index}][description]`" id="" x-model="step.description" class="form-control">
                            <input type="hidden" :name="`steps[${index}][completed]`" id="" x-model="step.completed? '1': '0' " class="form-control">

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
                                @click="
                                steps.push({'description':newStep.trim(), 'completed':false}); newStep = '' 
                                " 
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
                                    'links' : @js(old('links', $idea->links ?? []))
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

                        <button type="button" class="btn btn-outline-dark"
                                @click="links.push(newLink.trim()); newLink = '' "
                                :disabled="newLink.trim().length === 0 || !$refs.linkInput.checkValidity()"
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
                            Update Idea
                        </button>
                    </div>

                </form>
                @if($idea->image_path)
                    <form action="{{ route('idea.image.delete',$idea) }}" method="POST" id="delete-image-form">
                    @csrf
                    @method('DELETE')
                    </form>
                @endif

            </div>

        </div>
    </div>
</div>

 {{-- Auto-open modal when validation errors exist  --}}
{{-- @if ($errors->getBag('editIdea')->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('editIdeaModal');

            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

            modal.show();
        });
    </script>
@endif --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        @if (session('openEditIdeaModal'))
            const modalElement = document.getElementById('editIdeaModal');

            const modal = new bootstrap.Modal(modalElement);

            modal.show();
        @endif

    });
</script>
@props(['for', 'label'])
<button type="button"
        class="btn btn-primary rounded-3"
        data-test="{{ $label=='Create Idea' ? 'create-idea-btn' : 'edit-idea-btn'}}"
        data-bs-toggle="modal"
        data-bs-target="#{{ $for }}">
        
        @if($label == 'Edit Idea' )
                <i class='bi bi-pencil-square me-2'></i>

        @else
                <i class='bi bi-plus-lg me-1'></i>

        @endif
        
    {{ $label }}
</button>



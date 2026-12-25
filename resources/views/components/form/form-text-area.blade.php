
@props([
    'label',
    'name',
    'dbName' => null,
    'formName' => 'default',
])

<div class="mb-3">

    {{-- Label --}}
    <label for="{{ $name }}" class="form-label fw-semibold">
        {{ $label }}
    </label>

    {{-- Textarea --}}
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="4"
        class="form-control rounded-3 @error($name, $formName) is-invalid @enderror"
        placeholder="Enter your {{ strtolower($label) }}"
    >{{ old($name, $dbName) }}</textarea>

    {{-- Validation Error --}}
    @error($name, $formName)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

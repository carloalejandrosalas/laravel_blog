@props(['name' => '', 'label' => '', 'checked' => false, 'helper-text' => ''])
<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="{{ $name }}" id="{{ $name }}"
        {{ $checked ? 'checked' : '' }} value="yes" />
    <label class="form-check-label" for="{{ $name }}">
        {{ $label }}
    </label>
    @if ($helperText)
        <div class="d-block">
            <small class="form-text text-muted">{{ $helperText }}</small>
        </div>
    @endif
</div>

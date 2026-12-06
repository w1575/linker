@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="grid gap-2">
    <label class="text-sm font-semibold" for="{{ $name }}">{{ $label }}</label>
    <input {{ $attributes->merge(['class' => 'field']) }} id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @unless ($type === 'password') value="{{ old($name, $value) }}" @endunless
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @error($name)
        <p id="{{ $name }}-error" class="text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

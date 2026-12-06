<x-form-field name="origin" label="Оригинальный адрес" type="url" :value="$link->origin ?? ''" placeholder="https://example.com" maxlength="255" required />
@isset($link)
    <div class="grid gap-2">
        <label class="text-sm font-semibold" for="short-code">Короткий код</label>
        <input class="field bg-canvas font-mono" id="short-code" value="{{ $link->short }}" readonly>
    </div>
@endisset

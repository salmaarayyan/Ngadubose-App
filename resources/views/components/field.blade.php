@props(['name', 'label', 'required' => false, 'hint' => null])
<div>
    <label for="{{ $name }}" class="label">{{ $label }}@if ($required)<span class="text-red-600" aria-hidden="true"> *</span>@endif</label>
    {{ $slot }}
    @if ($hint)<p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>@endif
    @error($name)<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
</div>

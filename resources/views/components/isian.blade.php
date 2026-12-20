@props(['name', 'label', 'type' => 'text', 'value' => null, 'wajib' => false, 'bantuan' => null])
@php
    $bagian = explode('.', $name);
    $namaHtml = $bagian[0] . collect(array_slice($bagian, 1))->map(fn ($b) => "[{$b}]")->implode('');
    $id = str_replace('.', '_', $name);
    $nilai = old($name, $value);
@endphp
<div {{ $attributes->only('class') }}>
    <label for="{{ $id }}" class="block font-medium text-sm text-gray-700">
        {{ $label }}@if ($wajib)<span class="text-red-600"> *</span>@endif
    </label>
    <input id="{{ $id }}" name="{{ $namaHtml }}" type="{{ $type }}" value="{{ $nilai }}"
           {{ $attributes->except('class') }}
           class="block mt-1 w-full border-gray-300 rounded-md shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500 @error($name) border-red-400 @enderror">
    @if ($bantuan)
        <p class="mt-1 text-xs text-gray-500">{{ $bantuan }}</p>
    @endif
    <x-input-error :messages="$errors->get($name)" class="mt-1" />
</div>

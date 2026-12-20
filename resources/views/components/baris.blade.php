@props(['label', 'nilai' => null])
<div class="py-2 sm:grid sm:grid-cols-3 sm:gap-4">
    <dt class="text-sm text-gray-500">{{ $label }}</dt>
    <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0">{{ filled($nilai) ? $nilai : '-' }}</dd>
</div>

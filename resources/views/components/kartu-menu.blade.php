@props(['href', 'judul', 'deskripsi'])
<a href="{{ $href }}"
   class="group flex items-center gap-5 bg-white sm:rounded-lg p-6 border border-gray-200 shadow-sm
          transition hover:shadow-md hover:border-indigo-400 hover:-translate-y-0.5
          focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600
                 transition group-hover:bg-indigo-600 group-hover:text-white">
        {{ $ikon }}
    </span>
    <span class="flex-1">
        <span class="block font-semibold text-gray-900 group-hover:text-indigo-700">{{ $judul }}</span>
        <span class="mt-1 block text-sm text-gray-600">{{ $deskripsi }}</span>
    </span>
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
         class="h-6 w-6 shrink-0 text-gray-400 transition group-hover:translate-x-1 group-hover:text-indigo-600" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
    </svg>
</a>

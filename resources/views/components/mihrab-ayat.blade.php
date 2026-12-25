@props(['jenis'])
{{-- Lengkungan mihrab berisi ayat yang sesuai dengan isi halaman --}}
@php
    [$arab, $arti, $sumber] = [
        'nikah' => [
            'وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا',
            'Di antara tanda-tanda kebesaran-Nya, Dia menciptakan untukmu pasangan dari jenismu sendiri agar kamu merasa tenteram kepadanya.',
            'QS. Ar-Rum: 21',
        ],
        'masjid' => [
            'إِنَّمَا يَعْمُرُ مَسَاجِدَ اللَّهِ مَنْ آمَنَ بِاللَّهِ وَالْيَوْمِ الْآخِرِ',
            'Sesungguhnya yang memakmurkan masjid-masjid Allah hanyalah orang yang beriman kepada Allah dan hari akhir.',
            'QS. At-Taubah: 18',
        ],
        'majelis' => [
            'يَرْفَعِ اللَّهُ الَّذِينَ آمَنُوا مِنكُمْ وَالَّذِينَ أُوتُوا الْعِلْمَ دَرَجَاتٍ',
            'Allah akan mengangkat derajat orang-orang yang beriman di antaramu dan orang-orang yang diberi ilmu.',
            'QS. Al-Mujadilah: 11',
        ],
        'wakaf' => [
            'لَن تَنَالُوا الْبِرَّ حَتَّىٰ تُنفِقُوا مِمَّا تُحِبُّونَ',
            'Kamu tidak akan memperoleh kebajikan sebelum menginfakkan sebagian harta yang kamu cintai.',
            'QS. Ali Imran: 92',
        ],
    ][$jenis];
@endphp
<figure class="relative mx-auto w-full max-w-sm text-center lg:mr-0">
    {{-- Bingkai lengkung: ikut memanjang mengikuti panjang teks --}}
    <svg class="absolute inset-0 h-full w-full" viewBox="0 0 400 480" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path d="M4 478V190C4 100 120 78 200 3c80 75 196 97 196 187v288z" class="fill-[#0F3D2E] stroke-amber-400" stroke-width="2" vector-effect="non-scaling-stroke" />
        <path d="M18 466V194c0-78 108-102 182-170 74 68 182 92 182 170v272z" class="stroke-amber-400/40" stroke-width="1" vector-effect="non-scaling-stroke" />
    </svg>
    <div class="relative px-8 pb-10 pt-24 sm:px-10">
        <blockquote lang="ar" dir="rtl" class="font-arab text-2xl leading-[2.1] text-amber-300 sm:text-[1.75rem]">{{ $arab }}</blockquote>
        <p class="mt-4 text-sm leading-relaxed text-emerald-100">{{ $arti }}</p>
        <figcaption class="mt-3 text-sm font-bold">{{ $sumber }}</figcaption>
    </div>
</figure>

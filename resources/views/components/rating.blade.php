@props(['nilai' => 0])
<span class="gk-stars" role="img" aria-label="Rating {{ number_format($nilai, 1, ',', '.') }} dari 5">{{ str_repeat('★', (int) round($nilai)) }}{{ str_repeat('☆', 5 - (int) round($nilai)) }}</span>

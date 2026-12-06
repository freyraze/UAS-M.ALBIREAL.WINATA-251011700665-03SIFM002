@php $n = (int) round($nilai ?? 0); @endphp
<span class="bintang" aria-label="Rating {{ $n }} dari 5">@for ($i = 1; $i <= 5; $i++)<span class="{{ $i <= $n ? 'on' : '' }}">&#9733;</span>@endfor</span>

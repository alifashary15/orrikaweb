@php($n = (int) round($value ?? 0))
<span class="o-star" aria-label="{{ $n }} dari 5">{{ str_repeat('★', $n) }}<span class="o-star-off">{{ str_repeat('★', 5 - $n) }}</span></span>

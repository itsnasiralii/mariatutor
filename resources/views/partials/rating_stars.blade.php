@php
  $rating = (float) ($rating ?? 0);
  $filled = (int) floor($rating + 0.5);
@endphp
<span class="rating" role="img" aria-label="{{ number_format($rating, 1) }} out of 5 stars">
  <span class="stars" aria-hidden="true">{{ str_repeat('★', $filled) }}{{ str_repeat('☆', 5 - $filled) }}</span>
  <strong>{{ number_format($rating, 1) }}</strong>
  @if(isset($count))
    <span class="muted">({{ $count }} {{ \Illuminate\Support\Str::plural('review', $count) }})</span>
  @endif
</span>

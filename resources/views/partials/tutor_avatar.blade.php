@php
  $size = $size ?? 64;
  $cleanName = trim(preg_replace('/^(Prof\.|Dr\.|Ms\.|Mr\.|Mrs\.|Engr\.)\s*/i', '', (string) $tutor->full_name));
  $parts = preg_split('/\s+/', $cleanName) ?: [];
  $initials = mb_strtoupper(mb_substr($parts[0] ?? 'T', 0, 1).mb_substr($parts[1] ?? '', 0, 1));
@endphp
@if($tutor->has_public_photo)
  <img src="{{ route('tutors.photo', $tutor->tutor_code) }}" alt="Photo of {{ $tutor->full_name }}" width="{{ $size }}" height="{{ $size }}" loading="lazy"
       style="width:{{ $size }}px; height:{{ $size }}px; border-radius:50%; object-fit:cover; border:2px solid #e0e7ff; display:block; margin-bottom:8px;">
@else
  <div aria-hidden="true"
       style="width:{{ $size }}px; height:{{ $size }}px; border-radius:50%; background:#e0e7ff; color:#4338ca; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:{{ (int) round($size * 0.36) }}px; margin-bottom:8px;">
    {{ $initials }}
  </div>
@endif

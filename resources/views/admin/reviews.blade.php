@extends('layouts.base')
@section('title', 'Review Moderation | Maria Tutor')
@section('page_title', 'Review Moderation')

@section('content')
<div class="page-header">
  <div>
    <div class="breadcrumb">Operations / <span>Reviews</span></div>
    <h1>Review Moderation</h1>
    <p class="muted">Parent reviews appear publicly only after approval. Reject anything abusive, off-topic, or sharing contact details.</p>
  </div>
  <div class="actions">
    @foreach(['Pending' => 'Pending', 'Approved' => 'Approved', 'Rejected' => 'Rejected', 'all' => 'All'] as $value => $label)
      <a href="{{ route('admin.reviews', ['status' => $value]) }}" class="btn btn-sm {{ $status === $value ? 'btn-primary' : 'btn-secondary' }}">
        {{ $label }}@if($value === 'Pending' && $pendingCount > 0) ({{ $pendingCount }})@endif
      </a>
    @endforeach
  </div>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Tutor</th>
          <th>Parent</th>
          <th>Rating &amp; Comment</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($reviews as $review)
          <tr>
            <td>
              <strong>{{ $review->tutor->full_name ?? 'Tutor' }}</strong>
              <div class="muted" style="font-size:0.8rem;">{{ $review->tutor->tutor_code ?? '' }} · {{ $review->request->public_ref ?? '' }}</div>
            </td>
            <td>
              {{ $review->parent->parentProfile->full_name ?? $review->parent->name ?? 'Parent' }}
              <div class="muted" style="font-size:0.8rem;">{{ $review->created_at->format('M d, Y') }}</div>
            </td>
            <td style="max-width: 360px;">
              @include('partials.rating_stars', ['rating' => $review->rating])
              <div style="margin-top: 4px; font-size: 0.86rem;">{{ $review->body ?: '— No written comment —' }}</div>
            </td>
            <td>
              <span class="badge {{ $review->status === 'Approved' ? 'badge-success' : ($review->status === 'Rejected' ? 'badge-danger' : 'badge-warning') }}">{{ $review->status }}</span>
            </td>
            <td>
              <div style="display:flex; gap:6px; flex-wrap:wrap;">
                @if($review->status !== 'Approved')
                  <form method="POST" action="{{ route('admin.review_moderate', $review->id) }}" style="margin:0;">
                    @csrf
                    <input type="hidden" name="decision" value="Approved">
                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                  </form>
                @endif
                @if($review->status !== 'Rejected')
                  <form method="POST" action="{{ route('admin.review_moderate', $review->id) }}" style="margin:0;">
                    @csrf
                    <input type="hidden" name="decision" value="Rejected">
                    <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">No {{ $status === 'all' ? '' : strtolower($status) }} reviews right now.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div style="margin-top:20px;">
    {{ $reviews->links() }}
  </div>
</div>
@endsection

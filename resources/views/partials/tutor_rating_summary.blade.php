<div style="margin-bottom: 12px;">
  @if(($tutor->approved_reviews_count ?? 0) > 0)
    @include('partials.rating_stars', ['rating' => $tutor->approved_reviews_avg, 'count' => $tutor->approved_reviews_count])
    @if($tutor->latestApprovedReview && $tutor->latestApprovedReview->body)
      <blockquote class="review-quote">
        “{{ \Illuminate\Support\Str::limit($tutor->latestApprovedReview->body, 140) }}”
        <footer>— Verified parent</footer>
      </blockquote>
    @endif
  @else
    <span class="muted" style="font-size: 0.82rem;">No reviews yet</span>
  @endif
</div>

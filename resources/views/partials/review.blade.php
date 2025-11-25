<div class="review-card">
    <div class="dis_flex">
        <div class="col-md-2-cu">
            <img src="https://secure.gravatar.com/avatar/6b7a99a1225f2b7efecbd3ba21c150a4ce7d3cbcf2f74902b3a8e2633ee8013f?s=100&d=retro&r=g" alt="">
        </div>
        <div class="col-md-3-cu">
            <h6 class="mb-0">{{ $review->user->user_name }}</h6>
            <p class="mb-0">{{ $review->created_at->format('M d, Y') }}</p>
        </div>
        <div class="col-md-4-cu">
            <div class="rating d-flex">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($review->rating >= $i)
                        <i class="fas fa-star" style="color: orange;"></i>
                    @else
                        <i class="far fa-star" style="color: orange;"></i>
                    @endif
                @endfor
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-12">
            @if ($review->status == 'Pending')
                <p class="mb-0"><em>Your review is awaiting approval</em></p>
            @else
                <p class="mb-0"><em> {{ $review->status }} / {{ $review->review }}</em></p>
            @endif
        </div>
    </div>
</div>

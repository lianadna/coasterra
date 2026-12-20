{{-- Campaign card with live donation progress. Expects $camping. --}}
@php
	$collected = $camping->collected();
	$progress = $camping->progress();
@endphp
<div class="camping-card {{ $camping->isSuccessful() ? 'is-successful' : '' }}">
	<div class="thumb">
		<a href="{{ route('campingDetails', $camping) }}">
			<img alt="{{ $camping->title }}"
				src="{{ $camping->image ? Storage::url($camping->image) : asset('assets/img/thumbs/thumb-2.webp') }}">
		</a>
		<div class="category">
			<a href="{{ route('campingDetails', $camping) }}">{{ ucfirst($camping->category) }}</a>
		</div>
		@if ($camping->isSuccessful())
			<span class="ct-success-badge"><i class="fa-solid fa-circle-check"></i> Successful</span>
		@endif
	</div>
	<div class="content">
		<div class="content-top">
			<div class="date">
				<img alt="calendar-icon" src="{{ asset('assets/img/icons/calendar.svg') }}">
				<span>{{ $camping->statusLabel() }}</span>
			</div>
			<div class="title">
				<h3><a href="{{ route('campingDetails', $camping) }}">{{ $camping->title }}</a></h3>
			</div>
			<div class="text">
				<p>{{ Str::limit(strip_tags($camping->description), 100) }}</p>
			</div>
		</div>
		<div class="donation-wrap">
			<div class="d-top">
				<p>Donation Complete</p>
				<p>{{ $progress }}%</p>
			</div>
			<div aria-label="Donation progress" aria-valuemax="100" aria-valuemin="0"
				aria-valuenow="{{ $progress }}" class="progress" role="progressbar">
				<div class="progress-bar" style="width: {{ $progress }}%"></div>
			</div>
			<div class="fund">
				<p>Raised: <span>Rp {{ number_format($collected, 0, ',', '.') }}</span></p>
				<p>Goal: <span>Rp {{ number_format($camping->target, 0, ',', '.') }}</span></p>
			</div>
			<div class="d-bottom">
				<a class="e-primary-btn has-icon d-btn" href="{{ route('campingDonation', $camping) }}">Donate Now <span class="icon-wrap"><span class="icon"><i class="fa-regular fa-arrow-right"></i> <i class="fa-regular fa-arrow-right"></i></span></span></a>
			</div>
		</div>
	</div>
</div>

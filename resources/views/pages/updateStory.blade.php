@extends('layout.layout')

@section('title', $update->title.' - Coasterra')

@php
    $title = 'Campaign Update';
    $subTitle = 'Your Impact';
    $donor = $donation->donor;
    $campaignUrl = route('campingDetails', $camping);
    $caption = 'My donation helped: '.$update->title.' 🌱🌊 #'.str_replace(' ', '', ucwords($camping->title)).' with @coast.terra — see the progress: '.$campaignUrl;
@endphp

@section('content')
	<section class="ct-thanks p-t-100 p-b-120 p-t-xs-60 p-b-xs-80">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-xl-10">
					<div class="ct-thanks-head" data-aos="fade-up" data-aos-duration="800">
						<div class="ct-status is-confirmed"><i class="fa-solid fa-seedling"></i> Update from the field · {{ ($update->date ?? $update->created_at)->format('d M Y') }}</div>
						<h2>{{ $update->title }}</h2>
						@if ($update->description)
							<p style="white-space: pre-line;">{{ $update->description }}</p>
						@endif
						<p>Hi {{ $donor?->name }}, this is what your support for <strong>{{ $camping->title }}</strong> made possible. Share it so more people join in!</p>
					</div>

					<div class="ct-share-grid">
						<div class="ct-share-card" data-aos="fade-up" data-aos-duration="800">
							<h3>Story for Instagram</h3>
							<p>Made from the team's documentation in the field. Tag <strong>@coast.terra</strong> so we can repost you!</p>
							<div class="ct-canvas-wrap is-story"><canvas id="story-canvas" width="1080" height="1920" aria-label="Story image"></canvas></div>
							<div class="ct-share-actions">
								<button type="button" class="e-primary-btn" data-download="story-canvas" data-filename="coasterra-impact-story.png"><i class="fa-solid fa-download"></i> Download story</button>
								<button type="button" class="ct-btn-outline" data-share="story-canvas" data-filename="coasterra-impact-story.png"><i class="fa-brands fa-instagram"></i> Share to Instagram</button>
							</div>
						</div>

						<div class="ct-share-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
							<h3>Original documentation</h3>
							@if ($update->image)
								<a href="{{ Storage::url($update->image) }}" data-fancybox="update" class="ct-update-photo">
									<img src="{{ Storage::url($update->image) }}" alt="{{ $update->title }}">
								</a>
								<div class="ct-share-actions">
									<a class="ct-btn-outline" href="{{ Storage::url($update->image) }}" download><i class="fa-solid fa-image"></i> Download photo</a>
								</div>
							@else
								<p>No photo was attached to this update.</p>
							@endif
							<h3 class="m-t-30">Caption</h3>
							<textarea id="share-caption" class="form-control" rows="4" readonly>{{ $caption }}</textarea>
							<div class="ct-share-buttons">
								<button type="button" class="ct-social is-copy" data-copy="#share-caption"><i class="fa-regular fa-copy"></i> Copy caption</button>
								<a class="ct-social is-wa" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($caption) }}"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
								<a class="ct-social is-fb" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($campaignUrl) }}"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
							</div>
						</div>
					</div>

					<div class="text-center m-t-50">
						<a href="{{ route('donation.thanks', $donation->token) }}" class="ct-btn-outline">My certificate</a>
						<a href="{{ $campaignUrl }}" class="e-primary-btn has-icon">All campaign updates
							<span class="icon-wrap"><span class="icon"><i class="fa-regular fa-arrow-right"></i> <i class="fa-regular fa-arrow-right"></i></span></span></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	@php
		$shareData = [
			'name' => $donor?->name ?? 'Friend of Coasterra',
			'campaign' => $camping->title,
			'kicker' => 'MY DONATION HELPED',
			'headline' => $update->title,
			'photo' => $update->image ? Storage::url($update->image) : ($camping->image ? Storage::url($camping->image) : null),
			'emblem' => asset('assets/img/template/favicon.svg'),
			'url' => preg_replace('#^https?://#', '', $campaignUrl),
			'caption' => $caption,
		];
	@endphp
	<script>
		window.CT_CERT = {{ Js::from($shareData) }};
	</script>
	<script src="{{ asset('assets/js/donation-share.js') }}?v=20261019-3" defer></script>
@endsection

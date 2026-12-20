@extends('layout.layout')

@section('title', 'Thank You - Coasterra')

@php
    $title = 'Donation';
    $subTitle = 'Thank You!';
    $donor = $donation->donor;
    $confirmed = $donation->status === 'SUCCESS';
    $failed = $donation->status === 'FAILED';
    $campaignUrl = $camping ? route('campingDetails', $camping) : url('/');
    $caption = 'I just supported "'.($camping?->title ?? 'Coasterra').'" with @coast.terra 🌱🌊 Let\'s protect Indonesia\'s coasts together: '.$campaignUrl;
@endphp

@section('content')
	<section class="ct-thanks p-t-100 p-b-120 p-t-xs-60 p-b-xs-80">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-xl-10">

					{{-- Status --}}
					<div class="ct-thanks-head" data-aos="fade-up" data-aos-duration="800">
						<div class="ct-status {{ $confirmed ? 'is-confirmed' : ($failed ? 'is-failed' : 'is-pending') }}">
							@if ($confirmed)
								<i class="fa-solid fa-circle-check"></i> Funds confirmed
							@elseif ($failed)
								<i class="fa-solid fa-circle-xmark"></i> Transfer could not be verified
							@else
								<i class="fa-solid fa-hourglass-half"></i> Awaiting confirmation
							@endif
						</div>
						<h2>Thank you, {{ $donor?->name }}!</h2>
						<p>
							@if ($confirmed)
								Your donation to <strong>{{ $camping?->title }}</strong> has been confirmed and now counts toward the campaign target.
							@elseif ($failed)
								We could not match your transfer. Please contact us at <a href="mailto:coasterra.id@gmail.com">coasterra.id@gmail.com</a> with your reference code.
							@else
								We received your donation and transfer proof for <strong>{{ $camping?->title }}</strong>. Our team checks every transfer by hand, and we will email <strong>{{ $donor?->email }}</strong> once it is confirmed.
							@endif
						</p>
						<div class="ct-thanks-meta">
							<span>Amount <strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong></span>
							<span>Reference <strong>{{ $donation->payment?->code ?? '#'.$donation->id }}</strong></span>
							<span>Date <strong>{{ ($donation->date ?? $donation->created_at)->format('d M Y') }}</strong></span>
						</div>
						<ol class="ct-timeline">
							<li class="is-done"><span>1</span> Donation sent</li>
							<li class="{{ $confirmed ? 'is-done' : '' }}"><span>2</span> Funds confirmed</li>
							<li class="{{ $camping?->updates()->exists() ? 'is-done' : '' }}"><span>3</span> Progress from the field</li>
						</ol>
						<p class="ct-keep-link"><i class="fa-regular fa-bookmark"></i> This is your personal page. The link is also in your email, so you can come back any time.</p>
					</div>

					{{-- Certificate + story --}}
					<div class="ct-share-grid">
						<div class="ct-share-card" data-aos="fade-up" data-aos-duration="800">
							<h3>Your certificate</h3>
							<p>A certificate of appreciation for your support. Download it or share it straight to your socials.</p>
							<div class="ct-canvas-wrap is-landscape"><canvas id="certificate-canvas" width="1600" height="1131" aria-label="Certificate of appreciation"></canvas></div>
							<div class="ct-share-actions">
								<button type="button" class="e-primary-btn" data-download="certificate-canvas" data-filename="coasterra-certificate.png"><i class="fa-solid fa-download"></i> Download certificate</button>
								<button type="button" class="ct-btn-outline" data-share="certificate-canvas" data-filename="coasterra-certificate.png"><i class="fa-solid fa-share-nodes"></i> Share</button>
							</div>
						</div>

						<div class="ct-share-card" data-aos="fade-up" data-aos-duration="800" data-aos-delay="150">
							<h3>Instagram story</h3>
							<p>Ready-made for Instagram Story, WhatsApp Status and TikTok. Tag <strong>@coast.terra</strong> so we can repost you!</p>
							<div class="ct-canvas-wrap is-story"><canvas id="story-canvas" width="1080" height="1920" aria-label="Story image"></canvas></div>
							<div class="ct-share-actions">
								<button type="button" class="e-primary-btn" data-download="story-canvas" data-filename="coasterra-story.png"><i class="fa-solid fa-download"></i> Download story</button>
								<button type="button" class="ct-btn-outline" data-share="story-canvas" data-filename="coasterra-story.png"><i class="fa-brands fa-instagram"></i> Share to Instagram</button>
							</div>
						</div>
					</div>

					{{-- Link sharing --}}
					<div class="ct-share-links" data-aos="fade-up" data-aos-duration="800">
						<h3>Invite your friends</h3>
						<textarea id="share-caption" class="form-control" rows="3" readonly>{{ $caption }}</textarea>
						<div class="ct-share-buttons">
							<button type="button" class="ct-social is-copy" data-copy="#share-caption"><i class="fa-regular fa-copy"></i> Copy caption</button>
							<a class="ct-social is-wa" target="_blank" rel="noopener" href="https://wa.me/?text={{ rawurlencode($caption) }}"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
							<a class="ct-social is-fb" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($campaignUrl) }}"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
							<a class="ct-social is-x" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?text={{ rawurlencode($caption) }}"><i class="fa-brands fa-x-twitter"></i> X</a>
							<a class="ct-social is-in" target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode($campaignUrl) }}"><i class="fa-brands fa-linkedin-in"></i> LinkedIn</a>
						</div>
						<p class="ct-share-note">Instagram does not accept links: download the story image, post it, and paste the caption.</p>
					</div>

					@if ($camping)
						<div class="text-center m-t-50">
							<a href="{{ $campaignUrl }}" class="e-primary-btn has-icon">Follow the campaign progress
								<span class="icon-wrap"><span class="icon"><i class="fa-regular fa-arrow-right"></i> <i class="fa-regular fa-arrow-right"></i></span></span></a>
						</div>
					@endif
				</div>
			</div>
		</div>
	</section>

	@php
		$shareData = [
			'name' => $donor?->name ?? 'Friend of Coasterra',
			'campaign' => $camping?->title ?? 'Coasterra',
			'date' => ($donation->date ?? $donation->created_at)->format('d F Y'),
			'reference' => $donation->payment?->code ?? '#'.$donation->id,
			'confirmed' => $confirmed,
			'photo' => $camping?->image ? Storage::url($camping->image) : null,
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

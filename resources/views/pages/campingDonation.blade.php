@extends('layout.layout')

@php
    $title='Campaign';
    $subTitle= $camping->title;
@endphp

@section('content')
	<!-- services-details-section start -->
	<section class="services-details-section-3 p-t-120">
		<div class="container">
			<div class="row">
				<div class="col-xl-12">
					<div class="details-layout-wrap">
						<div class="details-content" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
							@php
								$collected = $camping->collected();
								$progress = $camping->progress();
								$presets = [50000, 100000, 250000, 500000, 1000000];
								$bankName = setting('donation_bank_name');
								$accountNumber = setting('donation_account_number');
								$accountName = setting('donation_account_name');
							@endphp
							<div class="detail-info-wrap m-b-60">
								<div class="thumb-wrap"><img alt="{{ $camping->title }}" src="{{ $camping->image ? Storage::url($camping->image) : asset('assets/img/thumbs/thumb-127.webp') }}"></div>
								<div class="detail-info-contents">
									<div class="count-down-date m-b-20">
										<i class="fa-light fa-calendar-days"></i>
										<p>{{ $camping->statusLabel() }}</p>
									</div>
									<div class="details-title m-b-15">
										<h2>{{ $camping->title }}</h2>
									</div>
									<div class="detail-text m-b-25">
										<p>{{ $camping->subtitle ?: Str::limit(strip_tags($camping->description), 260) }}</p>
									</div>
									@if ($camping->isSuccessful())
										<div class="ct-success-note m-b-20">
											<i class="fa-solid fa-circle-check"></i>
											<div>
												<strong>Campaign successful!</strong>
												<span>The target has been reached. New donations still help the team expand the work.</span>
											</div>
										</div>
									@endif
									<div class="donation-wrap-3 m-b-30">
										<div class="left">
											<div class="d-top">
												<p>Donation Complete</p>
												<p>{{ $progress }}%</p>
											</div>
											<div aria-label="Donation progress" aria-valuemax="100" aria-valuemin="0" aria-valuenow="{{ $progress }}" class="progress" role="progressbar">
												<div class="progress-bar" style="width: {{ $progress }}%"></div>
											</div>
											<div class="ct-fund-line">
												<span>Raised <strong>Rp {{ number_format($collected, 0, ',', '.') }}</strong></span>
												<span>Goal <strong>Rp {{ number_format($camping->target, 0, ',', '.') }}</strong></span>
												<span><strong>{{ $donorCount }}</strong> donors</span>
											</div>
										</div>
									</div>

									<div class="ct-donate-box" id="donate-form">
										<div class="ct-steps">
											<span><b>1</b> Transfer</span>
											<span><b>2</b> Upload proof</span>
											<span><b>3</b> Get certificate</span>
										</div>

										<div class="ct-bank">
											<h4>Transfer to</h4>
											@if ($bankName || $accountNumber)
												<p class="ct-bank-name">{{ $bankName }}</p>
												<p class="ct-bank-number">
													<span id="account-number">{{ $accountNumber }}</span>
													@if ($accountNumber)
														<button type="button" class="ct-copy" data-copy="#account-number">Copy</button>
													@endif
												</p>
												@if ($accountName)
													<p class="ct-bank-holder">a.n. {{ $accountName }}</p>
												@endif
											@else
												<p>Contact us at <a href="mailto:coasterra.id@gmail.com">coasterra.id@gmail.com</a> for the transfer account.</p>
											@endif
											@if ($instructions = setting('donation_instructions'))
												<p class="ct-bank-help">{{ $instructions }}</p>
											@endif
										</div>

										@if ($errors->donation->any())
											<div class="ct-form-errors">
												@foreach ($errors->donation->all() as $error)
													<p>{{ $error }}</p>
												@endforeach
											</div>
										@endif

										<form action="{{ route('donation.store', $camping) }}" method="POST" enctype="multipart/form-data" class="ct-donate-form">
											@csrf
											<h5>Donation amount</h5>
											<div class="ct-amounts">
												@foreach ($presets as $preset)
													<button type="button" class="ct-amount {{ (int) old('amount') === $preset ? 'is-active' : '' }}" data-amount="{{ $preset }}">Rp {{ number_format($preset, 0, ',', '.') }}</button>
												@endforeach
											</div>
											<div class="ct-input-money m-b-20">
												<span>Rp</span>
												<input class="form-control" type="number" name="amount" id="donation-amount" min="10000" step="1000" required
													placeholder="Other amount (min. 10.000)" value="{{ old('amount') }}">
											</div>

											<h5>Your details</h5>
											<div class="info-input m-b-20">
												<input class="form-control" name="name" placeholder="Full name" type="text" required value="{{ old('name') }}">
												<input class="form-control" name="email" placeholder="Email (for your certificate & updates)" type="email" required value="{{ old('email') }}">
											</div>
											<div class="info-input m-b-20">
												<input class="form-control" name="phone" placeholder="WhatsApp number (optional)" type="text" value="{{ old('phone') }}">
												<select class="form-control" name="method">
													@foreach (['Bank transfer', 'QRIS', 'E-wallet'] as $method)
														<option value="{{ $method }}" @selected(old('method') === $method)>{{ $method }}</option>
													@endforeach
												</select>
											</div>
											<div class="m-b-20">
												<textarea class="form-control" name="message" placeholder="A message of support (optional)" rows="3">{{ old('message') }}</textarea>
											</div>

											<h5>Transfer proof</h5>
											<label class="ct-upload m-b-20">
												<input type="file" name="proof" accept="image/*,application/pdf" required>
												<span class="ct-upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
												<span class="ct-upload-text">Choose a screenshot or photo of your transfer (JPG, PNG or PDF, max 5 MB)</span>
											</label>

											<div class="form-bottom">
												<button class="e-primary-btn has-icon" type="submit">Send Donation <span class="icon-wrap"><span class="icon"><i class="fa-regular fa-arrow-right"></i> <i class="fa-regular fa-arrow-right"></i></span></span></button>
												<p>Total: <strong id="donation-total">Rp {{ number_format((int) old('amount'), 0, ',', '.') }}</strong></p>
											</div>
											<div class="impact-text">
												<p><span>What happens next:</span> we check your transfer by hand, email you when it is confirmed, and send progress updates from the field.</p>
											</div>
										</form>
									</div>
								</div>
							</div>
							<!--<div class="details-subtitle m-b-20">-->
							<!--	<h4>We can change the world together</h4>-->
							<!--</div>-->
							<!--<div class="detail-text m-b-30">-->
							<!--	<p>-->
							<!--		Together, we can create cleaner forests and healthier environments for wildlife and future generations. Your support helps us organize impactful events and educational programs.-->
							<!--	</p>-->
							<!--</div>-->
							<!--<div class="list-wrapper m-b-60">-->
							<!--	<ul class="list-wrap">-->
							<!--		<li>-->
							<!--			<div class="icon">-->
							<!--				<i class="fa-solid fa-check"></i>-->
							<!--			</div>-->
							<!--			<p>Ecology is the study of the relationship between living organisms and their environment.</p>-->
							<!--		</li>-->
							<!--		<li>-->
							<!--			<div class="icon">-->
							<!--				<i class="fa-solid fa-check"></i>-->
							<!--			</div>-->
							<!--			<p>In the long run, solar power is a sustainable solution for energy needs.</p>-->
							<!--		</li>-->
							<!--		<li>-->
							<!--			<div class="icon">-->
							<!--				<i class="fa-solid fa-check"></i>-->
							<!--			</div>-->
							<!--			<p>Focus on conservation priorities and community engagement.</p>-->
							<!--		</li>-->
							<!--	</ul>-->
							<!--</div>-->
							<div class="divider-2"></div>
						</div>
						<div class="detail-sidebar" data-aos="fade-up" data-aos-delay="800" data-aos-duration="1000">
							<!--<div class="s-widget-wrap m-b-30">-->
							<!--	<div class="w-title">-->
							<!--		<h3><img alt="icon" src="{{ asset('assets/img/icons/icon-19.svg') }}"> Diamond Sponsor</h3>-->
							<!--		<div class="bar-wrap">-->
							<!--			<div class="bar-1"></div>-->
							<!--			<div class="bar-2"></div>-->
							<!--		</div>-->
							<!--	</div>-->
							<!--	<div class="sponsor-info-wrap">-->
							<!--		<div class="thumb"><img alt="thumb" src="{{ asset('assets/img/thumbs/thumb-128.webp') }}"></div>-->
							<!--		<div>-->
							<!--			<div class="name">-->
							<!--				<h3>Michael Floyd</h3>-->
							<!--			</div>-->
							<!--			<div class="designation">-->
							<!--				<p>CO - FavDevs</p>-->
							<!--			</div><a class="view-profile-btn" href="{{ route('contact') }}"><span><i class="fa-brands fa-facebook-f"></i></span> View Profile</a>-->
							<!--		</div>-->
							<!--	</div>-->
							<!--</div>-->
							<div class="s-widget-wrap m-b-30">
								<div class="w-title">
									<h3>Recent Event</h3>
									<div class="bar-wrap">
										<div class="bar-1"></div>
										<div class="bar-2"></div>
									</div>
								</div>
								<div class="recent-course-slider-active" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
									<div class="swiper">
										<div class="swiper-wrapper">
										    @forelse ($events as $event)
    											<div class="swiper-slide">
    												<div class="camping-card-2 widget-style">
    													<div class="thumb">
    														<a href="{{ $event->camping ? route('campingDetails', $event->camping) : route('camping') }}"><img alt="thumb-2" src="{{ $event->image ? Storage::url($event->image) : asset('assets/img/thumbs/thumb-4.webp') }}"></a>
    														<!--<div class="date">-->
    														<!--	<i class="fa-regular fa-clock"></i> <span>{{ $event->schedule?->format('d/m/Y') }}</span>-->
    														<!--</div>-->
    													</div>
    													<div class="content">
    														<div class="donation-wrap">
    															<div class="content-top">
    																<div class="title">
    																	<h3><a href="{{ route('campingDetails', $event) }}">{{ $event->title }}</a></h3>
    																</div>
    															</div>
    															<div class="organizer-info-wrap" style="display: flex; flex-direction: column; gap: 8px; align-items:start;">
                    											@if ($event->location)
                    											<div class="location">
                        											<i class="fa-light fa-location-dot"></i>
                        											<p>{{ $event->location }}</p>
                        										</div>
                        										@endif
                        										@if ($event->schedule)
                        										<div class="date m-b-10">
                        											<i class="fa-light fa-clock"></i>
                        											<p>{{ $event->schedule?->format('d/m/Y') }}, {{ $event->schedule->format('H:i') }} WIB</p>
                        										</div>
                        										@endif
                        										</div>
    															<!--<div class="d-top">-->
    															<!--	<p>Donation Complete</p>-->
    															<!--	<p>72%</p>-->
    															<!--</div>-->
    															<!--<div aria-label="Basic example" aria-valuemax="100" aria-valuemin="0" aria-valuenow="72" class="progress" role="progressbar">-->
    															<!--	<div class="progress-bar" style="width: 72%"></div>-->
    															<!--</div>-->
    															<!--<div class="fund">-->
    															<!--	<p>Raised: <span>$9,650</span></p>-->
    															<!--	<p>Goal: <span>$16,560</span></p>-->
    															<!--</div>-->
    															<div class="d-bottom">
    																<a class="e-primary-btn has-small has-icon d-btn" href="{{ $event->camping ? route('campingDetails', $event->camping) : route('camping') }}">Join Event <span class="icon-wrap"><span class="icon"><i class="fa-regular fa-arrow-right"></i> <i class="fa-regular fa-arrow-right"></i></span></span></a>
    															</div>
    														</div>
    													</div>
    												</div>
    											</div>
    											<!--<div class="swiper-slide">-->
    											<!--	<div class="camping-card-2 widget-style">-->
    											<!--		<div class="thumb">-->
    											<!--			<a href="{{ route(('campingDetails')) }}"><img alt="thumb-2" src="{{ asset('assets/img/thumbs/thumb-3.webp') }}"></a>-->
    											<!--			<div class="date">-->
    											<!--				<i class="fa-regular fa-clock"></i> <span>42 Days Left</span>-->
    											<!--			</div>-->
    											<!--		</div>-->
    											<!--		<div class="content">-->
    											<!--			<div class="donation-wrap">-->
    											<!--				<div class="content-top">-->
    											<!--					<div class="title">-->
    											<!--						<h3><a href="{{ route(('campingDetails')) }}">Sustainable Energy for All: Why Your Donation Matters</a></h3>-->
    											<!--					</div>-->
    											<!--				</div>-->
    											<!--				<div class="d-top">-->
    											<!--					<p>Donation Complete</p>-->
    											<!--					<p>72%</p>-->
    											<!--				</div>-->
    											<!--				<div aria-label="Basic example" aria-valuemax="100" aria-valuemin="0" aria-valuenow="72" class="progress" role="progressbar">-->
    											<!--					<div class="progress-bar" style="width: 72%"></div>-->
    											<!--				</div>-->
    											<!--				<div class="fund">-->
    											<!--					<p>Raised: <span>$9,650</span></p>-->
    											<!--					<p>Goal: <span>$16,560</span></p>-->
    											<!--				</div>-->
    											<!--				<div class="d-bottom">-->
    											<!--					<a class="e-primary-btn has-small has-icon d-btn" href="{{ route('donations') }}">Donate Now <span class="icon-wrap"><span class="icon"><i class="fa-regular fa-arrow-right"></i> <i class="fa-regular fa-arrow-right"></i></span></span></a>-->
    											<!--				</div>-->
    											<!--			</div>-->
    											<!--		</div>-->
    											<!--	</div>-->
    											<!--</div>-->
    											<!--<div class="swiper-slide">-->
    											<!--	<div class="camping-card-2 widget-style">-->
    											<!--		<div class="thumb">-->
    											<!--			<a href="{{ route(('campingDetails')) }}"><img alt="thumb-2" src="{{ asset('assets/img/thumbs/thumb-2.webp') }}"></a>-->
    											<!--			<div class="date">-->
    											<!--				<i class="fa-regular fa-clock"></i> <span>42 Days Left</span>-->
    											<!--			</div>-->
    											<!--		</div>-->
    											<!--		<div class="content">-->
    											<!--			<div class="donation-wrap">-->
    											<!--				<div class="content-top">-->
    											<!--					<div class="title">-->
    											<!--						<h3><a href="{{ route(('campingDetails')) }}">Protecting Endangered Species and Their Habitats</a></h3>-->
    											<!--					</div>-->
    											<!--				</div>-->
    											<!--				<div class="d-top">-->
    											<!--					<p>Donation Complete</p>-->
    											<!--					<p>72%</p>-->
    											<!--				</div>-->
    											<!--				<div aria-label="Basic example" aria-valuemax="100" aria-valuemin="0" aria-valuenow="72" class="progress" role="progressbar">-->
    											<!--					<div class="progress-bar" style="width: 72%"></div>-->
    											<!--				</div>-->
    											<!--				<div class="fund">-->
    											<!--					<p>Raised: <span>$9,650</span></p>-->
    											<!--					<p>Goal: <span>$16,560</span></p>-->
    											<!--				</div>-->
    											<!--				<div class="d-bottom">-->
    											<!--					<a class="e-primary-btn has-small has-icon d-btn" href="{{ route('donations') }}">Donate Now <span class="icon-wrap"><span class="icon"><i class="fa-regular fa-arrow-right"></i> <i class="fa-regular fa-arrow-right"></i></span></span></a>-->
    											<!--				</div>-->
    											<!--			</div>-->
    											<!--		</div>-->
    											<!--	</div>-->
    											<!--</div>-->
											@empty
                							<div class="swiper-slide">
                								<div class="project-card">
                									<div class="thumb">
                										<div class="content">
                											<h5>No events published yet</h5>
                											<p>Events added from the admin panel will appear here.</p>
                										</div>
                									</div>
                								</div>
                							</div>
                						@endforelse
										</div>
									</div>
									<div class="recent-course-pagination-wrap">
										<div class="recent-course-pagination"></div>
									</div>
								</div>
							</div>
							<!--<div class="s-widget-wrap m-b-30">-->
							<!--	<div class="detail-contact text-center">-->
							<!--		<div class="thumb"><img alt="shape" src="{{ asset('assets/img/shapes/shape-47.webp') }}"></div>-->
							<!--		<div class="icon-info-wrap">-->
							<!--			<div class="icon-wrap">-->
							<!--				<div class="icon"><img alt="icon" src="{{ asset('assets/img/icons/icon-18.svg') }}"></div>-->
							<!--				<div class="bar-wrap">-->
							<!--					<div class="bar-1"></div>-->
							<!--					<div class="bar-2"></div>-->
							<!--				</div>-->
							<!--			</div>-->
							<!--			<div class="info">-->
							<!--				<h3><a href="tel:+70264566579">+70 264 566 579</a></h3>-->
							<!--				<p>Need Help?</p>-->
							<!--			</div>-->
							<!--		</div>-->
							<!--	</div>-->
							<!--</div>-->
							<!--<div class="s-widget-wrap m-b-30">-->
							<!--	<div class="w-title">-->
							<!--		<h3>Our Gallery</h3>-->
							<!--		<div class="bar-wrap">-->
							<!--			<div class="bar-1"></div>-->
							<!--			<div class="bar-2"></div>-->
							<!--		</div>-->
							<!--	</div>-->
							<!--	<div class="sidebar-gallery">-->
							<!--		<div class="thumb"><img alt="thumb" src="{{ asset('assets/img/thumbs/thumb-134.webp') }}"></div>-->
							<!--		<div class="thumb"><img alt="thumb" src="{{ asset('assets/img/thumbs/thumb-131.webp') }}"></div>-->
							<!--		<div class="thumb"><img alt="thumb" src="{{ asset('assets/img/thumbs/thumb-132.webp') }}"></div>-->
							<!--		<div class="thumb"><img alt="thumb" src="{{ asset('assets/img/thumbs/thumb-133.webp') }}"></div>-->
							<!--		<div class="thumb"><img alt="thumb" src="{{ asset('assets/img/thumbs/thumb-130.webp') }}"></div>-->
							<!--		<div class="thumb"><img alt="thumb" src="{{ asset('assets/img/thumbs/thumb-129.webp') }}"></div>-->
							<!--	</div>-->
							<!--</div>-->
							<div class="s-widget-wrap">
								<div class="w-title">
									<h3>Share With Everyone</h3>
									<div class="bar-wrap">
										<div class="bar-1"></div>
										<div class="bar-2"></div>
									</div>
								</div>
								<div class="socials">
									<div class="social-links">
										<!--<a href="https://facebook.com"><i class="fab fa-facebook-f"></i></a> -->
										<!--<a href="https://twitter.com"><i class="fab fa-x-twitter"></i></a> -->
										<a href="https://www.instagram.com/coast.terra"><i class="fab fa-instagram"></i></a> 
										<a href="https://www.linkedin.com/company/firststep-journey"><i class="fab fa-linkedin-in"></i></a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- services-details-section end -->

	<!-- our-camping start -->
	<section class="services-details-section-4 p-b-130 p-t-60 p-b-xs-80">
		<div class="container">
			<div class="row m-b-50 m-b-xs-40">
				<div class="col-xl-12">
					<div class="common-subtitle" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
						<img alt="icon-2" src="{{ asset('assets/img/icons/icon-2.svg') }}"> <span>Our Campaign</span>
					</div>
					<div class="common-title m-b-0 text-start" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
						<h2>Your Gift For a Greener Tomorrow</h2>
					</div>
				</div>
			</div>
			<div class="row row-gap-4" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
				@forelse ($otherCampings as $otherCamping)
					<div class="col-xl-4 col-md-6">
						@include('elements.campaign-card', ['camping' => $otherCamping])
					</div>
				@empty
					<div class="col-12">
						<p>More campaigns are coming soon.</p>
					</div>
				@endforelse
			</div>
		</div>
	</section>
	<!-- our-camping end -->
@endsection

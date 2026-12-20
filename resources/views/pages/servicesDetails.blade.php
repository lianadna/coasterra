@extends('layout.layout')

@php
    $title='Service';
    $subTitle=$service->title;
@endphp

@section('content')

	<!-- services-details-section start -->
	<section class="services-details-section p-t-120 p-b-250 p-t-lg-80 p-t-md-80 p-t-xs-60">
		<div class="container">
			<div class="row">
				<div class="col-xl-12">
					<div class="details-layout-wrap">
						<div class="details-content" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
						<div class="thumb-wrap m-b-50">
							<img src="{{ $service?->image ? Storage::url($service->image) : asset('assets/img/thumbs/thumb-108.webp') }}"
								alt="{{ $service?->title ?? 'service' }}"/>
						</div>
						<div class="details-title m-b-15">
							<h2>{{ $service?->title ?? 'No service published yet' }}</h2>
						</div>
						<div class="detail-text m-b-30">
							@if ($service?->subtitle)
								<p><b>&ldquo;{{ $service->subtitle }}&rdquo;</b></p>
							@endif
							<p>{{ $service?->description ?? 'Add a service from the admin panel and its details will appear here.' }}</p>
						</div>
							<!--<div class="details-title m-b-15">-->
							<!--	<h2>Activities & Features</h2>-->
							<!--</div>-->
							<!--<div class="detail-text m-b-25">-->
							<!--	<p>-->
							<!--		Our core activities include community collection events, material sorting, and collaboration with licensed recycling partners to ensure responsible processing.-->
							<!--	</p>-->
							<!--</div>-->
							<!--<div class="list-wrapper m-b-40">-->
							<!--	<ul class="list-wrap">-->
							<!--		<li>-->
							<!--			<div class="icon">-->
							<!--				<i class="fa-solid fa-check"></i>-->
							<!--			</div>-->
							<!--			<p>Promote ecological restoration and resource optimization.</p>-->
							<!--		</li>-->
							<!--		<li>-->
							<!--			<div class="icon">-->
							<!--				<i class="fa-solid fa-check"></i>-->
							<!--			</div>-->
							<!--			<p>Engage communities through education and reliable recycling programs.</p>-->
							<!--		</li>-->
							<!--		<li>-->
							<!--			<div class="icon">-->
							<!--				<i class="fa-solid fa-check"></i>-->
							<!--			</div>-->
							<!--			<p>Scale impact by partnering with local organizations and stakeholders.</p>-->
							<!--		</li>-->
							<!--	</ul>-->
							<!--	<ul class="list-wrap">-->
							<!--			<li>-->
							<!--				<div class="icon">-->
							<!--					<i class="fa-solid fa-check"></i>-->
							<!--				</div>-->
							<!--				<p>Promote long-term sustainability and resource efficiency.</p>-->
							<!--			</li>-->
							<!--			<li>-->
							<!--				<div class="icon">-->
							<!--					<i class="fa-solid fa-check"></i>-->
							<!--				</div>-->
							<!--				<p>Collaborate with local leaders to scale effective programs.</p>-->
							<!--			</li>-->
							<!--			<li>-->
							<!--				<div class="icon">-->
							<!--					<i class="fa-solid fa-check"></i>-->
							<!--				</div>-->
							<!--				<p>Base actions on ecological science and community needs.</p>-->
							<!--			</li>-->
							<!--	</ul>-->
							<!--</div>-->
							<!--<div class="gallery-slider-active m-b-50">-->
							<!--	<div class="swiper">-->
							<!--		<div class="swiper-wrapper">-->
							<!--			<div class="swiper-slide">-->
							<!--				<div class="banner-slide-wrap">-->
							<!--					<div class="thumb">-->
							<!--						<img src="{{ asset('assets/img/thumbs/thumb-109.webp') }}" alt="thumb">-->
							<!--						<a href="https://www.youtube.com/watch?v=fLeJJPxua3E&amp;ab_channel=Motiversity"-->
							<!--						   data-fancybox="" class="play-btn">-->
							<!--							Play-->
							<!--						</a>-->
							<!--					</div>-->
							<!--				</div>-->
							<!--			</div>-->
							<!--			<div class="swiper-slide">-->
							<!--				<div class="banner-slide-wrap">-->
							<!--					<div class="thumb">-->
							<!--						<img src="{{ asset('assets/img/thumbs/thumb-109.webp') }}" alt="thumb">-->
							<!--						<a href="https://www.youtube.com/watch?v=fLeJJPxua3E&amp;ab_channel=Motiversity"-->
							<!--						   data-fancybox="" class="play-btn">-->
							<!--							Play-->
							<!--						</a>-->
							<!--					</div>-->
							<!--				</div>-->
							<!--			</div>-->
							<!--			<div class="swiper-slide">-->
							<!--				<div class="banner-slide-wrap">-->
							<!--					<div class="thumb">-->
							<!--						<img src="{{ asset('assets/img/thumbs/thumb-109.webp') }}" alt="thumb">-->
							<!--						<a href="https://www.youtube.com/watch?v=fLeJJPxua3E&amp;ab_channel=Motiversity"-->
							<!--						   data-fancybox="" class="play-btn">-->
							<!--							Play-->
							<!--						</a>-->
							<!--					</div>-->
							<!--				</div>-->
							<!--			</div>-->
							<!--		</div>-->
							<!--	</div>-->
							<!--	<div class="gallery-pagination-wrap">-->
							<!--		<div class="gallery-pagination"></div>-->
							<!--	</div>-->
							<!--</div>-->
							<!--<div class="testimonial-wrap m-b-60">-->
							<!--	<div class="icon">-->
							<!--		<img src="{{ asset('assets/img/icons/icon-17.svg') }}" alt="icon">-->
							<!--	</div>-->
							<!--	<p class="review">-->
							<!--		Readable and Packages editors now use Lorem Ipsum as their default model textlayout.-->
							<!--		The-->
							<!--		point of using the some is that it has a more-or-less normal distribution of letters-->
							<!--		as-->
							<!--		opposed to using.-->
							<!--	</p>-->
							<!--	<div class="author">-->
							<!--		<h3>Bm Ashik (Designer)</h3>-->
							<!--		<p>UX/UI Designer</p>-->
							<!--	</div>-->
							<!--</div>-->
							<!--<div class="details-title m-b-15">-->
							<!--	<h2>How To Improvement</h2>-->
							<!--</div>-->
							<!--<div class="detail-text m-b-20">-->
							<!--	<p>-->
							<!--		Readable and Packages editors now use Lorem Ipsum as their default model textlayout.-->
							<!--		The-->
							<!--		point of using the some is that it has a more-or-less normal distribution of letters-->
							<!--		as-->
							<!--		opposed to using.-->
							<!--	</p>-->
							<!--</div>-->
							<!--<div class="list-wrapper m-b-50">-->
							<!--	<ul class="list-wrap">-->
							<!--			<li>-->
							<!--				<div class="icon">-->
							<!--					<i class="fa-solid fa-check"></i>-->
							<!--				</div>-->
							<!--				<p>We help scale local projects into lasting community programs.</p>-->
							<!--			</li>-->
							<!--			<li>-->
							<!--				<div class="icon">-->
							<!--					<i class="fa-solid fa-check"></i>-->
							<!--				</div>-->
							<!--				<p>We apply proven techniques and local knowledge to achieve measurable results.</p>-->
							<!--			</li>-->
							<!--	</ul>-->
							<!--</div>-->
							<div class="d-cta-wrap" style ="overflow:hidden">
								<div class="content-wrap">
									<div class="common-title text-start">
										<h2>We Are Always Ready to Help You <span>😍</span>
										</h2>
									</div>
									<div class="blog-btn">
										<a href="{{ route('contact') }}" class="e-primary-btn has-icon">
											Any Questions?
											<span class="icon-wrap">
                                                <span class="icon"><i class="fa-regular fa-arrow-right"></i><i class="fa-regular fa-arrow-right"></i></span>
                                            </span>
										</a>
									</div>
								</div>
								<!--<div class="thumb-wrap">-->
								<!--	<img src="{{ asset('assets/img/shapes/shape-45.webp') }}" alt="shape">-->
								<!--</div>-->
								<div class="d-shape-1">
									<img src="{{ asset('assets/img/shapes/shape-46.webp') }}" alt="shape">
								</div>
							</div>
						</div>
						<div class="detail-sidebar" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="800">
							<div class="detail-sidebar-inner">
								<div class="s-widget-wrap m-b-30">
									<div class="w-title">
										<h3>Services List</h3>
										<div class="bar-wrap">
											<div class="bar-1"></div>
											<div class="bar-2"></div>
										</div>
									</div>
								<div class="detail-list">
									<ul>
										@forelse ($services as $item)
											<li>
												<a href="{{ route('servicesDetails', $item) }}"
													class="{{ $service && $service->id === $item->id ? 'active' : '' }}">
													{{ $item->title }}
													<span class="icon"><i class="fa-regular fa-arrow-up-right"></i></span>
												</a>
											</li>
										@empty
											<li><a href="{{ route('services') }}">No services yet</a></li>
										@endforelse
									</ul>
								</div>
								</div>
								<!--<div class="s-widget-wrap">-->
								<!--	<div class="detail-contact text-center">-->
								<!--		<div class="thumb">-->
								<!--			<img src="{{ asset('assets/img/shapes/shape-47.webp') }}" alt="shape">-->
								<!--		</div>-->
								<!--		<div class="icon-info-wrap">-->
								<!--			<div class="icon-wrap">-->
								<!--				<div class="icon">-->
								<!--					<img src="{{ asset('assets/img/icons/icon-18.svg') }}" alt="icon">-->
								<!--				</div>-->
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
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="d-shape-1">
			<img src="{{ asset('assets/img/shapes/shape-31.webp') }}" alt="shape-31"/>
		</div>
	</section>
	<!-- services-details-section end -->

@endsection
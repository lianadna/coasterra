@extends('layout.layout')

@php
    $title='Projects';
    $subTitle='Waste Management';
@endphp

@section('content')

	<!-- services-details-section start -->
	<section class="services-details-section p-t-120 p-b-250 p-t-lg-80 p-t-md-80 p-t-xs-60">
		<div class="container">
			<div class="row">
				<div class="col-xl-12">
					<div class="details-layout-wrap">
						<div class="details-content" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
						<div class="thumb-wrap m-b-50">
							<img alt="{{ $project?->title ?? 'project' }}"
								src="{{ $project?->image ? Storage::url($project->image) : asset('assets/img/thumbs/thumb-111.webp') }}">
						</div>
						<div class="details-title m-b-15">
							<h2>{{ $project?->title ?? 'No project published yet' }}</h2>
						</div>
						<div class="detail-text m-b-30">
							@if ($project?->description)
								<p>{{ $project->description }}</p>
							@else
								<p>Add a project from the admin panel and its details will appear here.</p>
							@endif
						</div>
						</div>
						<div class="detail-sidebar" data-aos="fade-up" data-aos-delay="800" data-aos-duration="1000">
							<div class="detail-sidebar-inner">
								<div class="s-widget-wrap m-b-30">
									<div class="w-title">
										<h3>Project Information</h3>
										<div class="bar-wrap">
											<div class="bar-1"></div>
											<div class="bar-2"></div>
										</div>
									</div>
									<div class="project-info-wrap">
										<div class="project-text">
											<p>Improve your scientific skills including research.</p>
										</div>
									@php
										$client = $project?->client;
										$infos = array_values(array_filter([
											$client?->name ? ['fa-regular fa-user', 'Client Name', $client->name] : null,
											$project?->category ? ['fa-regular fa-filter', 'Category', $project->category->title] : null,
											$client?->start_date ? ['fa-regular fa-clock-rotate-left', 'Start time', $client->start_date->format('d M, Y')] : null,
											$client?->end_date ? ['fa-regular fa-alarm-clock', 'End time', $client->end_date->format('d M, Y')] : null,
											$client?->budget ? ['fa-regular fa-dollar-sign', 'Budget', 'Rp '.number_format($client->budget, 0, ',', '.')] : null,
											$client?->location ? ['fa-regular fa-location-dot', 'Location', $client->location] : null,
											$project ? ['fa-regular fa-circle-check', 'Status', ucfirst($project->status)] : null,
										]));
									@endphp
									@forelse ($infos as $index => [$icon, $key, $value])
										<div class="project-info {{ $loop->last ? 'project-info-last' : '' }}">
											<div class="icon">
												<i class="{{ $icon }}"></i>
											</div>
											<div class="key-value">
												<div class="key">
													<p>{{ $key }}</p>
												</div>
												<div class="value">
													<h6>{{ $value }}</h6>
												</div>
											</div>
										</div>
									@empty
										<div class="project-info project-info-last">
											<div class="key-value">
												<div class="key"><p>No project details available yet.</p></div>
											</div>
										</div>
									@endforelse
									</div>
								</div>
								<div class="s-widget-wrap">
									<div class="w-title">
										<h3>Share This Project</h3>
										<div class="bar-wrap">
											<div class="bar-1"></div>
											<div class="bar-2"></div>
										</div>
									</div>
									<div class="socials">
										<div class="social-links">
											<a href="https://www.instagram.com/coast.terra"><i class="fab fa-instagram"></i></a> <a href="https://www.linkedin.com/company/firststep-journey"><i class="fab fa-linkedin-in"></i></a>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="d-shape-1"><img alt="shape-31" src="{{ asset('assets/img/shapes/shape-31.webp') }}"></div>
	</section>
	<!-- services-details-section end -->

@endsection
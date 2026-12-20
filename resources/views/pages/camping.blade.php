@extends('layout.layout')

@section('title', 'Campaigns - Coasterra')
@section('meta_description', 'Discover Coasterra’s campaigns and initiatives supporting sustainable and resilient coastal areas in Indonesia.')

@php
    $title='Campaign';
    $subTitle='Campaign';
@endphp

@section('content')
	<!-- services-section start -->
	<section class="services-section p-t-100 p-b-120">
		<div class="container">
			<div class="row justify-content-center text-center m-b-50 m-b-xs-40">
				<div class="col-xl-8">
					<div class="common-subtitle" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
						<img alt="icon-1" src="{{ asset('assets/img/icons/icon-2.svg') }}"> <span>Our Campaign</span>
					</div>
					<div class="common-title m-b-0" data-aos="fade-up" data-aos-delay="800" data-aos-duration="1000">
						<h2>Your Gift For a Greener Tomorrow</h2>
					</div>
				</div>
			</div>
		</div>
		<div class="container">
			<div class="row" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
				@forelse ($campings as $camping)
					@php
						$collected = $camping->collected();
						$progress = $camping->progress();
						$daysLeft = $camping->end_date && $camping->end_date->isFuture()
							? (int) now()->startOfDay()->diffInDays($camping->end_date->startOfDay())
							: null;
					@endphp
					<div class="col-xl-4 m-b-30">
						<div class="camping-card">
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
										<p>{{ Str::limit(strip_tags($camping->description), 110) }}</p>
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
					</div>
				@empty
					<div class="col-12 text-center">
						<p>No campaigns running yet.</p>
					</div>
				@endforelse
			</div>
			<div class="row justify-content-center text-center m-t-30">
				<div class="col-xl-6">
					@include('elements.pagination', ['paginator' => $campings])
				</div>
			</div>
		</div>
	</section>
	<!-- services-section end -->
@endsection

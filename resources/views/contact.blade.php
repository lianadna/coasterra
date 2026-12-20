@extends('layout.layout')

@section('title', 'Contact Us - Coasterra')
@section('meta_description', 'Contact Coasterra for partnerships, donations, or inquiries about our programs.')

@php
    $title='Contact Us';
    $subTitle='Contact Us';
@endphp

@section('content')

	<!-- services-section start -->
	<section class="services-section p-t-120">
		<div class="container">
			<div class="row" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="600">
				<div class="col-xl-4">
					<div class="service-card">
						<div class="service-top">
							<h4>Email
								Address</h4>
							<i class="fa-light fa-envelope"></i>
						</div>
						<div class="service-content">
							<p>coasterra.id@gmail.com</p>
						</div>
						<div class="i-shape">
							<i class="fa-light fa-envelope"></i>
						</div>
					</div>
				</div>
				<div class="col-xl-4">
					<div class="service-card">
						<div class="service-top">
							<h4>Instagram
								</h4>
							<i class="fa-light fa-circle-user"></i>
						</div>
						<div class="service-content">
							<p>@coast.terra</p>
						</div>
						<div class="i-shape">
							<i class="fa-light fa-circle-user"></i>
						</div>
					</div>
				</div>
				<div class="col-xl-4">
					<div class="service-card">
						<div class="service-top">
							<h4>Our Location</h4>
							<i class="fa-light fa-location-dot"></i>
						</div>
						<div class="service-content">
							<p>Indonesia</p>
						</div>
						<div class="i-shape">
							<i class="fa-light fa-location-dot"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- services-section end -->

	<!-- contact-section start -->
	<div class="contact-section p-t-120 p-b-120">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-xl-9">
					<div class="contact-form-wrap" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
						<h3>Get in touch with our team</h3>
						<p>Fill out the form and Feel free to say !!</p>
						@if (session('contact_success'))
							<div class="ct-form-success">{{ session('contact_success') }}</div>
						@endif
						@if ($errors->contact->any())
							<div class="ct-form-errors">
								@foreach ($errors->contact->all() as $error)
									<p>{{ $error }}</p>
								@endforeach
							</div>
						@endif
						<form id="ct-contact-form" action="{{ route('contact.store') }}" method="post" enctype="multipart/form-data">
							@csrf
							<div class="row form-row">
								<div class="col-xl-6">
									<div class="input-wrap">
										<input type="text" placeholder="Full Name" name="name" value="{{ old('name') }}" required>
									</div>
								</div>
								<div class="col-xl-6">
									<div class="input-wrap">
										<input type="tel" placeholder="Phone / WhatsApp" name="number" value="{{ old('number') }}">
									</div>
								</div>
							</div>
							<div class="row form-row">
								<div class="col-xl-6">
									<div class="input-wrap">
										<input type="email" placeholder="Email Address" name="email" value="{{ old('email') }}" required>
									</div>
								</div>
								<div class="col-xl-6">
									<div class="input-wrap">
										<input type="text" placeholder="Organization / Company (optional)" name="organization" value="{{ old('organization') }}">
									</div>
								</div>
							</div>
							<div class="row form-row">
								<div class="col-xl-12">
									<div class="select-wrap">
										<select name="subject">
											<option value="">What is it about?</option>
										@foreach (\App\Http\Controllers\ContactController::SUBJECTS as $subject)
											<option value="{{ $subject }}" @selected(old('subject', request('subject')) === $subject)>{{ $subject }}</option>
										@endforeach
										</select>
										<div class="select-icon">
											<i class="fa-regular fa-angle-down"></i>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-xl-12">
									<div class="input-wrap">
										<textarea placeholder="Tell us about your question or partnership idea..." name="message" required>{{ old('message') }}</textarea>
									</div>
									<label class="ct-upload m-b-30">
										<input type="file" name="attachments[]" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png">
										<span class="ct-upload-icon"><i class="fa-solid fa-paperclip"></i></span>
										<span class="ct-upload-text">Attach a proposal or partnership document (optional) — drag files here or click. PDF, Word, PPT, Excel or image, max 10 MB each.</span>
									</label>
									<div class="input-button">
										<button type="submit" class="e-primary-btn has-icon">
											Submit Now
											<span class="icon-wrap">
			                                    <span class="icon"><i class="fa-regular fa-arrow-right"></i><i class="fa-regular fa-arrow-right"></i></span>
			                                </span>
										</button>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<div class="c-shape-1">
			<img src="{{ asset('assets/img/shapes/shape-34.webp') }}" alt="shape">
		</div>
		<div class="c-shape-2">
			<img src="{{ asset('assets/img/shapes/shape-35.webp') }}" alt="shape">
		</div>
	</div>
	<!-- contact-section end -->

	<!-- map-section start -->
	<div class="map-section">
		<div class="contact-map" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
			<iframe src="https://www.google.com/maps?q=indonesia&amp;z=5&amp;t=m&amp;hl=en&amp;output=embed" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
	<!-- map-section end -->

@endsection
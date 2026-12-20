@extends('layout.layout')

@section('title', 'Our Publications - Coasterra')
@section('meta_description', 'Journals, research reports and policy briefs by Coasterra on coastal resilience and nature-based climate solutions in Indonesia.')

@php
    $title = 'Publications';
    $subTitle = 'Our Publications';
@endphp

@section('content')
	<section class="ct-publications p-t-100 p-b-120 p-t-xs-60 p-b-xs-80">
		<div class="container">
			<div class="row m-b-40">
				<div class="col-xl-8">
					<div class="common-subtitle" data-aos="fade-up" data-aos-duration="1000">
						<img alt="icon" src="{{ asset('assets/img/icons/icon-2.svg') }}"> <span>Research &amp; Knowledge</span>
					</div>
					<div class="common-title text-start m-b-0" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
						<h2>Science Behind Our Coastal Work</h2>
					</div>
				</div>
			</div>

			<div class="ct-pub-filters m-b-40">
				<a href="{{ route('publications') }}" class="{{ ! $activeType ? 'is-active' : '' }}">All</a>
				@foreach (\App\Models\Publication::TYPES as $key => $label)
					<a href="{{ route('publications', ['type' => $key]) }}" class="{{ $activeType === $key ? 'is-active' : '' }}">{{ $label }}</a>
				@endforeach
			</div>

			<div class="ct-pub-grid">
				@forelse ($publications as $publication)
					@include('elements.publication-card', ['publication' => $publication])
				@empty
					<p>No publications in this category yet.</p>
				@endforelse
			</div>

			<div class="m-t-50">
				@include('elements.pagination', ['paginator' => $publications])
			</div>
		</div>
	</section>
@endsection

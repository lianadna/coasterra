{{-- Interactive map of explored / planted mangrove sites. Expects $sites. --}}
@if ($sites->isNotEmpty())
	@php
		$mapData = $sites->map(fn ($s) => [
			'name' => $s->name,
			'region' => $s->region,
			'detail' => $s->detail_location,
			'lat' => $s->latitude,
			'lng' => $s->longitude,
			'count' => number_format($s->mangrove_count, 0, ',', '.'),
			'species' => $s->species,
			'date' => $s->date?->format('d M Y'),
			'status' => $s->statusLabel(),
			'image' => $s->image ? Storage::url($s->image) : null,
			'description' => $s->description,
		])->values();
		$totalTrees = $sites->sum('mangrove_count');
	@endphp
	<!-- mangrove-map start -->
	<section class="ct-map-section p-t-100 p-b-100 p-t-xs-80 p-b-xs-80">
		<div class="container">
			<div class="row align-items-end m-b-40 row-gap-4">
				<div class="col-lg-7">
					<div class="common-subtitle" data-aos="fade-up" data-aos-duration="1000">
						<img alt="icon" src="{{ asset('assets/img/icons/icon-2.svg') }}"> <span>Mangrove Distribution</span>
					</div>
					<div class="common-title text-start m-b-0" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
						<h2>Where We Have Explored &amp; Planted</h2>
					</div>
				</div>
				<div class="col-lg-5">
					<div class="ct-map-stats" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
						<div><strong>{{ number_format($totalTrees, 0, ',', '.') }}</strong><span>mangroves</span></div>
						<div><strong>{{ $sites->count() }}</strong><span>{{ Str::plural('site', $sites->count()) }}</span></div>
						<div><strong>{{ $sites->pluck('region')->filter()->unique()->count() ?: $sites->count() }}</strong><span>regions</span></div>
					</div>
				</div>
			</div>

			<div class="ct-map-wrap" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
				<div id="ct-mangrove-map" class="ct-map" role="region" aria-label="Map of Coasterra mangrove sites in Indonesia" data-geo="{{ asset('assets/data/indonesia-map.geojson') }}?v=1"></div>
				<div class="ct-map-list">
					<p class="ct-map-hint"><i class="fa-solid fa-hand-pointer"></i> Click a point on the map or a site below</p>
					@foreach ($sites as $i => $site)
						<button type="button" class="ct-map-item" data-site="{{ $i }}">
							<span class="ct-map-dot"></span>
							<span>
								<strong>{{ $site->name }}</strong>
								<small>{{ $site->region }} · {{ number_format($site->mangrove_count, 0, ',', '.') }} mangroves</small>
							</span>
						</button>
					@endforeach
				</div>
			</div>
		</div>
	</section>
	<!-- mangrove-map end -->

	@once
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" crossorigin="anonymous" referrerpolicy="no-referrer"/>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js" crossorigin="anonymous" referrerpolicy="no-referrer" defer></script>
	@endonce
	<script>
		window.CT_MANGROVE_SITES = {{ Js::from($mapData) }};
	</script>
	<script src="{{ asset('assets/js/mangrove-map.js') }}?v=20261019-5" defer></script>
@endif

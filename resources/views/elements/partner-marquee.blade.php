@php
	// The marquee needs the same list twice so the scroll loops seamlessly.
	$marqueeLogos = ($partners ?? collect())->isNotEmpty()
		? $partners
		: collect(range(1, 6))->map(fn () => null);
@endphp
@for ($pass = 0; $pass < 2; $pass++)
	<div class="partner-marquee-layout">
		@foreach ($marqueeLogos as $partner)
			<div class="partner-1" style="background-color:var(--white-color);border: 1px solid #cccccc;">
				<img alt="{{ $partner?->name ?? 'partner-logo' }}"
				    style="max-height: 100%;"
					src="{{ $partner?->image ? Storage::url($partner->image) : asset('assets/img/logo/logo-pulau-kelapa.svg') }}">
			</div>
		@endforeach
	</div>
@endfor

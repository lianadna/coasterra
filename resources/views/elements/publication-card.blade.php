{{-- One publication. Expects $publication. --}}
@php $link = $publication->readUrl(); @endphp
<article class="ct-pub-card">
	<div class="ct-pub-cover">
		@if ($publication->cover)
			<img src="{{ Storage::url($publication->cover) }}" alt="{{ $publication->title }}" loading="lazy">
		@else
			<div class="ct-pub-cover-fallback">
				<img src="{{ asset('assets/img/template/favicon.svg') }}" alt="" aria-hidden="true">
				<span>{{ $publication->venue ?: 'Coasterra' }}</span>
			</div>
		@endif
		<span class="ct-pub-type">{{ $publication->typeLabel() }}</span>
	</div>
	<div class="ct-pub-body">
		<p class="ct-pub-meta">
			{{ $publication->venue }}@if ($publication->venue && $publication->year) · @endif{{ $publication->year }}
		</p>
		<h3>
			@if ($link)
				<a href="{{ $link }}" target="_blank" rel="noopener">{{ $publication->title }}</a>
			@else
				{{ $publication->title }}
			@endif
		</h3>
		@if ($publication->authors)
			<p class="ct-pub-authors">{{ $publication->authors }}</p>
		@endif
		@if ($publication->abstract)
			<p class="ct-pub-abstract">{{ Str::limit($publication->abstract, 170) }}</p>
		@endif
		<div class="ct-pub-actions">
			@if ($publication->file)
				<a href="{{ Storage::url($publication->file) }}" target="_blank" rel="noopener"><i class="fa-regular fa-file-pdf"></i> PDF</a>
			@endif
			@if ($publication->url)
				<a href="{{ $publication->url }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> Read</a>
			@endif
			@if ($publication->doi)
				<a href="https://doi.org/{{ preg_replace('#^https?://(dx\.)?doi\.org/#', '', $publication->doi) }}" target="_blank" rel="noopener">DOI</a>
			@endif
		</div>
	</div>
</article>

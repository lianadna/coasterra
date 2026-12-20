{{-- Progress reports posted by the team on a campaign. Expects $camping (nullable). --}}
@php $updates = $camping ? $camping->updates()->get() : collect(); @endphp
<div class="details-title-2 m-b-30">
	<h2>Progress Updates</h2>
</div>
<div class="ct-updates m-b-60">
	@forelse ($updates as $update)
		<article class="ct-update">
			<div class="ct-update-dot"></div>
			<div class="ct-update-body">
				<p class="ct-update-date">{{ ($update->date ?? $update->created_at)->format('d M Y') }}</p>
				<h4>{{ $update->title }}</h4>
				@if ($update->image)
					<a href="{{ Storage::url($update->image) }}" data-fancybox="campaign-updates" class="ct-update-photo">
						<img src="{{ Storage::url($update->image) }}" alt="{{ $update->title }}" loading="lazy">
					</a>
				@endif
				@if ($update->description)
					<p class="ct-update-text">{{ $update->description }}</p>
				@endif
			</div>
		</article>
	@empty
		<p class="ct-updates-empty">No progress updates yet. Donors are emailed as soon as the team posts one.</p>
	@endforelse
</div>

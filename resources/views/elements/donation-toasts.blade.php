{{-- Bottom-left "someone just donated" notification on public pages.
     Only confirmed donations; donor shown as first name + initial. --}}
@php
	$recentToasts = \Illuminate\Support\Facades\Cache::remember('donation-toasts', 300, function () {
		return \App\Models\Donation::with(['donor:id,name', 'camping:id,title'])
			->where('status', 'SUCCESS')
			->whereNotNull('camping_id')
			->latest('date')
			->latest('id')
			->take(12)
			->get()
			->map(function ($donation) {
				$parts = preg_split('/\s+/', trim((string) $donation->donor?->name)) ?: [];
				$first = $parts[0] ?? '';
				$name = $first === '' ? 'Someone' : $first.(isset($parts[1]) ? ' '.mb_strtoupper(mb_substr($parts[1], 0, 1)).'.' : '');

				return [
					'name' => $name,
					'amount' => 'Rp '.number_format($donation->amount, 0, ',', '.'),
					'campaign' => $donation->camping?->title,
					'url' => $donation->camping_id ? route('campingDetails', $donation->camping_id) : null,
					'when' => ($donation->date ?? $donation->created_at)?->diffForHumans(),
				];
			})
			->values()
			->all();
	});
@endphp
@if (! empty($recentToasts))
	<div class="ct-toast" id="ct-donation-toast" role="status" aria-live="polite" hidden>
		<span class="ct-toast-icon" aria-hidden="true"><i class="fa-solid fa-hand-holding-heart"></i></span>
		<a class="ct-toast-body" href="#">
			<strong class="ct-toast-title"></strong>
			<span class="ct-toast-text"></span>
			<small class="ct-toast-when"></small>
		</a>
		<button type="button" class="ct-toast-close" aria-label="Hide donation notifications">&times;</button>
	</div>
	<script>
		window.CT_DONATION_TOASTS = {{ Js::from($recentToasts) }};
	</script>
@endif

@extends('emails.layout', ['title' => 'New donation'])

@section('body')
	<h1 style="font-size:22px;margin:0 0 12px;color:#1E3F7E;">New donation awaiting confirmation</h1>
	<p style="margin:0 0 6px;"><strong>{{ $donation->donor?->name }}</strong> · {{ $donation->donor?->email ?: '-' }} · {{ $donation->donor?->phone ?: '-' }}</p>
	@include('emails._summary')
	@if ($donation->message)
		<p style="margin:0 0 12px;font-style:italic;">“{{ $donation->message }}”</p>
	@endif
	<p style="margin:0;">Check the transfer proof, then set the payment or donation status to <strong>Success</strong>. The donor is emailed automatically.</p>
	@include('emails._button', ['href' => route('admin.payments.index'), 'label' => 'Open payments'])
@endsection

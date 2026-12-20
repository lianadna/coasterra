@extends('emails.layout', ['title' => 'Donation confirmed'])

@section('body')
	<p style="margin:0 0 6px;color:#2C8A4B;font-weight:bold;">&#10003; Funds confirmed</p>
	<h1 style="font-size:24px;margin:0 0 12px;color:#1E3F7E;">Your donation has arrived, {{ $donation->donor?->name }}</h1>
	<p style="margin:0 0 12px;">We have confirmed your transfer for <strong>{{ $donation->camping?->title }}</strong>. It now counts toward the campaign target. We will keep you posted as the Coasterra team puts it to work in the field.</p>
	@include('emails._summary')
	@include('emails._button', ['href' => route('donation.thanks', $donation->token), 'label' => 'View certificate & share'])
@endsection

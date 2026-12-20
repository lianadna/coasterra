@extends('emails.layout', ['title' => 'Donation received'])

@section('body')
	<h1 style="font-size:24px;margin:0 0 12px;color:#1E3F7E;">Thank you, {{ $donation->donor?->name }}!</h1>
	<p style="margin:0 0 12px;">We have received your donation and transfer proof for <strong>{{ $donation->camping?->title }}</strong>. Our team checks every transfer by hand. We will email you again as soon as the funds are confirmed.</p>
	@include('emails._summary')
	<p style="margin:0;">Your certificate of support and ready-to-share content are waiting for you:</p>
	@include('emails._button', ['href' => route('donation.thanks', $donation->token), 'label' => 'Get my certificate'])
	<p style="margin:0;color:#6B7F7A;font-size:14px;">Keep this link. It is your personal page for this donation.</p>
@endsection

@extends('emails.layout', ['title' => $update->title])

@section('body')
	<p style="margin:0 0 6px;color:#1FA3D1;font-weight:bold;">Campaign update · {{ ($update->date ?? $update->created_at)->format('d M Y') }}</p>
	<h1 style="font-size:24px;margin:0 0 12px;color:#1E3F7E;">{{ $update->title }}</h1>
	@if ($update->image)
		<img src="{{ asset(Storage::url($update->image)) }}" alt="{{ $update->title }}" width="544" style="width:100%;max-width:544px;height:auto;border-radius:10px;margin:4px 0 14px;display:block;">
	@endif
	@if ($update->description)
		<p style="margin:0 0 12px;white-space:pre-line;">{{ $update->description }}</p>
	@endif
	<p style="margin:0 0 12px;">Hi {{ $donation->donor?->name }}, this is what your support for <strong>{{ $update->camping?->title }}</strong> has made possible. Thank you for being part of it.</p>
	@include('emails._button', ['href' => route('donation.updateStory', [$donation->token, $update]), 'label' => 'Share this to Instagram'])
	<p style="margin:0 0 12px;color:#6B7F7A;font-size:14px;">We made a ready-to-post story from the team's documentation, with your name on it. Or <a href="{{ route('campingDetails', $update->camping_id) }}" style="color:#1E3F7E;">see all campaign progress</a>.</p>
@endsection

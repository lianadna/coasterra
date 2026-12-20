@extends('emails.layout', ['title' => 'Post reviewed', 'footer' => 'You receive this email because you write for coasterra.co.'])

@section('body')
	@if ($blog->status === 'published')
		<p style="margin:0 0 6px;color:#2C8A4B;font-weight:bold;">&#10003; Published</p>
		<h1 style="font-size:22px;margin:0 0 12px;color:#1E3F7E;">{{ $blog->title }}</h1>
		<p style="margin:0 0 12px;">Your post has been approved and is now live on coasterra.co. Thank you for writing!</p>
		@include('emails._button', ['href' => route('blogDetails', $blog), 'label' => 'View the post'])
	@else
		<p style="margin:0 0 6px;color:#9B2C1F;font-weight:bold;">Needs changes</p>
		<h1 style="font-size:22px;margin:0 0 12px;color:#1E3F7E;">{{ $blog->title }}</h1>
		<p style="margin:0 0 12px;">A reviewer asked for some changes before publishing.</p>
	@endif
	@if ($blog->review_note)
		<div style="background:#F4F8F7;border-left:4px solid #73C643;padding:12px 16px;margin:0 0 14px;white-space:pre-line;">{{ $blog->review_note }}</div>
	@endif
	@if ($blog->status !== 'published')
		@include('emails._button', ['href' => route('admin.blogs.edit', $blog->id), 'label' => 'Edit the post'])
	@endif
@endsection

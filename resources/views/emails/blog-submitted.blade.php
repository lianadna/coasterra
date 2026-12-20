@extends('emails.layout', ['title' => 'Post waiting for review', 'footer' => 'You receive this email because you can publish posts on coasterra.co.'])

@section('body')
	<p style="margin:0 0 6px;color:#8A6011;font-weight:bold;">Waiting for review</p>
	<h1 style="font-size:22px;margin:0 0 12px;color:#1E3F7E;">{{ $blog->title }}</h1>
	<p style="margin:0 0 12px;"><strong>{{ $blog->author?->name ?? 'A writer' }}</strong> submitted a blog post. It is not visible on the website until someone publishes it.</p>
	@include('emails._button', ['href' => route('admin.blogs.edit', $blog->id), 'label' => 'Review the post'])
	<p style="margin:0;color:#6B7F7A;font-size:14px;">Set the status to <strong>Published</strong> to put it live, or <strong>Needs changes</strong> with a review note for the writer.</p>
@endsection

@extends('layout.admin')

@section('title', 'Message from '.$contact->name)
@section('page-title', 'Message')

@section('page-actions')
	<a href="{{ route('admin.contacts.index') }}" class="btn btn-outline-secondary">
		<i class="bi bi-arrow-left me-1"></i> Back
	</a>
@endsection

@section('content')
	<div class="row">
		<div class="col-12 col-xl-8">
			<div class="card radius-10">
				<div class="card-body">
					<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
						<div>
							<h5 class="mb-1">{{ $contact->subject ?: 'Message' }}</h5>
							<div class="text-muted small">
								From <strong>{{ $contact->name }}</strong> &lt;{{ $contact->email }}&gt;
								@if ($contact->organization) · {{ $contact->organization }} @endif
								@if ($contact->number) · {{ $contact->number }} @endif
								<br>{{ $contact->created_at?->format('d M Y H:i') }}
							</div>
						</div>
						<div class="d-flex gap-2">
							<a href="{{ $contact->gmailReplyUrl() }}" target="_blank" rel="noopener" class="btn btn-danger">
								<i class="bx bx-envelope me-1"></i> Reply via Gmail
							</a>
							@if ($contact->number)
								@php
									$wa = preg_replace('/\D/', '', $contact->number);
									$wa = str_starts_with($wa, '0') ? '62'.substr($wa, 1) : $wa;
								@endphp
								<a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-success">
									<i class="bx bxl-whatsapp me-1"></i> WhatsApp
								</a>
							@endif
						</div>
					</div>

					<div class="border rounded p-3 bg-light" style="white-space: pre-line;">{{ $contact->message }}</div>

					<h6 class="mt-4 mb-2">Attachments</h6>
					@forelse ($contact->attachments ?? [] as $index => $file)
						<div class="d-flex align-items-center justify-content-between border rounded px-3 py-2 mb-2">
							<span><i class="bx bx-file me-1"></i> {{ $file['name'] }}
								<span class="text-muted small">({{ number_format(($file['size'] ?? 0) / 1024 / 1024, 1) }} MB)</span></span>
							<a href="{{ route('admin.contacts.attachment', [$contact, $index]) }}" class="btn btn-sm btn-outline-primary">Download</a>
						</div>
					@empty
						<p class="text-muted small mb-0">No files attached.</p>
					@endforelse

					<p class="form-text mt-4 mb-0">
						"Reply via Gmail" opens a pre-filled reply in Gmail. Make sure you are signed in to the Coasterra Gmail account (coasterra.id@gmail.com) in this browser.
					</p>
				</div>
			</div>
		</div>
	</div>
@endsection

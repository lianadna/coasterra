@extends('layout.admin')

@section('title', 'Record Offline Donation')
@section('page-title', 'Record Offline Donation')

@section('page-actions')
	<a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary">
		<i class="bi bi-list-ul me-1"></i> All donations
	</a>
@endsection

@section('content')
	@if (session('certificate_url'))
		@php
			$phone = preg_replace('/\D/', '', (string) session('certificate_phone'));
			$phone = str_starts_with($phone, '0') ? '62'.substr($phone, 1) : $phone;
			$waText = rawurlencode("Terima kasih atas donasi Anda untuk Coasterra! 🌱 Sertifikat & konten untuk dibagikan bisa diunduh di sini: ".session('certificate_url'));
		@endphp
		<div class="card radius-10 border-start border-4 border-success">
			<div class="card-body">
				<h6 class="mb-2">Certificate page for this donor</h6>
				<div class="input-group mb-2">
					<input type="text" class="form-control" id="cert-url" value="{{ session('certificate_url') }}" readonly>
					<button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('cert-url').value); this.textContent='Copied';">Copy</button>
					<a class="btn btn-success" target="_blank" rel="noopener" href="https://wa.me/{{ $phone }}?text={{ $waText }}">
						<i class="bx bxl-whatsapp"></i> Send via WhatsApp
					</a>
				</div>
				<div class="form-text">Forward this to donors without email, or who prefer WhatsApp. The page has their certificate and Instagram story.</div>
			</div>
		</div>
	@endif

	<div class="row">
		<div class="col-12 col-xl-8">
			<div class="card radius-10">
				<div class="card-body">
					<p class="text-muted">
						Use this for donors who gave <strong>cash</strong> or <strong>transferred directly</strong> without filling in the website form.
						The donation is added to the campaign progress (when confirmed) and the donor gets a certificate page.
					</p>

					@if ($errors->any())
						<div class="alert alert-danger">
							<ul class="mb-0 ps-3">
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif

					<form method="POST" enctype="multipart/form-data" class="row g-3" action="{{ route('admin.offline-donations.store') }}">
						@csrf

						<div class="col-12">
							<label class="form-label" for="camping_id">Campaign <span class="text-danger">*</span></label>
							<select class="form-select" id="camping_id" name="camping_id" required>
								<option value="">— choose campaign —</option>
								@foreach ($campaigns as $id => $title)
									<option value="{{ $id }}" @selected(old('camping_id') == $id)>{{ $title }}</option>
								@endforeach
							</select>
						</div>

						<div class="col-12">
							<label class="form-label" for="donor_id">Existing donor</label>
							<select class="form-select" id="donor_id" name="donor_id">
								<option value="">— new donor (fill in below) —</option>
								@foreach ($donors as $donor)
									<option value="{{ $donor->id }}" @selected(old('donor_id') == $donor->id)>
										{{ $donor->name }}{{ $donor->email ? ' · '.$donor->email : '' }}{{ $donor->phone ? ' · '.$donor->phone : '' }}
									</option>
								@endforeach
							</select>
						</div>

						<div class="col-md-4" data-new-donor>
							<label class="form-label" for="name">Donor name</label>
							<input class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Hamba Allah / PT Contoh">
						</div>
						<div class="col-md-4" data-new-donor>
							<label class="form-label" for="email">Email</label>
							<input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}">
						</div>
						<div class="col-md-4" data-new-donor>
							<label class="form-label" for="phone">WhatsApp</label>
							<input class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
						</div>

						<div class="col-md-4">
							<label class="form-label" for="amount">Amount (Rp) <span class="text-danger">*</span></label>
							<input class="form-control" type="number" min="1" id="amount" name="amount" value="{{ old('amount') }}" required>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="date">Date received <span class="text-danger">*</span></label>
							<input class="form-control" type="date" id="date" name="date" value="{{ old('date', now()->format('Y-m-d')) }}" required>
						</div>
						<div class="col-md-4">
							<label class="form-label" for="method">Method <span class="text-danger">*</span></label>
							<select class="form-select" id="method" name="method" required>
								@foreach (['Direct bank transfer', 'Cash', 'QRIS', 'E-wallet', 'Corporate / CSR'] as $method)
									<option @selected(old('method') === $method)>{{ $method }}</option>
								@endforeach
							</select>
						</div>

						<div class="col-md-6">
							<label class="form-label" for="proof">Transfer proof / receipt</label>
							<input class="form-control" type="file" id="proof" name="proof" accept="image/*,application/pdf">
							<div class="form-text">Optional. JPG, PNG or PDF, max 5 MB. Stored privately.</div>
						</div>
						<div class="col-md-6">
							<label class="form-label" for="status">Status <span class="text-danger">*</span></label>
							<select class="form-select" id="status" name="status">
								<option value="SUCCESS" @selected(old('status', 'SUCCESS') === 'SUCCESS')>Confirmed (money received)</option>
								<option value="PENDING" @selected(old('status') === 'PENDING')>Pending (still to be checked)</option>
							</select>
						</div>

						<div class="col-12">
							<label class="form-label" for="message">Note / donor message</label>
							<textarea class="form-control" id="message" name="message" rows="2">{{ old('message') }}</textarea>
						</div>

						<div class="col-12">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" value="1" id="send_email" name="send_email" @checked(old('send_email', true))>
								<label class="form-check-label" for="send_email">Email the donor their thank-you + certificate link (only if an email is filled in)</label>
							</div>
						</div>

						<div class="col-12">
							<button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i> Record donation</button>
						</div>
					</form>
				</div>
			</div>
		</div>

		<div class="col-12 col-xl-4">
			<div class="card radius-10">
				<div class="card-body">
					<h6 class="mb-3">Recently recorded offline</h6>
					@forelse ($recent as $item)
						<div class="d-flex justify-content-between align-items-start border-bottom py-2 small">
							<div>
								<strong>{{ $item->donor?->name }}</strong><br>
								<span class="text-muted">{{ $item->camping?->title }} · {{ $item->payment?->method }}</span>
							</div>
							<div class="text-end">
								Rp {{ number_format($item->amount, 0, ',', '.') }}<br>
								<a href="{{ $item->certificate_link }}" target="_blank" rel="noopener">certificate</a>
							</div>
						</div>
					@empty
						<p class="text-muted small mb-0">Nothing recorded yet.</p>
					@endforelse
				</div>
			</div>
		</div>
	</div>

	<script>
		// Hide the new-donor fields while an existing donor is selected.
		(function () {
			var select = document.getElementById('donor_id');
			function sync() {
				document.querySelectorAll('[data-new-donor]').forEach(function (el) {
					el.style.display = select.value ? 'none' : '';
				});
			}
			select.addEventListener('change', sync);
			sync();
		})();
	</script>
@endsection

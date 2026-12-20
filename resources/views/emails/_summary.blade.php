<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F4F8F7;border-radius:10px;margin:18px 0;font-size:14px;">
	<tr><td style="padding:12px 16px;color:#6B7F7A;">Campaign</td><td style="padding:12px 16px;text-align:right;"><strong>{{ $donation->camping?->title }}</strong></td></tr>
	<tr><td style="padding:0 16px 12px;color:#6B7F7A;">Amount</td><td style="padding:0 16px 12px;text-align:right;"><strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong></td></tr>
	<tr><td style="padding:0 16px 12px;color:#6B7F7A;">Reference</td><td style="padding:0 16px 12px;text-align:right;">{{ $donation->payment?->code ?? '#'.$donation->id }}</td></tr>
</table>

{{-- Shared shell for donor emails. Inline styles only: mail clients drop <style>. --}}
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $title ?? 'Coasterra' }}</title></head>
<body style="margin:0;padding:0;background:#EEF4F2;font-family:Georgia,'Times New Roman',serif;color:#15302B;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#EEF4F2;padding:24px 12px;">
	<tr><td align="center">
		<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;">
			<tr>
				<td style="background:#1E3F7E;padding:22px 28px;">
					<span style="font-size:22px;letter-spacing:4px;color:#ffffff;">COASTERRA</span><br>
					<span style="font-size:12px;color:#B9D7F0;">Nature-Based Climate Solutions for Coastal Resilience</span>
				</td>
			</tr>
			<tr><td style="height:5px;background:linear-gradient(90deg,#85BF18,#73C643,#1FA3D1);background-color:#73C643;"></td></tr>
			<tr>
				<td style="padding:28px 28px 8px;font-size:16px;line-height:1.6;">
					@yield('body')
				</td>
			</tr>
			<tr>
				<td style="padding:20px 28px 28px;font-size:12px;line-height:1.6;color:#6B7F7A;border-top:1px solid #E3ECE9;">
					{{ $footer ?? 'You receive this email because you donated to a Coasterra campaign.' }}<br>
					Questions? Reply to <a href="mailto:coasterra.id@gmail.com" style="color:#1E3F7E;">coasterra.id@gmail.com</a> · <a href="{{ url('/') }}" style="color:#1E3F7E;">coasterra.co</a>
				</td>
			</tr>
		</table>
	</td></tr>
</table>
</body>
</html>

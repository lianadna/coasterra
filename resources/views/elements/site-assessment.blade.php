{{-- Weighted site assessment: colour-coded table + x/y stacked column chart.
     Expects $criteria, $sites. --}}
@if (setting('assessment_show', '1') === '1' && $criteria->isNotEmpty() && $sites->isNotEmpty())
	@php
		$rows = $sites->map(fn ($site) => [
			'site' => $site,
			'grade' => $grade = $site->finalGrade($criteria),
			'level' => \App\Models\AssessmentSite::level($grade),
		])->values();
		$weight = fn ($w) => rtrim(rtrim(number_format($w, 3), '0'), '.');
		$num = fn ($v) => rtrim(rtrim(number_format($v, 2), '0'), '.');

		// ---- chart geometry (SVG user units) ----
		$W = 760; $H = 400;
		$padL = 56; $padR = 16; $padT = 30; $padB = 74;
		$plotW = $W - $padL - $padR; $plotH = $H - $padT - $padB;
		$yMax = max(1, ceil($rows->max('grade') * 2) / 2);   // round up to .5
		$y = fn ($v) => $padT + $plotH - ($v / $yMax) * $plotH;
		$slot = $plotW / max(1, $rows->count());
		$colW = min(64, $slot * 0.56);
		$ticks = range(0, $yMax * 2);                          // every 0.5
	@endphp
	<!-- site-assessment start -->
	<section class="ct-assessment p-t-100 p-b-100 p-t-xs-80 p-b-xs-80">
		<div class="container">
			<div class="row m-b-40">
				<div class="col-xl-8">
					<div class="common-subtitle" data-aos="fade-up" data-aos-duration="1000">
						<img alt="icon" src="{{ asset('assets/img/icons/icon-2.svg') }}"> <span>{{ setting('assessment_subtitle', 'Site Assessment') }}</span>
					</div>
					<div class="common-title text-start m-b-15" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
						<h2>{{ setting('assessment_title', 'Mangrove Suitability Assessment') }}</h2>
					</div>
					@if ($intro = setting('assessment_text'))
						<p class="ct-assessment-intro" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">{{ $intro }}</p>
					@endif
				</div>
			</div>

			<div data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
				<div class="ct-table-scroll">
					<table class="ct-assessment-table">
						<thead>
							<tr>
								<th scope="col">{{ setting('assessment_site_label', 'Island') }}</th>
								@foreach ($criteria as $criterion)
									<th scope="col">{{ $criterion->name }}</th>
								@endforeach
								<th scope="col">Final Grade</th>
							</tr>
							<tr class="ct-weight-row">
								<th scope="row">Weight</th>
								@foreach ($criteria as $criterion)
									<td>{{ $weight($criterion->weight) }}</td>
								@endforeach
								<td></td>
							</tr>
						</thead>
						<tbody>
							@foreach ($rows as $row)
								<tr class="is-{{ $row['level'] }}">
									<th scope="row">{{ $row['site']->name }}</th>
									@foreach ($criteria as $criterion)
										@php $score = $row['site']->score($criterion->id); @endphp
										<td>{{ $score === null ? '–' : $num($score) }}</td>
									@endforeach
									<td class="ct-grade">{{ number_format($row['grade'], 2) }}</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
				<div class="ct-legend">
					<span><i class="is-high"></i> {{ setting('assessment_high_label', 'Highest grade') }} (≥ {{ setting('assessment_high_threshold', '3.0') }})</span>
					<span><i class="is-mid"></i> {{ setting('assessment_mid_label', 'Medium grade') }} (≥ {{ setting('assessment_mid_threshold', '2.8') }})</span>
					<span><i class="is-low"></i> {{ setting('assessment_low_label', 'Lower grade') }}</span>
				</div>
			</div>

			{{-- x/y chart: one column per island, stacked by weighted contribution --}}
			<figure class="ct-xy-chart" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
				<figcaption>
					<h3>Final Grade per {{ setting('assessment_site_label', 'Island') }}</h3>
					<p>Each column is split into what every criterion adds (weight × score). Hover a segment for the detail.</p>
				</figcaption>

				<ul class="ct-xy-legend">
					@foreach ($criteria as $i => $criterion)
						<li><i style="background: var(--ct-series-{{ $i % 5 + 1 }})"></i>{{ $criterion->name }} <small>×{{ $weight($criterion->weight) }}</small></li>
					@endforeach
				</ul>

				<div class="ct-xy-wrap">
					<svg viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Stacked column chart of final grade per site" preserveAspectRatio="xMidYMid meet">
						{{-- gridlines + y ticks --}}
						@foreach ($ticks as $t)
							@php $v = $t / 2; $ty = $y($v); @endphp
							<line x1="{{ $padL }}" x2="{{ $W - $padR }}" y1="{{ $ty }}" y2="{{ $ty }}" class="{{ $v == 0 ? 'ct-xy-base' : 'ct-xy-grid' }}"/>
							<text x="{{ $padL - 10 }}" y="{{ $ty + 4 }}" text-anchor="end" class="ct-xy-tick">{{ number_format($v, 1) }}</text>
						@endforeach
						<text transform="translate(14 {{ $padT + $plotH / 2 }}) rotate(-90)" text-anchor="middle" class="ct-xy-axis">Final Grade</text>

						@foreach ($rows as $c => $row)
							@php
								$cx = $padL + $slot * $c + $slot / 2;
								$x0 = $cx - $colW / 2;
								$acc = 0;
								$segments = $criteria->values()->map(function ($criterion, $i) use ($row, &$acc) {
									$score = $row['site']->score($criterion->id) ?? 0;
									$part = $criterion->weight * $score;
									$seg = ['i' => $i, 'name' => $criterion->name, 'weight' => $criterion->weight, 'score' => $score, 'part' => $part, 'from' => $acc];
									$acc += $part;
									return $seg;
								})->filter(fn ($s) => $s['part'] > 0)->values();
								$last = $segments->count() - 1;
							@endphp
							<g class="ct-xy-col">
								@foreach ($segments as $k => $seg)
									@php
										$top = $y($seg['from'] + $seg['part']);
										$bottom = $y($seg['from']);
										$h = max(0, $bottom - $top - ($k < $last ? 2 : 0)); // 2px surface gap between segments
										$tip = $row['site']->name.' — '.$seg['name'].': score '.$num($seg['score']).' × '.$weight($seg['weight']).' = '.number_format($seg['part'], 2);
									@endphp
									@if ($k === $last)
										{{-- top segment: 4px rounded data-end --}}
										<path d="M{{ $x0 }},{{ $bottom }} V{{ $top + 4 }} Q{{ $x0 }},{{ $top }} {{ $x0 + 4 }},{{ $top }} H{{ $x0 + $colW - 4 }} Q{{ $x0 + $colW }},{{ $top }} {{ $x0 + $colW }},{{ $top + 4 }} V{{ $bottom }} Z"
											fill="var(--ct-series-{{ $seg['i'] % 5 + 1 }})" class="ct-xy-seg" data-tip="{{ $tip }}"/>
									@else
										<rect x="{{ $x0 }}" y="{{ $bottom - $h }}" width="{{ $colW }}" height="{{ $h }}"
											fill="var(--ct-series-{{ $seg['i'] % 5 + 1 }})" class="ct-xy-seg" data-tip="{{ $tip }}"/>
									@endif
								@endforeach
								<text x="{{ $cx }}" y="{{ $y($row['grade']) - 8 }}" text-anchor="middle" class="ct-xy-total">{{ number_format($row['grade'], 2) }}</text>
								<circle cx="{{ $cx }}" cy="{{ $padT + $plotH + 16 }}" r="5" class="ct-xy-level is-{{ $row['level'] }}"/>
								<text x="{{ $cx }}" y="{{ $padT + $plotH + 38 }}" text-anchor="middle" class="ct-xy-label">{{ Str::of($row['site']->name)->replace(' Island', '') }}</text>
							</g>
						@endforeach
						<text x="{{ $padL + $plotW / 2 }}" y="{{ $H - 6 }}" text-anchor="middle" class="ct-xy-axis">{{ setting('assessment_site_label', 'Island') }}</text>
					</svg>
					<div class="ct-xy-tip" role="status" aria-live="polite" hidden></div>
				</div>
				@if ($source = setting('assessment_source'))
					<p class="ct-assessment-source">{{ $source }}</p>
				@endif
			</figure>
		</div>
	</section>
	<!-- site-assessment end -->

	@once
		<script>
			// Hover / tap tooltip for the assessment chart segments.
			document.addEventListener('DOMContentLoaded', function () {
				document.querySelectorAll('.ct-xy-wrap').forEach(function (wrap) {
					var tip = wrap.querySelector('.ct-xy-tip');
					function show(e) {
						var seg = e.target.closest('.ct-xy-seg');
						if (!seg) { tip.hidden = true; return; }
						var box = wrap.getBoundingClientRect();
						var p = e.touches ? e.touches[0] : e;
						tip.textContent = seg.getAttribute('data-tip');
						tip.hidden = false;
						var x = Math.min(Math.max(p.clientX - box.left, 90), box.width - 90);
						tip.style.left = x + 'px';
						tip.style.top = (p.clientY - box.top - 14) + 'px';
					}
					wrap.addEventListener('mousemove', show);
					wrap.addEventListener('touchstart', show, { passive: true });
					wrap.addEventListener('mouseleave', function () { tip.hidden = true; });
				});
			});
		</script>
	@endonce
@endif

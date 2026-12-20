<div class="off-canvas-menubar">
	<div class="off-canvas-menubar-body">
		<div class="off-canvas-head" style="background-color:var(--theme-color-3);">
			<div class="off-canvas-logo">
				<a href="{{ route('index') }}">
					<img src="{{ asset('assets/img/template/logo-vector.svg') }}" alt="logo"/>
				</a>
			</div>
			<div class="off-canvas-menubar-close" data-close="menubar">
				<i class="fa-regular fa-xmark"></i>
			</div>
		</div>

		<div class="off-canvas-menu">
			<ul>
			    <li><a href="{{ route('index') }}">Home</a></li>
				<li><a href="{{ route('about') }}">Who we are?</a></li>
				<li><a href="{{ route('services') }}">Services</a></li>
				<!--<li class="has-dropdown">-->
				<!--	<a href="#">Others</a>-->
				<!--	<ul class="sub-menu">-->
				<!--		<li><a href="{{ route('project') }}">Projects</a></li>-->
				<!--		<li><a href="{{ route('camping') }}">Campaign</a></li>-->
				<!--		<li><a href="{{ route('volunteer') }}">Volunteers</a></li>-->
				<!--		<li><a href="{{ route(('blogGrid')) }}">Blog</a></li>-->
				<!--	</ul>-->
				<!--</li>-->
				<!--<li class="has-dropdown">-->
				<!--	<a href="#">Blog</a>-->
				<!--	<ul class="sub-menu">-->
				<!--		<li><a href="{{ route(('blogStandard')) }}">Blog Standard</a></li>-->
				<!--		<li><a href="{{ route(('blogDetails')) }}">Blog Details</a></li>-->
				<!--	</ul>-->
				<!--</li>-->
				<li><a href="{{ route('contact') }}">Contact Us</a></li>
			</ul>
		</div>
	</div>
	<div class="off-canvas-menubar-overlay" data-close="menubar"></div>
</div>
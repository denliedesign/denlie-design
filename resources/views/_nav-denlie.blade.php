<nav class="denlie-global-nav container" aria-label="Main navigation">
    <a href="{{ route('home') }}" class="denlie-global-logo" aria-label="Denlie home"><img src="/images/denlie-logo-super-cropped.png" alt="Denlie" width="170" height="64"></a>
    <div class="denlie-global-links">
        <a href="{{ route('denlie.platform') }}" @if(request()->routeIs('denlie.platform')) aria-current="page" @endif>How Denlie works</a>
        <a href="{{ route('testimonials') }}" @if(request()->routeIs('testimonials')) aria-current="page" @endif>Testimonials</a>
        <a href="{{ route('portfolio.denlie') }}" @if(request()->routeIs('portfolio.denlie')) aria-current="page" @endif>Our story</a>
        <div class="d-flex align-items-center gap-3">
            <a href="mailto:customdenlie@gmail.com">Email us</a>
            <a href="https://calendar.app.google/UZN4vvwU6d7DZADH7" class="denlie-contact-link">Book a call</a>
        </div>
    </div>
</nav>

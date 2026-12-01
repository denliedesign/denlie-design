@extends('layouts.denlie')
@section('title', 'Studio Testimonials | Denlie')
@section('description', 'Hear from studio owners who work with Dennis Williams and see how Denlie helps families find classes.')
@section('content')
<article class="journey">
    <header class="journey-hero container">
        <p class="journey-eyebrow">Denlie Design / Testimonials / Since 2019</p>
        <h1>Studio <em>testimonials.</em></h1>
        <div class="journey-intro">
            <p>From the first design conversation to the changes each season brings.</p>
            <div><p>Studio owners share what it’s like to work with me.</p><a href="#testimonials" class="journey-text-link">Read what they say <span aria-hidden="true">↓</span></a></div>
        </div>
    </header>

    <section class="container" id="testimonials" aria-label="Studio testimonials">
        <x-studio-testimonial state="Wisconsin" scroll="mdu-new" logo="mdu" studio="Misty's Dance Unlimited" quote="Grateful! Denlie Designs has been highly responsive and skilled at customizing our sites to our ever-changing needs." />
        <x-studio-testimonial state="New York" scroll="bgdc" logo="bgdc" studio="Breaking Ground Dance Center" quote="Dennis is the easiest and nicest web designer to work with. He responds quickly, does amazing work and helped see our vision come to life!" />
        <x-studio-testimonial state="New York" scroll="aim" logo="aim" studio="Attitudes In Motion" quote="We had the pleasure of working with Dennis to launch our new site. He is a true professional who takes the time to understand your business needs and goals to ensure the end result is as expected. His action is swift, always very fast to respond to questions and share ideas. Highly recommend his service." />
        <x-studio-testimonial state="Alabama" scroll="darbys" logo="darbys" studio="Darby's Dancers" quote="Dennis is a super guy to work with! He is very responsive, dependable and trustworthy. Excellent service!" />
        <x-studio-testimonial state="New York" scroll="pulse" logo="pulse" studio="The Pulse" quote="Dennis was highly recommended from other reputable dance education facilities. We needed a major upgrade for our site, to coincide with marketing efforts, and in a relatively short amount of time. Dennis's experience here, and knowledge of this particular space, proved to be incredibly valuable. We are thrilled with his work, and feel we have a terrific lasting relationship. Such things are critical, and not often easily attained." />
        <x-studio-testimonial state="Florida" scroll="edt" logo="edt" studio="Encore Dance Theatre" quote="Dennis at Denlie Design has been amazing to work with! He created a beautiful website for my business and worked alongside me to create something that we could be proud of. Customers find it easy to navigate and Dennis is always there to help update the site as needed! I would highly recommend Denlie Design!" />
        <x-studio-testimonial state="Texas" scroll="seventeen" logo="seventeen" studio="Studio 17" quote="Dennis created an awesome design for my website and has been so easy to work with over the last year or so! He has great communication and gets things done efficiently." />
    </section>

    <section class="journey-convergence" id="about">
        <div class="container journey-section journey-split align-items-center">
            <figure class="journey-photo"><img src="/images/contact-dennis-new.jpg" width="1200" height="1500" alt="Dennis Williams" loading="lazy" style="object-position: top"></figure>
            <div>
                <p class="journey-eyebrow">The person behind Denlie</p>
                <h2>Meet Dennis <em>Williams.</em></h2>
                <p>I teach ballet, modern, and tumbling, and I’ve worked with studio owners since 2019. I built Denlie around a question I hear from parents in the hallway: “Which class should my child take?”</p>
                <a href="{{ route('portfolio.denlie') }}" class="journey-text-link">Read the story behind Denlie →</a>
            </div>
        </div>
    </section>

    <section class="journey-ending" id="studio-interest"><div class="container journey-split"><div><p class="journey-eyebrow">Let’s talk</p><h2>Have a question about your studio’s schedule or placements?</h2></div><div><p>Send a note or book a call. I’ll reply personally.</p>@include('_denlie-contact')</div></div></section>
</article>
@endsection

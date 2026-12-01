@extends('layouts.denlie')
@section('title', 'Studio Testimonials | Denlie')
@section('description', 'Hear from studio owners who work with Dennis Williams and see how Denlie helps families find classes.')
@section('content')
    <header class="container py-5">
        <h1 class="font-xl">Studio testimonials</h1>
        <p class="font-md">Studio owners share what it’s like to work with me, from the first design conversation to the changes each season brings.</p>
    </header>
    <div class="container">
        <section id="testimonials" aria-label="Studio testimonials">
            <x-testimonial-mt order="odd" background="soft-gold" state="WISCONSIN" scroll="mdu-new" logo="mdu" studio="Misty's Dance Unlimited" quote="Grateful! Denlie Designs has been highly responsive and skilled at customizing our sites to our ever-changing needs."  />
            <x-testimonial-mt order="even" background="blush-pink" state="NEW YORK" scroll="bgdc" logo="bgdc" studio="Breaking Ground Dance Center" quote="Dennis is the easiest and nicest web designer to work with. He responds quickly, does amazing work and helped see our vision come to life!"  />
            <x-testimonial-mt order="odd" background="deep-navy" state="NEW YORK" scroll="aim" logo="aim" studio="Attitudes In Motion" quote="We had the pleasure of working with Dennis to launch our new site.  He is a true professional who takes the time to understand your business needs and goals to ensure the end result is as expected.  His action is swift, always very fast to respond to questions and share ideas.  Highly recommend his service."  />
            <x-testimonial-mt order="even" background="soft-gold" state="ALABAMA" scroll="darbys" logo="darbys" studio="Darby's Dancers" quote="Dennis is a super guy to work with!  He is very responsive, dependable and trustworthy. Excellent service!"  />
            <x-testimonial-mt order="odd" background="blush-pink" state="NEW YORK" scroll="pulse" logo="pulse" studio="The Pulse" quote="Dennis was highly recommended from other reputable dance education facilities.  We needed a major upgrade for our site, to coincide with marketing efforts, and in a relatively short amount of time.  Dennis's experience here, and knowledge of this particular space, proved to be incredibly valuable.  We are thrilled with his work, and feel we have a terrific lasting relationship.  Such things are critical, and not often easily attained."  />
            <x-testimonial-mt order="even" background="deep-navy" state="FLORIDA" scroll="edt" logo="edt" studio="Encore Dance Theatre" quote="Dennis at Denlie Design has been amazing to work with! He created a beautiful website for my business and worked alongside me to create something that we could be proud of. Customers find it easy to navigate and Dennis is always there to help update the site as needed! I would highly recommend Denlie Design!"  />
            <x-testimonial-mt order="odd" background="soft-gold" state="TEXAS" scroll="seventeen" logo="seventeen" studio="Studio 17" quote="Dennis created an awesome design for my website and has been so easy to work with over the last year or so! He has great communication and gets things done efficiently."  />
        </section>
    </div>
    <section class="blush-pink-bg py-5" id="studio-impact">
        <div class="container">
            <h2 class="font-lg">How Denlie helps at Misty’s Dance Unlimited</h2>
            <p class="font-md">In its first two weeks, Denlie helped the studio hear from more than a dozen prospective families. Each class plan shows the team which classes caught a family’s eye, so staff can follow up with a specific next step.</p>
        </div>
    </section>
    <section class="container py-5" id="about">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-md-4"><img src="/images/contact-dennis-new.jpg" class="denlie-founder-image" alt="Dennis Williams" loading="lazy"></div>
            <div class="col-12 col-md-8">
                <h2 class="font-lg">Meet Dennis Williams</h2>
                <p class="font-md">I teach ballet, modern, and tumbling, and I’ve worked with studio owners since 2019. I built Denlie around a question I hear from parents in the hallway: “Which class should my child take?”</p>
                <p class="font-md">Have a question about your studio’s schedule or placements?</p>
                @include('_denlie-contact')
            </div>
        </div>
    </section>
@endsection

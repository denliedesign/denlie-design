@extends('layouts.denlie')
@section('title', 'The Denlie Studio Enrollment System | Denlie')
@section('description', 'Help families find their next class with Denlie Class Finder and follow up on their class plans.')
@section('content')
    <div class="container denlie-product-hero">
        <div>
            <p class="denlie-kicker">The Denlie Studio Enrollment System</p>
            <h1>Denlie</h1>
            <p class="font-lg">Your studio website.<br>Personal to every family.</p>
            <a href="#explore" class="denlie-button soft-gold-bg deep-charcoal font-sm">Explore Denlie</a>
        </div>
        <x-project-media device="laptop" image="/images/denlie/23-homepage-desktop.webp" alt="A studio-branded Denlie website" caption="Your studio’s identity. A connected family experience." />
    </div>

<section class="container py-5 section-reveal" id="explore">
        <div class="row g-4 pillar-row align-items-center">
            <div class="col-12 col-md-3 pillar-image"><img src="/images/dance-studio-web.jpg" class="img-fluid" alt="Young ballet student" loading="lazy"></div>
            <div class="col-12 col-md-9 pillar-copy denlie-feature-copy">
                <h2 class="font-lg deep-charcoal">Find a first class</h2>
                <div class="line my-4"></div>
                <p class="font-md">Denlie Class Finder filters your schedule by age, dance style, and available days.</p>
                <h3 class="font-lg deep-charcoal mt-4">Use a dancer’s placement</h3>
                <p class="font-md">Returning dancers see classes that fit their placement and schedule.</p>
            </div>
        </div>
    </section>

    <section class="container py-5 section-reveal" id="how-it-works">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-4">
                <h2 class="font-xl">Compare classes</h2>
                <p class="font-md">Filter by season, age, style, and day.</p>
                <p class="font-md">See matching classes with times, teachers, and locations.</p>
            </div>
            <div class="col-12 col-lg-8">
                <x-denlie-screen file="25-class-finder-desktop.webp" alt="Denlie Class Finder showing season and age filters alongside My Class Plan" caption="Compare classes and build a family plan." />
            </div>
        </div>
    </section>

    <section class="container py-5 section-reveal">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-8 order-2 order-lg-1">
                <x-denlie-screen file="27-selected-class-plan.webp" alt="Matching classes for age four on Monday, with two classes added to My Class Plan" caption="Matching results and selected classes stay together." />
            </div>
            <div class="col-12 col-lg-4 order-1 order-lg-2">
                <h2 class="font-lg">Save a class plan</h2>
                <p class="font-md">Families can save their selections and email the plan to themselves, with a copy for your team.</p>
            </div>
        </div>
    </section>

<section class="container py-5 section-reveal">
        <div class="row g-4 pillar-row align-items-center">
            <div class="col-12 col-lg-8">
                <h2 class="font-xl">Help your admin team</h2>
                <div class="row g-4 mt-2">
                    <div class="col-12 col-md-6">
                        <h3 class="font-lg">Bring your schedule.</h3>
                        <p class="font-md">Import class data. Review it. Publish the schedule families will use.</p>
                    </div>
                    <div class="col-12 col-md-6">
                        <h3 class="font-lg">Use your placements.</h3>
                        <p class="font-md">Turn studio-supplied student levels into relevant class options.</p>
                    </div>
                    <div class="col-12 col-md-6">
                        <h3 class="font-lg">Keep your registration.</h3>
                        <p class="font-md">Families use your existing registration system to enroll and pay.</p>
                    </div>
                    <div class="col-12 col-md-6">
                        <h3 class="font-lg">Make answers easier to find.</h3>
                        <p class="font-md">Help families answer “Which class?” and “What fits?” before they need to email.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 pillar-image"><img src="/images/dance-studio-website-design.jpg" class="img-fluid" alt="Dance studio photography" loading="lazy"></div>
        </div>
        <div class="row g-5 mt-2">
            <div class="col-12 col-lg-6">
                <h3 class="font-lg">Check it before it goes live.</h3>
                <p class="font-md">See import errors, ready-to-publish uploads, and the current schedule in one place.</p>
                <x-denlie-screen file="17-schedule-imports.webp" alt="Schedule import history showing current, failed, ready, and previous uploads with row validation counts" caption="Import status makes schedule changes easier to review." />
            </div>
            <div class="col-12 col-lg-6">
                <h3 class="font-lg">Keep seasons organized.</h3>
                <p class="font-md">Set season dates, registration windows, and the default season families see.</p>
                <x-denlie-screen file="10-season-management.webp" alt="Season management showing fall and summer dates, registration windows, and publishing status" caption="Fall and summer schedules have their own settings." />
            </div>
        </div>
    </section>

    <section class="container py-5 section-reveal">
        <div class="row g-4 align-items-center">
            <div class="col-12 col-lg-4">
                <h2 class="font-xl">See interest before enrollment.</h2>
                <p class="font-md">Track submitted plans, participating families, and class selections.</p>
                <p class="font-md">See which classes families add most often. Use that context to guide follow-up.</p>
                <p class="font-sm mb-0">These are interest signals. Confirmed enrollment stays in your registration system.</p>
            </div>
            <div class="col-12 col-lg-8">
                <x-denlie-screen file="07-interest-analytics.webp" alt="Interest analytics showing class-plan totals and a table of most-selected classes" caption="Example dashboard data illustrates how families’ choices become useful studio insight." />
            </div>
        </div>
    </section>

    <section class="container py-5" id="about-denlie">
        <h2 class="font-lg">Work with someone who knows your studio day.</h2>
        <p class="font-md">I’m Dennis Williams, a dance educator and web developer. I built Denlie with input from studio teams and the families they serve.</p>
        <a href="{{ route('testimonials') }}" class="denlie-text-link">Meet Dennis and hear from studio owners →</a>
    </section>
    <section class="container pb-5" id="studio-interest">
        <h2 class="font-lg">Questions about Denlie?</h2>
        @include('_denlie-contact')
    </section>
@endsection

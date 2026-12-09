@extends('layouts.denlie')
@section('title', 'The Denlie Studio Enrollment System | Denlie')
@section('description', 'Help families find their next class with Denlie Class Finder and follow up on their class plans.')
@section('content')
<article class="journey">
    <header class="container denlie-product-hero">
        <div>
            <p class="journey-eyebrow">The Denlie Studio Enrollment System</p>
            <h1>Denlie.</h1>
            <div class="journey-intro d-block"><p>Your studio website.<br><em>Personal to every family.</em></p></div>
            <a href="#families" class="journey-text-link">Explore Denlie <span aria-hidden="true">↓</span></a>
        </div>
        <x-project-media device="laptop" image="/images/denlie/23-homepage-desktop.webp" alt="A studio-branded Denlie website" caption="Your studio’s identity. A connected family experience." />
    </header>

    <section class="container journey-section section-reveal" id="families">
        <div class="journey-section-heading"><p class="journey-eyebrow">01 / For families</p><h2>Two kinds of families.<br><em>One place to start.</em></h2><p>New families explore your classes. Returning families bring their placement. Both end up with a plan they can act on.</p></div>
        <div class="journey-lanes">
            <div class="journey-lane scheduling">
                <p class="journey-lane-label">New families</p>
                <section class="journey-entry">
                    <h3>Find a first class</h3>
                    <p>Denlie Class Finder filters your schedule by age, dance style, and available days.</p>
                </section>
            </div>
            <div class="journey-lane placement">
                <p class="journey-lane-label">Returning families</p>
                <section class="journey-entry">
                    <h3>Use a dancer’s placement</h3>
                    <p>Returning dancers see classes that fit their placement and schedule.</p>
                </section>
            </div>
        </div>
        <div class="journey-split mt-5 align-items-center">
            <div><h2>Compare classes.</h2><p>Filter by season, age, style, and day.</p><p>See matching classes with times, teachers, and locations.</p></div>
            <x-denlie-screen file="25-class-finder-desktop.webp" alt="Denlie Class Finder showing season and age filters alongside My Class Plan" caption="Compare classes and build a family plan." />
        </div>
        <div class="journey-split mt-5 align-items-center">
            <x-denlie-screen file="27-selected-class-plan.webp" alt="Matching classes for age four on Monday, with two classes added to My Class Plan" caption="Matching results and selected classes stay together." />
            <div><h2>Save a class plan.</h2><p>Families can save their selections and email the plan to themselves, with a copy for your team.</p></div>
        </div>
    </section>

    <section class="journey-convergence" id="studio-team">
        <div class="container journey-section section-reveal">
            <div class="journey-section-heading"><p class="journey-eyebrow">02 / For your studio team</p><h2>Help your admin team.</h2></div>
            <div class="journey-principles journey-principles--pair mt-0">
                <div><span>01</span><h3>Bring your schedule.</h3><p>Import class data. Review it. Publish the schedule families will use.</p></div>
                <div><span>02</span><h3>Use your placements.</h3><p>Turn studio-supplied student levels into relevant class options.</p></div>
                <div><span>03</span><h3>Keep your registration.</h3><p>Families use your existing registration system to enroll and pay.</p></div>
                <div><span>04</span><h3>Make answers easier to find.</h3><p>Help families answer “Which class?” and “What fits?” before they need to email.</p></div>
            </div>
            <div class="journey-admin">
                <div><h3>Check it before it goes live.</h3><p>See import errors, ready-to-publish uploads, and the current schedule in one place.</p>{{-- <x-denlie-screen file="17-schedule-imports.webp" alt="Schedule import history showing current, failed, ready, and previous uploads with row validation counts" caption="Import status makes schedule changes easier to review." /> --}}</div>
                <div><h3>Keep seasons organized.</h3><p>Set season dates, registration windows, and the default season families see.</p>{{-- <x-denlie-screen file="10-season-management.webp" alt="Season management showing fall and summer dates, registration windows, and publishing status" caption="Fall and summer schedules have their own settings." /> --}}</div>
            </div>
        </div>
    </section>

    <section class="container journey-section section-reveal" id="interest">
        <p class="journey-eyebrow">03 / Insight</p>
        <div class="col-lg-8">
            <div class="placement">
                <h2>See interest before <em>enrollment.</em></h2>
                <p>Track submitted plans, participating families, and class selections.</p>
                <p>See which classes families add most often. Use that context to guide follow-up.</p>
                <p class="journey-takeaway"><strong>Good to know</strong>These are interest signals. Confirmed enrollment stays in your registration system.</p>
            </div>
            {{-- <x-denlie-screen file="07-interest-analytics.webp" alt="Interest analytics showing class-plan totals and a table of most-selected classes" caption="Example dashboard data illustrates how families’ choices become useful studio insight." /> --}}
        </div>
    </section>

    <section class="journey-ending" id="studio-interest"><div class="container journey-split"><div><p class="journey-eyebrow">Built with studio teams</p><h2>Work with someone who knows your studio day.</h2></div><div><p>I’m Dennis Williams, a dance educator and web developer. I built Denlie with input from studio teams and the families they serve.</p><p><a href="{{ route('testimonials') }}" class="journey-text-link">Meet Dennis and hear from studio owners →</a></p>@include('_denlie-contact')</div></div></section>
</article>
@endsection

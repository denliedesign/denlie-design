@extends('layouts.denlie')
@section('title', 'The Denlie Studio Enrollment System | Dance Studios')
@section('description', 'Help families find classes that fit their schedule and give your studio team a clear starting point for follow-up.')
@section('content')
<article class="journey">
    <header class="journey-hero container">
        <p class="journey-eyebrow">Denlie Design / Personalized dance studio websites</p>
        <h1>Help families find their <em>next class.</em></h1>
        <div class="journey-intro">
            <p>“Which class should my child take?”</p>
            <div>
                <p>Denlie turns your studio website into a place where every family can answer that question, by age, level, and availability.</p>
                <div class="journey-hero-actions">
                    <a href="{{ route('denlie.platform') }}" class="denlie-button soft-gold-bg deep-charcoal">See how Denlie works →</a>
                    <a href="{{ route('portfolio.denlie') }}" class="journey-text-link">Read our story →</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <figure class="journey-photo"><img src="/images/fluid-frames-landscape-outdoors.jpg" width="3600" height="2400" alt="Dancer balancing against a city skyline"></figure>
    </div>

    <section class="journey-convergence mt-5">
        <div class="container journey-section">
            <p class="journey-eyebrow">01 / The Denlie Studio Enrollment System</p>
            <div class="journey-split">
                <div><h2>One website.<br><em>Personal to every family.</em></h2></div>
                <div>
                    <p>With Denlie Class Finder, parents can find classes by age, level, and availability. When a family saves a plan, your team sees exactly what they’re interested in.</p>
                    <a href="{{ route('denlie.platform') }}" class="journey-text-link">Explore Denlie →</a>
                </div>
            </div>
            <x-project-media device="laptop" image="/images/denlie/25-class-finder-desktop.webp" alt="Denlie Class Finder beside a family’s class plan" label="Denlie Class Finder" caption="Families can compare classes and save their choices." />
        </div>
    </section>

    <section class="journey-ending" id="studio-interest"><div class="container journey-split"><div><p class="journey-eyebrow">Let’s talk</p><h2>Could Denlie help your studio?</h2></div><div><p>I’m a developer and dance educator. Tell me how families find classes at your studio today, and I’ll show you what Denlie could look like for you.</p>@include('_denlie-contact')</div></div></section>
</article>
@endsection

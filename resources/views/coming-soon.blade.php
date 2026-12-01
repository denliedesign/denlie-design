@extends('layouts.denlie')
@section('title', 'The Denlie Studio Enrollment System | Dance Studios')
@section('description', 'Help families find classes that fit their schedule and give your studio team a clear starting point for follow-up.')
@section('content')
    <div class="container py-5 mt-hero denlie-hero denlie-home-hero">
        <div class="denlie-hero-image gsap-move"><img src="/images/fluid-frames-landscape-outdoors.jpg" class="img-fluid" alt="Dancer balancing against a city skyline"></div>
        <div class="mt-hero-copy">
            <h1 class="font-xl soft-white">Help families find their next class.</h1>
            <a href="{{ route('denlie.platform') }}" class="denlie-button soft-gold-bg deep-charcoal font-sm">See how Denlie works →</a>
        </div>
    </div>
    <section class="blush-pink-bg py-5">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-12 col-lg-5">
                    <h2 class="font-xl">The Denlie Studio Enrollment System</h2>
                    <p class="font-md">With Denlie Class Finder, parents can find classes by age, level, and availability. When a family saves a plan, your team sees exactly what they’re interested in.</p>
                </div>
                <div class="col-12 col-lg-7">
                    <x-project-media device="laptop" image="/images/denlie/25-class-finder-desktop.webp" alt="Denlie Class Finder beside a family’s class plan" label="Denlie Class Finder" caption="Families can compare classes and save their choices." />
                </div>
            </div>
        </div>
    </section>
    <section class="container py-5">
        <h2 class="font-lg">Denlie at Misty’s Dance Unlimited</h2>
        <p class="font-md">More than a dozen prospective families shared their class interests in the first two weeks. Staff could follow up knowing which classes each family was considering.</p>
        <a href="{{ route('testimonials') }}" class="denlie-text-link">Read studio testimonials →</a>
    </section>
    <section class="container pb-5" id="studio-interest">
        <h2 class="font-lg">Could Denlie help your studio?</h2>
        @include('_denlie-contact')
    </section>
@endsection

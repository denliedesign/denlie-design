@props(['studio', 'state', 'logo', 'scroll', 'quote'])
<div class="journey-testimonial section-reveal">
    <x-project-media :image="'/images/scroll-' . $scroll . '.gif'" :alt="$studio . ' website scrolling from top to bottom'" :label="$studio" :caption="'The ' . $studio . ' website.'" />
    <blockquote class="m-0">
        <img src="/images/logo-{{ $logo }}.png" alt="" class="journey-testimonial-logo" loading="lazy">
        <p class="journey-eyebrow mb-0">{{ $state }}</p>
        <h2>{{ $studio }}</h2>
        <p class="journey-quote">“{{ $quote }}”</p>
    </blockquote>
</div>

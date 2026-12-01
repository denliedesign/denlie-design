@extends('layouts.denlie')
@section('title', 'Style Guide | Denlie Design')
@section('description', 'Local-only reference for the Denlie Design brand: color, type, voice, and shared components.')
@push('styles')
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="{{ asset('css/style-guide.css') }}">
@endpush
@php
    $core = [
        ['Deep Navy', '#1F2A44', 'Ink. Headings, body text, dark bands, the final step in a sequence.', 'deep-navy'],
        ['Paper', '#FAF8F4', 'Default page background. Warmer than pure white.', null],
        ['Soft Gold', '#C9A96E', 'Primary buttons, numeral underlines, premium accents. Never body text.', 'soft-gold'],
        ['Deep Charcoal', '#1A1A1A', 'Text on gold buttons.', 'deep-charcoal'],
        ['Soft White', '#FAFAFA', 'Text on navy.', 'soft-white'],
        ['Muted', '#565D68', 'Eyebrows, captions, meta labels, small print.', null],
    ];
    $story = [
        ['Rose', '#B46672', 'Placement path. Lane rules, timeline dots, workflow arrows.', '#F1E4E5'],
        ['Emphasis Rose', '#93606A', 'Italic heading accents and focus rings.', null],
        ['Slate Blue', '#4C7180', 'Scheduling path. Lane rules, dates, dots.', '#E5EDEE'],
        ['Sand', '#EEE5D8', 'Convergence sections where two ideas meet.', '#E9DDC8'],
        ['Bronze', '#766044', 'Italic accents on sand.', null],
        ['Pale Gold', '#DEC49A', 'Eyebrows and arrows on navy.', null],
        ['Blush Pink', '#E8C7C8', 'Legacy marketing sections and the short divider line.', null],
    ];
@endphp
@section('content')
<article class="journey">
    <header class="journey-hero container">
        <p class="journey-eyebrow">Denlie Design / Brand reference / Local only</p>
        <h1>The Denlie <em>style guide.</em></h1>
        <div class="journey-intro">
            <p>Quiet paper, deep navy, a touch of gold.<br>Editorial, personal, and true.</p>
            <div>
                <p>Every color, type style, and shared component used on denliedesign.com, rendered with the live stylesheets. When pages disagree, <a class="journey-text-link" href="{{ route('portfolio.denlie') }}">Our story</a> is the reference.</p>
                <nav class="guide-toc" aria-label="Style guide sections">
                    <a href="#voice">Voice</a><a href="#logo">Logo</a><a href="#color">Color</a><a href="#type">Type</a><a href="#actions">Actions</a><a href="#story">Story components</a><a href="#media">Media</a><a href="#layout">Layout</a>
                </nav>
            </div>
        </div>
        <dl class="journey-meta"><div><dt>Brand</dt><dd>Denlie Design · Denlie platform</dd></div><div><dt>Stylesheets</dt><dd>style-mt.css · denlie.css · class-match-journey.css · project-media.css</dd></div><div><dt>Fonts</dt><dd>Playfair Display · Lato</dd></div></dl>
    </header>

    {{-- 01 Voice --}}
    <section class="container journey-section" id="voice">
        <div class="journey-section-heading"><p class="journey-eyebrow">01 / Voice</p><h2>Built around real questions.<br><em>Written like a person.</em></h2><p>Denlie is made by a developer who also teaches dance. Copy should sound like the conversation in the studio hallway, backed by dates and details.</p></div>
        <div class="guide-voice">
            <div class="placement">
                <p class="journey-lane-label">Do</p>
                <ul>
                    <li>Start from the family’s question: “Which class should my child take?”</li>
                    <li>Use first person for Dennis’s story, “your studio” for the owner.</li>
                    <li>Cite real dates, studios, and outcomes. Specific beats impressive.</li>
                    <li>Keep headlines short; finish with a period. <em>Italicize</em> the turn.</li>
                    <li>Use sentence case. Name products plainly: Denlie, Denlie Class Finder, My Class Plan.</li>
                </ul>
            </div>
            <div class="scheduling">
                <p class="journey-lane-label">Avoid</p>
                <ul>
                    <li>Hype words: revolutionary, seamless, game-changing, cutting-edge.</li>
                    <li>Inflated claims. Interest in a class plan is not a confirmed registration.</li>
                    <li>Countdown or scarcity language on the platform pages.</li>
                    <li>Exclamation marks in headings.</li>
                    <li>“Class Match” in public copy. It was the working name.</li>
                </ul>
            </div>
        </div>
    </section>

    {{-- 02 Logo --}}
    <section class="container journey-section pt-0" id="logo">
        <div class="journey-section-heading"><p class="journey-eyebrow">02 / Logo</p><h2>Logo.</h2><p>The wordmark leads in the navigation at 170 × 64 (134 × 50 on phones). Give it clear space equal to the height of the “D”.</p></div>
        <div class="guide-logos">
            <div><img src="/images/denlie-logo-super-cropped.png" alt="Denlie wordmark"><small>Wordmark · denlie-logo-super-cropped.png · nav and documents</small></div>
            <div><img src="/images/denlie-icon-transparent.png" alt="Denlie icon"><small>Icon · denlie-icon-transparent.png · favicons, avatars</small></div>
            <div class="dark"><img src="/images/denlie-icon-transparent.png" alt="Denlie icon on navy"><small>Check the icon on navy before using it on dark bands.</small></div>
        </div>
    </section>

    {{-- 03 Color --}}
    <section class="journey-convergence" id="color">
        <div class="container journey-section">
            <div class="journey-section-heading"><p class="journey-eyebrow">03 / Color</p><h2>Mostly paper and ink.<br><em>Color carries meaning.</em></h2><p>Navy and paper do the work. Gold marks the action. Rose and blue are reserved for the two paths in the story, so a reader can follow them by color alone.</p></div>

            <span class="guide-label">Core palette</span>
            <div class="guide-swatches">
                @foreach($core as [$name, $hex, $use, $class])
                    <div class="guide-swatch"><div class="guide-swatch-chip" style="background: {{ $hex }}"></div><div><strong>{{ $name }}</strong><code>{{ $hex }}@if($class) · .{{ $class }} / .{{ $class }}-bg @endif</code><p>{{ $use }}</p></div></div>
                @endforeach
            </div>

            <span class="guide-label">Story palette</span>
            <div class="guide-swatches">
                @foreach($story as [$name, $hex, $use, $tint])
                    <div class="guide-swatch"><div class="guide-swatch-chip" style="background: {{ $tint ? "linear-gradient(90deg, $hex 62%, $tint 62%)" : $hex }}"></div><div><strong>{{ $name }}</strong><code>{{ $hex }}@if($tint) · tint {{ $tint }}@endif</code><p>{{ $use }}</p></div></div>
                @endforeach
            </div>

            <span class="guide-label">Proportion on a typical page</span>
            <div class="guide-ratio" role="img" aria-label="About 75% paper, 15% navy, 6% sand and tints, 4% gold">
                <span style="flex: 75; background: #faf8f4"></span><span style="flex: 15; background: #1f2a44"></span><span style="flex: 6; background: #e9ddc8"></span><span style="flex: 4; background: #c9a96e"></span>
            </div>
            <p class="guide-note mt-3">Use Rose <code>#B46672</code> for lines and dots. For small text in the rose family, use Emphasis Rose <code>#93606A</code>, which reads better on paper. Gold is a fill, not a text color on light backgrounds.</p>
        </div>
    </section>

    {{-- 04 Type --}}
    <section class="container journey-section" id="type">
        <div class="journey-section-heading"><p class="journey-eyebrow">04 / Typography</p><h2>Playfair to speak.<br><em>Lato to explain.</em></h2><p>Headings are Playfair Display Black with tight tracking. The italic accent switches to the regular weight in Emphasis Rose. Everything else is Lato at a generous 1.7 line height.</p></div>

        <div class="guide-type-row"><small>H1 · Playfair 900<br>clamp(3.5rem, 7.4vw, 7rem)<br>tracking −0.035em</small><h1 class="m-0">Find the <em>fit.</em></h1></div>
        <div class="guide-type-row"><small>H2 · Playfair 900<br>clamp(2.4rem, 4.2vw, 4.1rem)</small><h2>Different studios.<br>The same need for clarity.</h2></div>
        <div class="guide-type-row"><small>H3 · Playfair 900<br>clamp(1.85rem, 2.6vw, 2.6rem)</small><h3>Better with every season.</h3></div>
        <div class="guide-type-row"><small>Pull quote · Playfair 400<br>clamp(1.4rem, 2.3vw, 2.1rem), 1.5</small><div class="journey-intro" style="display:block"><p>“What level is my child?”</p></div></div>
        <div class="guide-type-row"><small>Eyebrow · Lato 700<br>0.75rem, caps, 0.12em</small><p class="journey-eyebrow">02 / The ideas come together</p></div>
        <div class="guide-type-row"><small>Date · Lato 700<br>0.75rem, caps, 0.065em</small><p class="journey-date">May–June 2024 · More than a result</p></div>
        <div class="guide-type-row"><small>Lead · Lato 400<br>1.08–1.1rem, 1.7</small><p style="font-size:1.1rem">I built tools to answer each question for real dance studios. Over years of feedback, those projects grew together.</p></div>
        <div class="guide-type-row"><small>Body · Lato 400<br>1rem, 1.7</small><p>Families could narrow the options, choose favorites, and keep a useful shortlist. Staff could supply the schedule through a spreadsheet.</p></div>
        <div class="guide-type-row"><small>Small · Lato 400<br>0.78rem, Muted</small><p class="journey-small">Current product screenshots, October 2026.</p></div>
        <p class="guide-note mt-4">Older marketing pages use the fixed scale in style-mt.css (<code>.font-sm</code> 17.5px, <code>.font-md</code> 22.25px, <code>.font-lg</code> 44.5px, <code>.font-xl</code> 63px). New pages should use the fluid story sizes above.</p>
    </section>

    {{-- 05 Actions --}}
    <section class="container journey-section pt-0" id="actions">
        <div class="journey-section-heading"><p class="journey-eyebrow">05 / Actions</p><h2>Buttons and links.</h2><p>One gold button per view leads. Square corners, no shadow. Text links are bold with a 1px rule, and end with an arrow that says where they go.</p></div>
        <span class="guide-label">On paper</span>
        <div class="guide-row">
            <a href="{{ route('denlie.platform') }}" class="denlie-button soft-gold-bg deep-charcoal">Explore Denlie →</a>
            <a href="#actions" class="denlie-button deep-navy-bg soft-white">Book a call with us</a>
            <a href="#actions" class="journey-text-link">Follow the story <span aria-hidden="true">↓</span></a>
            <a href="#actions" class="journey-text-link">Visit MDU Levels ↗</a>
        </div>
        <p class="guide-note mt-3"><code>↓</code> jumps within the page · <code>→</code> goes to another Denlie page · <code>↗</code> leaves the site or opens a new tab.</p>
        <span class="guide-label">On navy</span>
        <div class="guide-panel navy">
            <p class="journey-eyebrow">The thread through it all</p>
            @include('_denlie-contact')
        </div>
        <span class="guide-label">Navigation</span>
        <div class="denlie-global-links justify-content-start" style="background:#fff;border:1px solid #e1d9d6;padding:10px 24px">
            <a href="#actions">How Denlie works</a><a href="#actions" aria-current="page">Our story</a><a href="#actions" class="denlie-contact-link">Book a call</a>
        </div>
        <p class="guide-note mt-3">Current page gets a 2px <code>#9C7540</code> underline. Focus rings are 3px Emphasis Rose with a 6px offset.</p>
    </section>

    {{-- 06 Story components --}}
    <section class="journey-convergence" id="story">
        <div class="container journey-section">
            <div class="journey-section-heading"><p class="journey-eyebrow">06 / Story components</p><h2>The signature pieces.</h2><p>These came from Our story and are the most recognizable parts of the brand. Add <code class="guide-code">.placement</code> or <code class="guide-code">.scheduling</code> to any of them to set the lane color.</p></div>

            <span class="guide-label">Path map · .journey-map</span>
            <div class="journey-map px-0 pb-0">
                <div class="journey-map-lanes">
                    <a href="#story" class="journey-map-lane placement"><span>THE PLACEMENT PATH</span><strong>Level Placement</strong><span class="journey-map-arrow" aria-hidden="true">↓</span><strong>Ascension</strong><small>Private results → personal guidance</small></a>
                    <a href="#story" class="journey-map-lane scheduling"><span>THE SCHEDULING PATH</span><strong>Family Flex</strong><span class="journey-map-arrow" aria-hidden="true">↓</span><strong>Refinements</strong><small>Family preferences → a useful shortlist</small></a>
                </div>
                <div class="journey-join" aria-hidden="true"></div>
                <a href="#story" class="journey-map-merge"><small>THE IDEAS MEET</small><strong>MDU Levels</strong><span>Placement + the actual class schedule</span></a>
                <div class="journey-stem" aria-hidden="true"></div>
                <a href="#story" class="journey-map-final"><strong>Denlie</strong><span>A personalized studio website, built around the family</span><span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="container journey-section">
        <span class="guide-label mt-0">Timeline lanes · .journey-lane + .journey-entry</span>
        <div class="journey-lanes">
            <div class="journey-lane placement">
                <p class="journey-lane-label">Studio name · City, ST</p>
                <section class="journey-entry">
                    <p class="journey-date">May 2020 · The foundation</p>
                    <h3>Level Placement</h3>
                    <p>Each entry has a date line, a heading, and a short paragraph. A dot marks it on the lane.</p>
                    <div class="journey-workflow" aria-label="Example workflow"><span>Register with studio email</span><span aria-hidden="true">↓</span><span>Match the family’s records</span><span aria-hidden="true">↓</span><span>View private placements</span></div>
                    <p class="journey-small">Workflow · .journey-workflow</p>
                    <p class="journey-takeaway"><strong>The idea that carried forward</strong>Takeaway · .journey-takeaway. One sentence the reader should remember.</p>
                </section>
            </div>
            <div class="journey-lane scheduling">
                <p class="journey-lane-label">Studio name · City, ST</p>
                <section class="journey-entry">
                    <p class="journey-date">2024–2026 · Learning after launch</p>
                    <h3>Better with every season.</h3>
                    <ol class="journey-milestones">
                        <li><time>March 2025</time><span>Milestones · .journey-milestones. Dated, past tense, one change each.</span></li>
                        <li><time>June 2025</time><span>The date picks up the lane color.</span></li>
                    </ol>
                    <p class="journey-takeaway"><strong>The idea that carried forward</strong>Takeaways use the lane’s tint.</p>
                </section>
            </div>
        </div>

        <span class="guide-label">Principles · .journey-principles</span>
        <div class="journey-principles mt-0">
            <div><span>01</span><h3>Personal to the family.</h3><p>Numbered in gold, three across, a short heading ending in a period.</p></div>
            <div><span>02</span><h3>Practical for their week.</h3><p>One or two sentences of support.</p></div>
            <div><span>03</span><h3>Manageable for the studio.</h3><p>Stacks to one column on phones.</p></div>
        </div>

        <span class="guide-label">Disclosure · .journey-details</span>
        <details class="journey-details"><summary>See the studio side of Denlie <span aria-hidden="true">+</span></summary><p class="pb-3">Secondary detail stays folded away. The plus turns into a close mark when open.</p></details>
    </section>

    {{-- 07 Media --}}
    <section class="container journey-section pt-0" id="media">
        <div class="journey-section-heading"><p class="journey-eyebrow">07 / Media</p><h2>Show the real product.</h2><p>Screenshots sit in CSS device frames on a warm stage, with a caption that says what the reader is seeing and when it was captured. Use <code class="guide-code">&lt;x-project-media&gt;</code>.</p></div>
        <div class="journey-product-pair">
            <x-project-media device="phone" image="/images/journey/mdu-placement-mobile.jpg" alt="A placement result on a phone" caption="device=&quot;phone&quot; · personal results, mobile flows." />
            <x-project-media device="laptop" image="/images/denlie/25-class-finder-desktop.webp" alt="Denlie Class Finder alongside My Class Plan" caption="device=&quot;laptop&quot; · hero and flagship screens." />
        </div>
        <x-project-media image="/images/denlie/27-selected-class-plan.webp" alt="Matching classes with a saved class plan" label="Denlie" caption="device=&quot;browser&quot; (default) · supporting screens, with a label in the bar." />
    </section>

    {{-- 08 Layout --}}
    <section class="container journey-section pt-0" id="layout">
        <div class="journey-section-heading"><p class="journey-eyebrow">08 / Layout and spacing</p><h2>Room to breathe.</h2><p>Bootstrap’s container sets the width. Sections are separated by space and by full-width color bands, not by boxes or rounded cards.</p></div>
        <div class="guide-spacing" aria-hidden="true">
            @foreach([6 => 'Small gap', 28 => 'Paragraph block', 40 => 'Grid gap', 70 => 'Split gap', 84 => 'Section'] as $px => $label)
                <div><span style="width: {{ $px }}px; height: {{ $px }}px"></span>{{ $px }}px<br>{{ $label }}</div>
            @endforeach
        </div>
        <ol class="journey-milestones mt-5">
            <li><time>Sections</time><span>84px top and bottom on desktop, 55px on phones. Alternate paper, sand, and a final navy band.</span></li>
            <li><time>Splits</time><span>Two equal columns with a 70px gap: heading on the left, prose on the right. One column below 768px.</span></li>
            <li><time>Corners</time><span>Square for buttons, panels, and lanes. Rounded only on device frames and media stages.</span></li>
            <li><time>Shadows</time><span>Only on product screenshots, soft and navy-tinted: <code class="guide-code">0 12px 30px #1f2a4410</code>.</span></li>
            <li><time>Motion</time><span>Lanes lift 3px on hover. Sections fade up once with <code class="guide-code">.section-reveal</code>. Respect reduced motion.</span></li>
        </ol>
    </section>

    <section class="journey-ending"><div class="container journey-split"><div><p class="journey-eyebrow">Closing band · .journey-ending</p><h2>Built around real questions.<br>Refined through real use.</h2></div><div><p>Every long page ends on navy with a short reflection and the two contact actions.</p>@include('_denlie-contact')</div></div></section>
</article>
@endsection

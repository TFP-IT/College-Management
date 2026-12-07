@extends('frontend.layouts.app')

@php
    $ver = fn (string $path) => asset($path) . '?v=' . (@filemtime(public_path($path)) ?: '1');
    $p = $person;
    $isStaff = $group === 'staff';
    $listRoute = $isStaff ? 'frontend.staff_info' : 'frontend.teacher_info';
    $listLabel = $isStaff ? 'Administration' : 'Teachers';
    $dept = $p['department'] ?? null;
    $photo = $p['photo'] ?? $p['poster'] ?? null;
    $hasPoster = !empty($photo);
    $icon = $dept ? config('faculty.department_icons.' . $dept, 'fa-user') : ($isStaff ? 'fa-id-badge' : 'fa-chalkboard-user');
    $words = preg_split('/\s+/', trim($p['name']));
    $last = array_pop($words);
    $firstName = trim(preg_replace('/^(Md|Mohammad)\.?\s+/i', '', $p['name']));
    $subjects = $p['subjects'] ?? [];
    $education = $p['education'] ?? [];
    $career = $p['career'] ?? [];
    $years = $p['experience_years'] ?? null;
    $phone = $p['phone'] ?? null;
    $tel = $phone ? 'tel:' . preg_replace('/[^\d+]/', '', $phone) : null;
    $lead = $p['lead'] ?? ($p['role'] . ' at Maestro Crown School & College, Savar.');

    $facts = array_values(array_filter([
        ['icon' => 'fa-id-badge', 'label' => 'Designation', 'value' => $p['role']],
        $subjects ? ['icon' => 'fa-book-open', 'label' => count($subjects) > 1 ? 'Subjects' : 'Subject', 'value' => implode(' · ', $subjects)]
                  : ($dept ? ['icon' => $icon, 'label' => 'Department', 'value' => $dept] : null),
        $years ? ['icon' => 'fa-briefcase', 'label' => 'Experience', 'value' => $years . '+ years of teaching'] : null,
        $phone ? ['icon' => 'fa-phone', 'label' => 'Contact', 'value' => $phone, 'href' => $tel] : null,
    ]));
@endphp

@section('title', $p['name'] . ', ' . $p['role'] . ' | Maestro Crown School & College')
@section('meta_description', \Illuminate\Support\Str::limit($p['bio'] ?? ($p['name'] . ', ' . $p['role'] . ' at Maestro Crown School & College, Savar, Dhaka.'), 155))

@push('styles')
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/motion.css') }}">
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/profile.css') }}">
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/pages.css') }}">
@endpush

@section('content')
{{-- ── Hero ─────────────────────────────────────────────── --}}
<section class="pf-hero" aria-labelledby="pf-name">
    <div class="pf-hero-bg" aria-hidden="true"><span></span><span></span></div>
    <div class="container pf-hero-grid">
        <div class="pf-hero-copy">
            <nav class="pf-crumbs" aria-label="Breadcrumb" data-reveal>
                <a href="{{ route('landing') }}">Home</a>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route('frontend.about') }}">About</a>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                <a href="{{ route($listRoute) }}">{{ $listLabel }}</a>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                <span aria-current="page">{{ $p['name'] }}</span>
            </nav>
            <span class="eyebrow" data-reveal>{{ $p['tag'] ?? ($isStaff ? 'Administration' : 'Our faculty') }}</span>
            <h1 class="pf-name" id="pf-name" data-split>{{ implode(' ', $words) }} <em>{{ $last }}</em></h1>
            <p class="pf-role" data-reveal>{{ $p['role'] }}@if ($dept && !\Illuminate\Support\Str::contains($p['role'], $dept)) <span aria-hidden="true">·</span> {{ $dept }}@endif</p>
            <p class="pf-lead" data-reveal>{{ $lead }}</p>
            <div class="pf-actions" data-reveal>
                @if ($tel)
                    <a href="{{ $tel }}" class="btn btn-primary btn-lg" data-magnetic><i class="fa-solid fa-phone"></i> {{ $phone }}</a>
                @endif
                <a href="{{ route($listRoute) }}" class="btn btn-outline btn-lg"><i class="fa-solid fa-arrow-left"></i> {{ $isStaff ? 'Administration team' : 'All teachers' }}</a>
            </div>
        </div>

        <figure class="pf-portrait tp-portrait" data-clip>
            @if ($hasPoster)
                @include('frontend.landing.partials._img', ['name' => $photo, 'alt' => $p['name'] . ', ' . $p['role'], 'sizes' => '(max-width: 1023px) 90vw, 440px', 'eager' => true])
            @else
                @include('frontend.partials.portrait', ['name' => $p['name'], 'class' => 'portrait--hero'])
            @endif
            <figcaption class="pf-portrait-card">
                <span class="tp-card-icon"><i class="fa-solid {{ $years ? 'fa-briefcase' : $icon }}"></i></span>
                @if ($years)
                    <span><strong>{{ $years }}+ years</strong>of teaching experience</span>
                @else
                    <span><strong>{{ $dept ?? ($isStaff ? 'Administration' : 'Our faculty') }}</strong>Maestro Crown School &amp; College</span>
                @endif
            </figcaption>
        </figure>
    </div>
</section>

{{-- ── Quick facts ──────────────────────────────────────── --}}
<section class="pf-stats-wrap" aria-label="Quick facts">
    <div class="container">
        <ul class="tp-facts tp-facts--{{ count($facts) }}" data-stagger>
            @foreach ($facts as $f)
                <li data-reveal>
                    <span class="tp-fact-icon"><i class="fa-solid {{ $f['icon'] }}"></i></span>
                    <span><small>{{ $f['label'] }}</small>
                        @if (!empty($f['href']))<a href="{{ $f['href'] }}" class="tp-fact-link">{{ $f['value'] }}</a>@else<strong>{{ $f['value'] }}</strong>@endif
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ── Profile: at a glance + about ─────────────────────── --}}
<section class="tp-profile section-pad" id="about" aria-labelledby="tp-about-title">
    <div class="container pf-bio-grid">
        <aside class="pf-glance tp-glance" data-reveal>
            <h2>At a glance</h2>
            <dl>
                <div><dt>Designation</dt><dd>{{ $p['role'] }}</dd></div>
                @if ($dept)<div><dt>Department</dt><dd>{{ $dept }}</dd></div>@endif
                @if ($subjects)<div><dt>Teaches</dt><dd>{{ implode(', ', $subjects) }}</dd></div>@endif
                @if ($years)<div><dt>Experience</dt><dd>{{ $years }}+ years</dd></div>@endif
                @if (!empty($education[0]))<div><dt>Highest qualification</dt><dd>{{ $education[0]['degree'] }}@if (!empty($education[0]['institution']))<span class="tp-glance-sub">{{ $education[0]['institution'] }}</span>@endif</dd></div>@endif
                @if ($phone)<div><dt>Contact</dt><dd><a href="{{ $tel }}" class="tp-glance-phone">{{ $phone }}</a></dd></div>@endif
            </dl>
            @if ($tel)
                <a href="{{ $tel }}" class="btn btn-primary tp-glance-cta"><i class="fa-solid fa-phone"></i> Call {{ \Illuminate\Support\Str::before($firstName, ' ') ?: $firstName }}</a>
            @endif
        </aside>

        <article class="pf-article tp-article">
            <span class="eyebrow" data-reveal>About</span>
            <h2 class="sec-title" id="tp-about-title" data-reveal>Meet <em>{{ $p['name'] }}</em></h2>

            @if (!empty($p['bio']))
                <p class="tp-bio" data-reveal>{{ $p['bio'] }}</p>
            @else
                <p data-reveal>{{ $p['name'] }} is {{ \Illuminate\Support\Str::startsWith(strtolower($p['role']), ['a', 'e', 'i', 'o', 'u']) ? 'an' : 'a' }} {{ $p['role'] }} at Maestro Crown School &amp; College{{ $dept && !$isStaff ? ', in the ' . $dept . ' department' : '' }}.</p>
                <p class="tp-soon" data-reveal><i class="fa-solid fa-clock"></i> A detailed profile is coming soon.</p>
            @endif

            @if (!empty($p['philosophy']))
                <blockquote class="pf-pull" data-reveal>
                    <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                    <p>{{ $p['philosophy'] }}</p>
                    <cite>{{ $p['name'] }} · Teaching philosophy</cite>
                </blockquote>
            @endif

            @if ($education)
                <div class="tp-block" data-reveal>
                    <h3><i class="fa-solid fa-graduation-cap"></i> Education</h3>
                    <ol class="tp-timeline">
                        @foreach ($education as $e)
                            <li><strong>{{ $e['degree'] }}</strong>@if (!empty($e['institution']))<span>{{ $e['institution'] }}</span>@endif</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if (count($career) > 1 || (count($career) === 1 && $career[0]['period'] !== 'Present'))
                <div class="tp-block" data-reveal>
                    <h3><i class="fa-solid fa-briefcase"></i> Career</h3>
                    <ol class="tp-timeline tp-timeline--career">
                        @foreach ($career as $c)
                            <li>
                                <span class="tp-period">{{ $c['period'] }}</span>
                                <strong>{{ $c['role'] }}</strong>
                                <span>{{ $c['place'] }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @elseif (!$career && !empty($p['experience']))
                <div class="tp-block" data-reveal>
                    <h3><i class="fa-solid fa-briefcase"></i> Experience</h3>
                    <ol class="tp-timeline">
                        <li><strong>{{ $p['role'] }}</strong><span>Maestro Crown School &amp; College · Present</span></li>
                        <li><strong>{{ \Illuminate\Support\Str::before($p['experience'], ',') }}</strong><span>{{ trim(\Illuminate\Support\Str::after($p['experience'], ',')) }}</span></li>
                    </ol>
                </div>
            @endif

            @if ($subjects)
                <div class="tp-block" data-reveal>
                    <h3><i class="fa-solid fa-book-open"></i> Teaches</h3>
                    <ul class="tp-chips">@foreach ($subjects as $s)<li>{{ $s }}</li>@endforeach</ul>
                </div>
            @endif
        </article>
    </div>
</section>

{{-- ── More people ──────────────────────────────────────── --}}
@if ($others->isNotEmpty())
<section class="tp-more section-pad" aria-labelledby="tp-more-title">
    <div class="container">
        <header class="sec-head sec-head--split" data-reveal>
            <div>
                <span class="eyebrow">{{ $isStaff ? 'Our team' : 'Our faculty' }}</span>
                <h2 class="sec-title" id="tp-more-title">Meet more of <em>{{ $isStaff ? 'our team' : 'our teachers' }}</em></h2>
            </div>
            <a href="{{ route($listRoute) }}" class="link-arrow">{{ $isStaff ? 'Administration team' : 'All teachers' }} <i class="fa-solid fa-arrow-right"></i></a>
        </header>
        <div class="pc-grid pc-grid--compact" data-stagger>
            @foreach ($others->take(4) as $o)
                <div class="pc-cell">@include('frontend.partials.person-card', ['p' => $o])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('frontend.partials.cta-band')
@endsection

@push('scripts')
    <script src="{{ $ver('frontend/mcc/js/landing.js') }}" defer></script>
@endpush

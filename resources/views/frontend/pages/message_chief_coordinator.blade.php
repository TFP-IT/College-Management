@extends('frontend.layouts.app')

@section('title', 'Message from the Chief Coordinator | Maestro Crown School & College')
@section('meta_description', 'A message from Rifatul Haque Shawon, Chief Coordinator of Maestro Crown School & College, Savar, to students, parents, guardians and visitors.')

@php
    $ver = fn (string $path) => asset($path) . '?v=' . (@filemtime(public_path($path)) ?: '1');
    $name = 'Rifatul Haque Shawon';
    $focus = [
        ['icon' => 'fa-scale-balanced', 'title' => 'Discipline & integrity', 'desc' => 'Values and habits that carry students well beyond the classroom.'],
        ['icon' => 'fa-lightbulb',      'title' => 'Innovation',             'desc' => 'Fresh ideas and continuous improvement in how we teach and learn.'],
        ['icon' => 'fa-handshake',      'title' => 'Partnership',            'desc' => 'Students, teachers, parents and the institution, working as one.'],
    ];
    $commitments = [
        ['icon' => 'fa-award',       'text' => 'The highest standards of educational quality'],
        ['icon' => 'fa-user-shield', 'text' => 'Character and leadership alongside academics'],
        ['icon' => 'fa-seedling',    'text' => 'Life skills for an ever-changing world'],
        ['icon' => 'fa-people-roof', 'text' => 'A close partnership with every family'],
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/motion.css') }}">
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/pages.css') }}">
@endpush

@section('content')
@include('frontend.partials.page-hero', [
    'crumbs'  => [['About', route('frontend.about')], ['Message from the Chief Coordinator']],
    'eyebrow' => 'Message from the Chief Coordinator',
    'title'   => 'Empowering every student to <em>shape the future</em>',
    'lead'    => 'A message from our Chief Coordinator, Rifatul Haque Shawon, to the students, parents, guardians and friends of Maestro Crown School & College.',
    'chips'   => ['Inspiring excellence', 'Empowering potential', 'Shaping the future'],
    'actions' => [
        ['label' => 'Read the message', 'href' => '#letter', 'icon' => 'fa-arrow-down', 'style' => 'primary'],
    ],
    'media'   => ['type' => 'portrait', 'image' => 'campus/chief-coordinator', 'name' => $name, 'caption' => 'Chief Coordinator'],
])

<section class="letter section-pad" id="letter" aria-label="Message">
    <div class="container letter-grid">
        <article class="letter-body prose">
            <p class="salutation" data-reveal>Dear students, respected parents, guardians and visitors,</p>

            <p class="lead-p" data-reveal>It is my great pleasure to welcome you to Maestro Crown School &amp; College.</p>

            <p data-reveal>We believe education is far more than the acquisition of knowledge. It is a transformative journey that <mark>builds character, develops confidence, inspires creativity</mark> and prepares young people to shape a better future.</p>

            <p data-reveal>As Chief Coordinator, I consider it both a privilege and a responsibility to help build an environment where every student is encouraged to discover their potential, pursue their ambitions and strive for excellence.</p>

            <p data-reveal>Our commitment extends beyond academic achievement. We foster a culture of discipline, integrity, innovation and continuous improvement, so that our students develop not only intellectual ability but also the values, leadership qualities and life skills they need to succeed in an ever-changing world.</p>

            <div class="focus-grid" data-stagger>
                @foreach ($focus as $f)
                    <div class="focus-card" data-reveal>
                        <span class="focus-icon"><i class="fa-solid {{ $f['icon'] }}"></i></span>
                        <strong>{{ $f['title'] }}</strong>
                        <span>{{ $f['desc'] }}</span>
                    </div>
                @endforeach
            </div>

            <p data-reveal>Meaningful progress in education is built through collaboration among students, teachers, parents and the institution. Together, we can create an inspiring environment where talent is nurtured, opportunities are embraced and potential is turned into achievement.</p>

            <p data-reveal>To our students: dream boldly, stay disciplined and never stop learning. To our parents and guardians: thank you for your trust and confidence. Your partnership is invaluable to our shared journey.</p>

            <p data-reveal>As we move forward, our aspiration remains clear: to uphold the highest standards of educational quality and to build an institution where excellence is a culture, character is a strength and every student is empowered to succeed.</p>

            <blockquote class="pull" data-reveal>
                <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                <p>The future is not simply something we prepare our students to enter; it is something we empower them to create.</p>
            </blockquote>

            <p data-reveal>With my best wishes for the success and bright future of the entire Maestro Crown community.</p>

            <footer class="signature" data-reveal>
                <span class="signature-script" aria-hidden="true">Shawon</span>
                <strong>{{ $name }}</strong>
                <span>Chief Coordinator, Maestro Crown School &amp; College</span>
            </footer>
        </article>

        <aside class="letter-aside">
            <div class="author-card" data-reveal>
                @include('frontend.partials.portrait', ['name' => $name, 'image' => 'campus/chief-coordinator-face', 'class' => 'author-photo', 'sizes' => '150px'])
                <strong>{{ $name }}</strong>
                <span>Chief Coordinator<br>Maestro Crown School &amp; College</span>
            </div>
            <div class="commit-card" data-reveal>
                <h3>Our commitments</h3>
                <ul>
                    @foreach ($commitments as $c)
                        <li><i class="fa-solid {{ $c['icon'] }}"></i> {{ $c['text'] }}</li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>

@include('frontend.partials.next-links')
@endsection

@push('scripts')
    <script src="{{ $ver('frontend/mcc/js/landing.js') }}" defer></script>
@endpush

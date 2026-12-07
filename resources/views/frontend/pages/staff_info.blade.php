@extends('frontend.layouts.app')

@section('title', 'Administration | Maestro Crown School & College')
@section('meta_description', 'Meet the Principal and administration team of Maestro Crown School & College, Savar: your first point of contact for admission, student counselling, accounts and front desk support.')

@php
    $ver = fn (string $path) => asset($path) . '?v=' . (@filemtime(public_path($path)) ?: '1');
    $depts = $people->pluck('department')->filter()->unique()->values();
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/motion.css') }}">
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/pages.css') }}">
@endpush

@section('content')
@include('frontend.partials.page-hero', [
    'crumbs'  => [['About', route('frontend.about')], ['Administration']],
    'eyebrow' => 'Administration',
    'title'   => 'Support that starts <em>at the front desk</em>',
    'lead'    => 'Meet the team behind every smooth school day. From admission queries to accounts and counselling, they give students and guardians clear answers and timely support.',
    'chips'   => ['Admission & counselling', 'Accounts', 'Front desk'],
    'media'   => ['type' => 'collage', 'images' => ['campus/admin-hero-1', 'campus/admin-hero-2']],
])

@include('frontend.partials.lead-strip', ['label' => 'Institutional leadership'])

<section class="people section-pad" aria-labelledby="people-title" data-filterable>
    <div class="container">
        <header class="sec-head sec-head--split" data-reveal>
            <div>
                <span class="eyebrow">Meet our team</span>
                <h2 class="sec-title" id="people-title">The right person <em>for every question</em></h2>
            </div>
            @if ($depts->count() > 1)
                <div class="dir-filters" role="toolbar" aria-label="Filter by department">
                    <button type="button" class="is-active" aria-pressed="true" data-fbtn="all">All <span>{{ $people->count() }}</span></button>
                    @foreach ($depts as $d)
                        <button type="button" aria-pressed="false" data-fbtn="{{ \Illuminate\Support\Str::slug($d) }}">{{ $d }} <span>{{ $people->where('department', $d)->count() }}</span></button>
                    @endforeach
                </div>
            @endif
        </header>
        <div class="pc-grid pc-grid--staff" data-stagger>
            @foreach ($people as $p)
                <div class="pc-cell" data-fitem data-type="{{ $p['department'] ? \Illuminate\Support\Str::slug($p['department']) : 'other' }}">
                    @include('frontend.partials.person-card', ['p' => $p])
                </div>
            @endforeach
        </div>
        <p class="people-note" data-reveal><i class="fa-solid fa-circle-info"></i> Not sure whom to ask? Call the front desk at <a href="{{ config('landing.contact.phone_href') }}">{{ config('landing.contact.phone') }}</a> and we will guide you.</p>
    </div>
</section>

@include('frontend.partials.cta-band', ['title' => 'Planning to join MCC?', 'text' => 'Admission for School and College is open. Apply and track your application in the ' . config('landing.app.name') . ' app.'])
@include('frontend.partials.next-links')
@endsection

@push('scripts')
    <script src="{{ $ver('frontend/mcc/js/landing.js') }}" defer></script>
@endpush

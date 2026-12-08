@extends('frontend.layouts.app')

@section('title', 'HSC Class Routine | Maestro Crown School & College')
@section('meta_description', 'Weekly class routine for HSC Class XI and Class XII at Maestro Crown School & College, Savar: period times, subjects by day and group-wise classes for Science, Business Studies and Humanities.')

@php
    $ver = fn (string $path) => asset($path) . '?v=' . (@filemtime(public_path($path)) ?: '1');
    $rt = config('academics.routine');
    $subjects = $rt['subjects'];
    $groups = $rt['groups'];
    $days = $rt['days'];
    $periods = collect($rt['periods']);
    $classPeriods = $periods->reject(fn ($p) => ($p['kind'] ?? 'class') === 'break')->values();
    $effective = \Illuminate\Support\Carbon::parse($rt['effective']);
    $fmt = fn (string $t) => \Illuminate\Support\Carbon::createFromFormat('H:i', $t)->format('g:i');
    $ampm = fn (string $t) => \Illuminate\Support\Carbon::createFromFormat('H:i', $t)->format('g:i A');
    $first = $periods->first();
    $last = $periods->last();

    // Which groups a subject belongs to, as CSS hooks: g-all, or g-sci g-bus …
    $gClass = fn (array $s) => $s['groups'] === 'all' ? 'g-all' : collect($s['groups'])->map(fn ($g) => "g-$g")->implode(' ');
    // Groups that have no class in a slot, so the filter can say so instead of showing an empty cell
    $emptyFor = function (array $keys) use ($subjects, $groups) {
        $covered = collect($keys)->flatMap(fn ($k) => $subjects[$k]['groups'] === 'all' ? array_keys($groups) : $subjects[$k]['groups'])->unique();
        return collect(array_keys($groups))->diff($covered)->map(fn ($g) => "e-$g")->implode(' ');
    };
    $kind = fn (array $keys) => count($keys) === 1 && $subjects[$keys[0]]['groups'] === 'all' ? 'common' : 'parallel';

    // Compact data for the live "now / next" band (routine.js)
    $live = [
        'tz' => $rt['timezone'],
        'periods' => $periods->map(fn ($p) => ['key' => $p['key'], 'label' => $p['label'], 'start' => $p['start'], 'end' => $p['end'], 'break' => ($p['kind'] ?? '') === 'break', 'special' => !empty($p['special'])])->values(),
        'days' => array_keys($days),
        'dayNames' => $days,
        'classes' => collect($rt['classes'])->map(fn ($c) => [
            'label' => $c['label'],
            'week' => collect($c['week'])->map(fn ($row) => collect($row)->map(fn ($keys) => collect($keys)->map(fn ($k) => $subjects[$k]['short'] ?? $subjects[$k]['name'])->implode(' · '))),
        ]),
    ];
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/motion.css') }}">
    <link rel="stylesheet" href="{{ $ver('frontend/mcc/css/pages.css') }}">
    <style media="print">@page { size: A4 landscape; margin: 10mm; }</style>
@endpush

@section('content')
@include('frontend.partials.page-hero', [
    'crumbs'  => [['Academics', route('frontend.programs')], ['Class Routine']],
    'eyebrow' => 'HSC class routine',
    'title'   => 'Every period, <em>in its place</em>',
    'lead'    => 'The full weekly timetable for Class XI and Class XII, from the first bell to the special class. Pick your class and group to see only what matters to you.',
    'chips'   => ['Effective ' . $effective->format('j F Y'), 'Sunday – Thursday', $ampm($first['start']) . ' – ' . $ampm($last['end'])],
    'actions' => [
        ['label' => 'View routine', 'href' => '#routine', 'icon' => 'fa-arrow-down', 'style' => 'primary'],
        ['label' => 'Academic Calendar', 'href' => route('frontend.academic_calendar'), 'style' => 'outline'],
    ],
    'media'   => ['type' => 'collage', 'images' => ['campus/classroom-hall-1', 'campus/computer-lab-1'], 'badge' => [$classPeriods->count(), 'periods<br>a day']],
])

{{-- Live status, filled in by routine.js from Dhaka time --}}
<section class="stat-band-wrap" aria-label="Right now on campus">
    <div class="container">
        <div class="rt-now" data-rt-now data-reveal>
            <div class="rt-now-clock">
                <span class="rt-now-tag"><span class="cal-live" data-rt-live></span> <span data-rt-status>Today on campus</span></span>
                <strong data-rt-clock>{{ $ampm($first['start']) }} – {{ $ampm($last['end']) }}</strong>
                <span class="rt-now-meter" aria-hidden="true"><span data-rt-meter></span></span>
            </div>
            @foreach ($rt['classes'] as $ck => $c)
                <div class="rt-now-item">
                    <span class="rt-now-tag rt-now-tag--muted">{{ $c['label'] }} <span data-rt-when></span></span>
                    <strong data-rt-class="{{ $ck }}">Classes run Sunday to Thursday</strong>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="rt section-pad" id="routine" aria-labelledby="rt-title" data-rt data-rt-class-current="xi" data-rt-group="all">
    <div class="container">
        <header class="sec-head sec-head--split" data-reveal>
            <div>
                <span class="eyebrow">Weekly routine</span>
                <h2 class="sec-title" id="rt-title">One week, <em>at a glance</em></h2>
            </div>
            <p class="sec-sub">Three-line cells are parallel classes: each group goes to its own subject at the same time. Filter by group to see your own timetable.</p>
        </header>

        {{-- Bell schedule --}}
        <ol class="rt-bells" aria-label="Bell schedule" data-reveal>
            @foreach ($periods as $p)
                @php $mins = \Illuminate\Support\Carbon::createFromFormat('H:i', $p['start'])->diffInMinutes(\Illuminate\Support\Carbon::createFromFormat('H:i', $p['end'])); @endphp
                <li class="rt-bell {{ ($p['kind'] ?? '') === 'break' ? 'rt-bell--break' : '' }} {{ !empty($p['special']) ? 'rt-bell--special' : '' }}" style="--w: {{ $mins }}" data-rt-bell="{{ $p['key'] }}">
                    <span class="rt-bell-fill" aria-hidden="true"></span>
                    <strong>{{ ($p['kind'] ?? '') === 'break' ? 'Break' : (!empty($p['special']) ? 'Special' : $p['label'] . ' period') }}</strong>
                    <span>{{ $fmt($p['start']) }} – {{ $fmt($p['end']) }}</span>
                </li>
            @endforeach
        </ol>

        {{-- Controls --}}
        <div class="rt-tools" data-reveal>
            <div class="rt-seg" role="tablist" aria-label="Class">
                @foreach ($rt['classes'] as $ck => $c)
                    <button type="button" role="tab" id="rt-tab-{{ $ck }}" aria-controls="rt-panel-{{ $ck }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-rt-class-btn="{{ $ck }}">
                        <strong>{{ $c['label'] }}</strong><small>{{ $c['note'] }}</small>
                    </button>
                @endforeach
            </div>
            <div class="dir-filters rt-groups" role="toolbar" aria-label="Filter by group">
                <button type="button" class="is-active" aria-pressed="true" data-rt-group-btn="all">All groups</button>
                @foreach ($groups as $gk => $g)
                    <button type="button" aria-pressed="false" data-rt-group-btn="{{ $gk }}"><i class="rt-dot rt-dot--{{ $gk }}" aria-hidden="true"></i> {{ $g }}</button>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline btn-sm rt-print" onclick="window.print()"><i class="fa-solid fa-print"></i> Print</button>
        </div>

        @foreach ($rt['classes'] as $ck => $c)
            <div class="rt-panel" id="rt-panel-{{ $ck }}" role="tabpanel" aria-labelledby="rt-tab-{{ $ck }}" data-rt-panel="{{ $ck }}" @unless($loop->first) hidden @endunless>
                <h3 class="rt-print-title">{{ $c['label'] }} <span>{{ $c['note'] }}</span></h3>

                {{-- Desktop: the week as a grid --}}
                <div class="rt-scroll" data-reveal>
                    <table class="rt-grid">
                        <caption class="sr-only">{{ $c['label'] }} weekly class routine</caption>
                        <thead>
                            <tr>
                                <th scope="col" class="rt-corner">Day</th>
                                @foreach ($periods as $p)
                                    @if (($p['kind'] ?? '') === 'break')
                                        <th scope="col" class="rt-break-h"><span class="sr-only">Break</span></th>
                                    @else
                                        <th scope="col" class="{{ !empty($p['special']) ? 'rt-special-h' : '' }}" data-rt-col="{{ $p['key'] }}">
                                            <strong>{{ !empty($p['special']) ? 'Special' : $p['label'] }}</strong>
                                            <span>{{ $fmt($p['start']) }} – {{ $fmt($p['end']) }}</span>
                                        </th>
                                    @endif
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($c['week'] as $dk => $row)
                                <tr data-rt-day="{{ $dk }}">
                                    <th scope="row" class="rt-day"><strong>{{ substr($days[$dk], 0, 3) }}</strong><span>{{ $days[$dk] }}</span><em class="rt-today">Today</em></th>
                                    @foreach ($classPeriods as $i => $p)
                                        @if ($i === 4 && $loop->parent->first)
                                            <td class="rt-break" rowspan="{{ count($c['week']) }}"><span><i class="fa-solid fa-mug-hot"></i> Break · {{ $fmt($periods[4]['start']) }} – {{ $fmt($periods[4]['end']) }}</span></td>
                                        @endif
                                        @php $keys = $row[$i]; @endphp
                                        <td class="rt-cell rt-cell--{{ $kind($keys) }} {{ !empty($p['special']) ? 'rt-cell--special' : '' }}" data-rt-cell="{{ $p['key'] }}">
                                            @foreach ($keys as $k)
                                                @php $s = $subjects[$k]; @endphp
                                                <span class="rt-sub rt-sub--{{ $k }} {{ $gClass($s) }} {{ !empty($s['lab']) ? 'rt-sub--lab' : '' }}" title="{{ $s['name'] }}">
                                                    @if (!empty($s['icon']))<i class="fa-solid {{ $s['icon'] }}" aria-hidden="true"></i>
                                                    @elseif (!empty($s['lab']))<i class="fa-solid fa-flask" aria-hidden="true"></i>
                                                    @else<span class="rt-dots" aria-hidden="true">@foreach ($s['groups'] as $g)<i class="rt-dot rt-dot--{{ $g }}"></i>@endforeach</span>@endif
                                                    <span class="rt-sub-name">{{ $s['short'] ?? $s['name'] }}</span>
                                                    @if (!empty($s['optional']))<small class="rt-tag">Optional</small>@endif
                                                </span>
                                            @endforeach
                                            @if ($e = $emptyFor($keys))<span class="rt-empty {{ $e }}">Not scheduled for this group</span>@endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile: one day at a time --}}
                <div class="rt-agenda">
                    <div class="rt-daytabs" role="tablist" aria-label="Day">
                        @foreach ($days as $dk => $dn)
                            <button type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-rt-day-btn="{{ $dk }}">{{ substr($dn, 0, 3) }}<em class="rt-today">Today</em></button>
                        @endforeach
                    </div>
                    @foreach ($c['week'] as $dk => $row)
                        <ol class="rt-list" data-rt-list="{{ $dk }}" aria-label="{{ $days[$dk] }}" @unless($loop->first) hidden @endunless>
                            @foreach ($classPeriods as $i => $p)
                                @if ($i === 4)
                                    <li class="rt-item rt-item--break" data-rt-cell="br"><span class="rt-item-time">{{ $fmt($periods[4]['start']) }}<small>{{ $fmt($periods[4]['end']) }}</small></span><span class="rt-item-body"><strong><i class="fa-solid fa-mug-hot"></i> Break</strong></span></li>
                                @endif
                                @php $keys = $row[$i]; @endphp
                                <li class="rt-item rt-cell--{{ $kind($keys) }}" data-rt-cell="{{ $p['key'] }}">
                                    <span class="rt-item-time">{{ $fmt($p['start']) }}<small>{{ $fmt($p['end']) }}</small></span>
                                    <span class="rt-item-body">
                                        <small class="rt-item-label">{{ !empty($p['special']) ? 'Special class' : $p['label'] . ' period' }}</small>
                                        @foreach ($keys as $k)
                                            @php $s = $subjects[$k]; @endphp
                                            <span class="rt-sub rt-sub--{{ $k }} {{ $gClass($s) }} {{ !empty($s['lab']) ? 'rt-sub--lab' : '' }}">
                                                @if (!empty($s['icon']))<i class="fa-solid {{ $s['icon'] }}" aria-hidden="true"></i>
                                                @elseif (!empty($s['lab']))<i class="fa-solid fa-flask" aria-hidden="true"></i>
                                                @else<span class="rt-dots" aria-hidden="true">@foreach ($s['groups'] as $g)<i class="rt-dot rt-dot--{{ $g }}"></i>@endforeach</span>@endif
                                                <span class="rt-sub-name">{{ $s['name'] }}</span>
                                                @if (!empty($s['optional']))<small class="rt-tag">Optional</small>@endif
                                            </span>
                                        @endforeach
                                        @if ($e = $emptyFor($keys))<span class="rt-empty {{ $e }}">Not scheduled for this group</span>@endif
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    @endforeach
                </div>
            </div>
        @endforeach

        {{-- Legend + source --}}
        <div class="rt-legend" data-reveal>
            <div class="rt-legend-keys">
                <span><i class="rt-key rt-key--common" aria-hidden="true"></i> Compulsory, whole class</span>
                @foreach ($groups as $gk => $g)
                    <span><i class="rt-dot rt-dot--{{ $gk }}" aria-hidden="true"></i> {{ $g }}</span>
                @endforeach
                <span><i class="fa-solid fa-flask" aria-hidden="true"></i> Science practical</span>
            </div>
            <p class="rt-legend-note">Economics is taken by Business Studies and Humanities; Agriculture is an optional subject open to every group.</p>
        </div>

        <div class="cal-foot" data-reveal>
            <i class="fa-solid fa-circle-info"></i>
            <p>Routine effective from {{ $effective->format('j F Y') }}, issued by the Principal. Any change is announced on the <a href="{{ route('frontend.notice_board') }}">Notice Board</a> and in the <a href="{{ config('landing.app.play_store') }}" target="_blank" rel="noopener">{{ config('landing.app.name') }} app</a>.</p>
        </div>
    </div>
</section>

@include('frontend.partials.next-links', ['set' => 'academics'])
@endsection

@push('scripts')
    <script>window.MCC_ROUTINE = @json($live);</script>
    <script src="{{ $ver('frontend/mcc/js/landing.js') }}" defer></script>
    <script src="{{ $ver('frontend/mcc/js/routine.js') }}" defer></script>
@endpush

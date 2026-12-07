{{--
    Faculty / staff card. @include('frontend.partials.person-card', ['p' => $member])
    The whole card opens the profile (stretched link on the name); the phone number stays separately clickable.
    - No photo yet → elegant initials placeholder.
    - Teachers always link to their profile; staff link only when there is something to show.
--}}
@php
    $isStaff = ($p['group'] ?? 'teacher') === 'staff';
    $photo = $p['photo'] ?? $p['poster'] ?? null;
    $hasPoster = !empty($photo);
    $linkable = !$isStaff || $hasPoster || !empty($p['bio']);
    $href = $linkable ? route($isStaff ? 'frontend.staff_profile' : 'frontend.teacher_profile', $p['slug']) : null;
    $dept = $p['department'] ?? null;
    $icon = $dept ? config('faculty.department_icons.' . $dept, 'fa-user') : ($isStaff ? 'fa-id-badge' : 'fa-chalkboard-user');
    $edu = $p['education'][0] ?? null;
    $phone = $p['phone'] ?? null;
@endphp
<article class="pc {{ $hasPoster ? '' : 'pc--placeholder' }} {{ $href ? '' : 'pc--static' }}" data-reveal>
    <span class="pc-photo">
        @if ($hasPoster)
            @include('frontend.landing.partials._img', ['name' => $photo, 'alt' => $p['name'], 'sizes' => '(max-width: 768px) 90vw, 380px'])
        @else
            @include('frontend.partials.portrait', ['name' => $p['name'], 'class' => 'pc-portrait'])
        @endif
        @if (!empty($p['experience_years']))<span class="pc-exp"><strong>{{ $p['experience_years'] }}+</strong> yrs experience</span>@endif
        @if (!empty($p['alumnus']))<span class="pc-alumni"><i class="fa-solid fa-graduation-cap"></i> MCC alumnus</span>@endif
    </span>
    <span class="pc-body">
        <span class="pc-dept"><i class="fa-solid {{ $icon }}"></i> {{ $dept ?? ($isStaff ? 'Administration' : 'Faculty') }}</span>
        <h3 class="pc-name">
            @if ($href)<a href="{{ $href }}" class="pc-link">{{ $p['name'] }}</a>@else{{ $p['name'] }}@endif
        </h3>
        <span class="pc-role">{{ $p['role'] }}</span>
        @if ($edu)
            <span class="pc-edu"><i class="fa-solid fa-graduation-cap"></i> <span>{{ $edu['degree'] }}@if (!empty($edu['institution']))<small>{{ $edu['institution'] }}</small>@endif</span></span>
        @endif
        <span class="pc-foot">
            @if ($phone)
                <a href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}" class="pc-phone" aria-label="Call {{ $p['name'] }}, {{ $phone }}"><i class="fa-solid fa-phone"></i> {{ $phone }}</a>
            @endif
            @if ($href)<span class="pc-more" aria-hidden="true">Profile <i class="fa-solid fa-arrow-right"></i></span>@endif
        </span>
    </span>
</article>

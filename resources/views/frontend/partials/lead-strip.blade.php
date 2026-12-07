{{-- Principal card under the hero. @include('frontend.partials.lead-strip', ['label' => '...']) --}}
@php $leaders = collect(config('faculty.leadership', [])); @endphp
@if ($leaders->isNotEmpty())
<section class="lead-strip" aria-label="{{ $label }}">
    <div class="container">
        @foreach ($leaders as $l)
            <a href="{{ route($l['route']) }}" class="lead-card" data-reveal>
                @include('frontend.partials.portrait', ['name' => $l['name'], 'image' => $l['poster'] ?? null, 'class' => 'lead-photo', 'sizes' => '160px'])
                <span class="lead-body">
                    <span class="eyebrow eyebrow--plain">{{ $label }}</span>
                    <strong>{{ $l['name'] }}</strong>
                    <span class="lead-role">{{ $l['role'] }}, Maestro Crown School &amp; College</span>
                    @if (!empty($l['quote']))<span class="lead-quote">“{{ $l['quote'] }}”</span>@endif
                    @if (!empty($l['credentials']))
                        <span class="lead-creds">@foreach ($l['credentials'] as $c)<span>{{ $c }}</span>@endforeach</span>
                    @endif
                </span>
                <span class="lead-cta">Read the Principal’s message <i class="fa-solid fa-arrow-right"></i></span>
            </a>
        @endforeach
    </div>
</section>
@endif

{{--
    MCC Media: a carousel of announcement posters, newest first.
    Clicking a poster opens the shared lightbox.
    Data: App\Support\MediaFeed (config today, backend later).
--}}
@php
    $feed = \App\Support\MediaFeed::images();
@endphp
<section class="media section-pad" id="media" aria-labelledby="media-title" data-media>
    <div class="container">
        <header class="sec-head sec-head--split" data-reveal>
            <div>
                <span class="eyebrow">MCC Media</span>
                <h2 class="sec-title" id="media-title">News &amp; <em>announcements</em></h2>
            </div>
            <div class="carousel-nav" aria-label="Carousel controls">
                <button type="button" class="carousel-btn" data-carousel-prev aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" class="carousel-btn" data-carousel-next aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </header>

        <div class="media-track" data-carousel-track data-lightbox-scope="media">
            @foreach ($feed as $item)
                <button type="button" class="poster poster--image"
                        data-lightbox="{{ asset('frontend/mcc/img/' . $item['thumb'] . '.webp') }}"
                        data-caption="{{ $item['title'] }}"
                        aria-label="View announcement: {{ $item['title'] }}">
                    <span class="poster-frame">
                        @include('frontend.landing.partials._img', ['name' => $item['thumb'], 'alt' => $item['title'], 'sizes' => '(max-width: 768px) 62vw, 260px'])
                        <span class="poster-zoom" aria-hidden="true"><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                    </span>
                    <span class="poster-meta">
                        <span class="poster-tag poster-tag--{{ \Illuminate\Support\Str::slug($item['tag']) }}"><i class="fa-solid fa-bullhorn"></i> {{ $item['tag'] }}</span>
                        <span class="poster-title">{{ $item['title'] }}</span>
                    </span>
                </button>
            @endforeach
        </div>
    </div>
</section>

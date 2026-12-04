@extends('layouts.app')

@section('title', 'Shopify Store Portfolio | Shopify Development Projects by Execudea')
@section('meta_description', 'Browse Shopify stores designed and developed by Execudea: custom themes, fast storefronts and conversion-focused e-commerce builds. Visit each live store.')
@section('canonical', url('/shopify-portfolio'))

@push('meta')
<meta property="og:title" content="Shopify Store Portfolio | Execudea">
<meta property="og:description" content="Custom Shopify stores designed and developed by Execudea. Browse the work and visit each live store.">
<meta property="og:url" content="{{ url('/shopify-portfolio') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Execudea">
<meta name="twitter:card" content="summary_large_image">
<meta name="robots" content="index, follow, max-image-preview:large">
@endpush


@push('styles')
<style>
    .sp-hero { position: relative; padding: 9rem 0 4.5rem; overflow: hidden; background: radial-gradient(1200px 500px at 10% -10%, rgba(77,184,179,.18), transparent 60%), radial-gradient(900px 400px at 100% 0%, rgba(149,191,71,.16), transparent 60%), #fff; }
    .sp-badge { display: inline-flex; align-items: center; gap: .6rem; padding: .45rem 1rem .45rem .45rem; border-radius: 9999px; background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 4px 14px -6px rgba(15,23,42,.15); font-size: .85rem; font-weight: 600; color: #0f172a; }
    .sp-badge i { width: 28px; height: 28px; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; background: #95bf47; color: #fff; font-size: .9rem; }
    .sp-h1 { font-size: clamp(2.2rem, 5vw, 3.75rem); line-height: 1.05; color: #0f172a; margin-top: 1.25rem; letter-spacing: -.01em; }
    .sp-h1 span { background: linear-gradient(90deg, #4db8b3, #95bf47); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .sp-lead { color: #64748b; font-size: 1.1rem; line-height: 1.7; max-width: 620px; margin: 1.25rem auto 0; }
    .sp-stats { display: flex; flex-wrap: wrap; justify-content: center; gap: 2.5rem; margin-top: 2.5rem; }
    .sp-stat b { display: block; font-size: 1.9rem; color: #0f172a; line-height: 1; }
    .sp-stat span { font-size: .8rem; color: #64748b; text-transform: uppercase; letter-spacing: .1em; }

    .sp-section { background: linear-gradient(180deg, #fff 0%, #f4fbfb 100%); padding: 2rem 0 6rem; }

    /* Filters */
    .sp-filters { display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem; margin-bottom: 3rem; }
    .sp-filter { padding: .55rem 1.15rem; border-radius: 9999px; font-size: .875rem; font-weight: 600; color: #475569; background: #fff; border: 1px solid #e2e8f0; cursor: pointer; transition: all .3s ease; }
    .sp-filter:hover { border-color: #4db8b3; color: #4db8b3; }
    .sp-filter.is-active { background: #0f172a; border-color: #0f172a; color: #fff; }

    /* Grid & cards */
    .sp-grid { display: grid; grid-template-columns: 1fr; gap: 2rem; }
    @media (min-width: 768px) { .sp-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1200px) { .sp-grid { grid-template-columns: repeat(3, 1fr); } }

    .sp-card { perspective: 1200px; transition: opacity .45s ease, transform .45s ease; }
    .sp-card.is-hidden { display: none; }
    .sp-card.is-leaving { opacity: 0; transform: scale(.94); }
    .sp-card.is-entering { opacity: 0; transform: translateY(16px) scale(.97); }

    .sp-inner { position: relative; border-radius: 1.25rem; background: #fff; border: 1px solid #e8eef3; box-shadow: 0 10px 30px -15px rgba(15,23,42,.2); overflow: hidden; transform-style: preserve-3d; transition: transform .25s ease-out, box-shadow .5s ease; will-change: transform; }
    .sp-card:hover .sp-inner { box-shadow: 0 30px 60px -25px rgba(77,184,179,.5); }

    /* Browser frame thumbnail */
    .sp-browser { position: relative; margin: .9rem .9rem 0; border-radius: .85rem; overflow: hidden; background: #0f172a; }
    .sp-bar { display: flex; align-items: center; gap: .35rem; padding: .55rem .75rem; background: #1e293b; }
    .sp-bar i { width: 9px; height: 9px; border-radius: 9999px; display: block; }
    .sp-bar i:nth-child(1) { background: #ff5f57; } .sp-bar i:nth-child(2) { background: #febc2e; } .sp-bar i:nth-child(3) { background: #28c840; }
    .sp-url { margin-left: .6rem; flex: 1; padding: .15rem .6rem; border-radius: 9999px; background: rgba(255,255,255,.08); color: rgba(255,255,255,.55); font-size: .7rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sp-shot { position: relative; height: 260px; overflow: hidden; }
    .sp-shot img { width: 100%; height: 100%; object-fit: cover; object-position: top center; transition: object-position 4s ease-in-out, transform .8s ease; }
    .sp-card:hover .sp-shot img { object-position: bottom center; }
    .sp-ph { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .5rem; color: rgba(255,255,255,.9); background: linear-gradient(135deg, #4db8b3 0%, #2b7f7b 50%, #95bf47 120%); }
    .sp-ph i { font-size: 3rem; transition: transform .6s cubic-bezier(.2,.8,.2,1); }
    .sp-card:hover .sp-ph i { transform: scale(1.12) rotate(-6deg); }
    .sp-ph span { font-weight: 700; font-size: 1.1rem; }

    /* Overlay with Check Store */
    .sp-overlay { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(15,23,42,.45); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); opacity: 0; transition: opacity .4s ease; }
    .sp-card:hover .sp-overlay, .sp-card:focus-within .sp-overlay { opacity: 1; }
    .sp-check { display: inline-flex; align-items: center; gap: .6rem; padding: .8rem 1.4rem; border-radius: 9999px; background: #fff; color: #0f172a; font-weight: 700; font-size: .9rem; transform: translateY(14px); transition: transform .45s cubic-bezier(.2,.8,.2,1), background .3s, color .3s, gap .3s; }
    .sp-card:hover .sp-check, .sp-check:focus-visible { transform: translateY(0); }
    .sp-check:hover { background: #95bf47; color: #fff; gap: .9rem; }
    @media (hover: none) { .sp-overlay { display: none; } }

    .sp-body { padding: 1.25rem 1.4rem 1.4rem; transform: translateZ(20px); }
    .sp-cat { display: inline-flex; align-items: center; gap: .4rem; font-size: .72rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #4db8b3; }
    .sp-cat::before { content: ""; width: 16px; height: 2px; background: currentColor; border-radius: 2px; }
    .sp-name { font-size: 1.3rem; font-weight: 700; color: #0f172a; margin-top: .4rem; transition: color .3s; }
    .sp-card:hover .sp-name { color: #4db8b3; }
    .sp-sum { color: #64748b; font-size: .92rem; line-height: 1.6; margin-top: .45rem; }
    .sp-tags { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: 1rem; }
    .sp-tag { padding: .25rem .65rem; border-radius: 9999px; background: #f1f5f9; color: #475569; font-size: .72rem; font-weight: 600; }
    .sp-foot { display: flex; align-items: center; justify-content: space-between; margin-top: 1.25rem; padding-top: 1rem; border-top: 1px dashed #e2e8f0; }
    .sp-link { display: inline-flex; align-items: center; gap: .5rem; font-weight: 700; font-size: .9rem; color: #0f172a; transition: gap .3s, color .3s; }
    .sp-link:hover { color: #95bf47; gap: .8rem; }
    .sp-soon { font-size: .8rem; color: #94a3b8; font-weight: 600; }
    .sp-shopify { color: #95bf47; font-size: 1.25rem; }

    /* CTA */
    .sp-cta { position: relative; margin-top: 5rem; border-radius: 1.75rem; padding: 3.5rem 2rem; text-align: center; overflow: hidden; background: #0f172a; color: #fff; }
    .sp-cta::before { content: ""; position: absolute; width: 420px; height: 420px; border-radius: 9999px; background: #95bf47; filter: blur(120px); opacity: .25; top: -200px; right: -100px; }
    .sp-cta::after { content: ""; position: absolute; width: 380px; height: 380px; border-radius: 9999px; background: #4db8b3; filter: blur(120px); opacity: .3; bottom: -200px; left: -100px; }
    .sp-cta > * { position: relative; z-index: 1; }
    .sp-cta-btn { display: inline-flex; align-items: center; gap: .7rem; margin-top: 1.75rem; padding: 1rem 1.9rem; border-radius: 9999px; background: #95bf47; color: #fff; font-weight: 700; transition: gap .3s, background .3s, transform .3s; }
    .sp-cta-btn:hover { gap: 1rem; background: #4db8b3; transform: translateY(-2px); }

    @media (max-width: 767px) { .sp-hero { padding: 7.5rem 0 3rem; } .sp-shot { height: 220px; } }
    @media (prefers-reduced-motion: reduce) {
        .sp-shot img, .sp-inner, .sp-card, .sp-check { transition: none !important; }
        .sp-card:hover .sp-shot img { object-position: top center; }
    }
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="sp-hero">
    <div class="container mx-auto md:px-10 px-4 text-center">
        <span class="sp-badge" data-aos="fade-up" data-aos-duration="600"><i class="fab fa-shopify"></i> Shopify Portfolio</span>
        <h1 class="sp-h1 font-futura-bold" data-aos="fade-up" data-aos-duration="800">
            Shopify stores built<br><span>to sell, not just look good</span>
        </h1>
        <p class="sp-lead" data-aos="fade-up" data-aos-duration="1000">
            A selection of Shopify stores we've designed, customised and launched. Hover a store to preview it, then check the live store.
        </p>
        @if($stores->isNotEmpty())
        <div class="sp-stats" data-aos="fade-up" data-aos-duration="1200">
            <div class="sp-stat"><b>{{ $stores->count() }}+</b><span>Stores launched</span></div>
            <div class="sp-stat"><b>{{ $categories->count() }}</b><span>Industries</span></div>
            <div class="sp-stat"><b>2.0</b><span>Online Store themes</span></div>
        </div>
        @endif
    </div>
</section>

<!-- Portfolio -->
<section class="sp-section" id="stores">
    <div class="container mx-auto md:px-10 px-4">
        @if($categories->count() > 1)
        <div class="sp-filters" role="toolbar" aria-label="Filter stores by industry">
            <button type="button" class="sp-filter is-active" data-filter="all" aria-pressed="true">All stores</button>
            @foreach($categories as $category)
                <button type="button" class="sp-filter" data-filter="{{ \Illuminate\Support\Str::slug($category) }}" aria-pressed="false">{{ $category }}</button>
            @endforeach
        </div>
        @endif

        @if($stores->isEmpty())
        <div style="text-align:center;padding:4rem 1rem;border:1px dashed #cbd5e1;border-radius:1.5rem;background:rgba(255,255,255,.6)">
            <i class="fab fa-shopify" style="font-size:3rem;color:#cbd5e1"></i>
            <h2 style="font-size:1.25rem;font-weight:600;color:#475569;margin-top:1rem">New stores coming soon</h2>
            <p style="color:#94a3b8;margin-top:.25rem">We're adding our latest Shopify builds here.</p>
        </div>
        @endif

        <div class="sp-grid">
            @foreach($stores as $i => $store)
                @php
                    $host = $store->url ? parse_url($store->url, PHP_URL_HOST) : \Illuminate\Support\Str::slug($store->name) . '.myshopify.com';
                @endphp
                <article class="sp-card" data-category="{{ \Illuminate\Support\Str::slug($store->category) }}"
                         data-aos="fade-up" data-aos-duration="700" data-aos-delay="{{ ($i % 3) * 120 }}">
                    <div class="sp-inner">
                        <div class="sp-browser">
                            <div class="sp-bar" aria-hidden="true"><i></i><i></i><i></i><span class="sp-url">{{ $host }}</span></div>
                            <div class="sp-shot">
                                @if($store->thumbnail_url)
                                    <img src="{{ $store->thumbnail_url }}" alt="{{ $store->name }} Shopify store homepage" loading="lazy">
                                @else
                                    <div class="sp-ph"><i class="fab fa-shopify"></i><span>{{ $store->name }}</span></div>
                                @endif

                                @if($store->url)
                                    <div class="sp-overlay">
                                        <a href="{{ $store->url }}" target="_blank" rel="noopener" class="sp-check">
                                            <i class="fas fa-store"></i> Check Store <i class="fas fa-arrow-up-right-from-square"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="sp-body">
                            <span class="sp-cat">{{ $store->category }}</span>
                            <h2 class="sp-name">{{ $store->name }}</h2>
                            @if($store->summary)<p class="sp-sum">{{ $store->summary }}</p>@endif
                            <div class="sp-tags">
                                @foreach($store->tags ?? [] as $tag)
                                    <span class="sp-tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="sp-foot">
                                @if($store->url)
                                    <a href="{{ $store->url }}" target="_blank" rel="noopener" class="sp-link"
                                       aria-label="Check {{ $store->name }} live store (opens in a new tab)">
                                        Check Store <i class="fas fa-arrow-right"></i>
                                    </a>
                                @else
                                    <span class="sp-soon">Live link coming soon</span>
                                @endif
                                <i class="fab fa-shopify sp-shopify" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="sp-cta" data-aos="fade-up">
            <h2 class="font-futura-bold" style="font-size:clamp(1.75rem,3.5vw,2.25rem);font-weight:700">Ready to launch your Shopify store?</h2>
            <p style="color:rgba(255,255,255,.7);margin:.75rem auto 0;max-width:36rem">From theme customisation to full custom builds, apps and migrations, we'll get your store selling.</p>
            <a href="{{ route('contact') }}" class="sp-cta-btn">Start your store <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    var cards = Array.prototype.slice.call(document.querySelectorAll('.sp-card'));
    var buttons = document.querySelectorAll('.sp-filter');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Filter with a short fade-out / fade-in transition
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var filter = btn.getAttribute('data-filter');
            buttons.forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });

            cards.forEach(function (card) { if (!card.classList.contains('is-hidden')) card.classList.add('is-leaving'); });

            setTimeout(function () {
                cards.forEach(function (card) {
                    var show = filter === 'all' || card.getAttribute('data-category') === filter;
                    card.classList.remove('is-leaving');
                    card.classList.toggle('is-hidden', !show);
                    if (show) {
                        card.classList.add('is-entering');
                        requestAnimationFrame(function () {
                            requestAnimationFrame(function () { card.classList.remove('is-entering'); });
                        });
                    }
                });
            }, reduceMotion ? 0 : 300);
        });
    });

    // Subtle 3D tilt following the pointer
    if (reduceMotion || !window.matchMedia('(hover: hover)').matches) return;
    cards.forEach(function (card) {
        var inner = card.querySelector('.sp-inner');
        card.addEventListener('mousemove', function (e) {
            var r = card.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            inner.style.transform = 'rotateX(' + (-y * 6) + 'deg) rotateY(' + (x * 6) + 'deg) translateY(-6px)';
        });
        card.addEventListener('mouseleave', function () { inner.style.transform = ''; });
    });
})();
</script>
@endpush

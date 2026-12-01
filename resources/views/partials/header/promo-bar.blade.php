{{-- Site-wide scrolling promo banner. Data comes from the view composer in AppServiceProvider. --}}
@if ($announcements->isNotEmpty() || $promoProducts->isNotEmpty())
    @php
        $items = $announcements->map(fn ($a) => ['type' => 'message', 'model' => $a])
            ->concat($promoProducts->map(fn ($p) => ['type' => 'product', 'model' => $p]));
    @endphp

    {{-- Two fixed bars (top and bottom of the screen) with the same content.
         The bottom one is hidden from screen readers and keyboard: the top one already announces it. --}}
    @foreach (['top', 'bottom'] as $position)
        @php $hidden = $position === 'bottom'; @endphp
        <div class="promo-bar promo-bar--{{ $position }}"
             @if ($hidden) aria-hidden="true" @else role="region" aria-label="Promotions" @endif>
            <div class="promo-bar__track">
                {{-- The list is rendered twice so the loop scrolls without a gap; the copy is hidden from screen readers. --}}
                @foreach ([false, true] as $isCopy)
                    <ul class="promo-bar__list" @if ($isCopy && ! $hidden) aria-hidden="true" @endif>
                        @foreach ($items as $item)
                            <li class="promo-bar__item">
                                @if ($item['type'] === 'message')
                                    <i class="fa-solid fa-bullhorn"></i>
                                    <span>{{ $item['model']->message }}</span>
                                @else
                                    @php $product = $item['model']; @endphp
                                    <a href="{{ route('shop', ['q' => $product->name]) }}" @if ($isCopy || $hidden) tabindex="-1" @endif>
                                        <i class="fa-solid fa-tag"></i>
                                        <strong>{{ $product->name }}</strong>
                                        <del>{{ number_format((float) $product->price, 0, ',', ' ') }}</del>
                                        <span class="promo-bar__price">{{ number_format($product->promo_price, 0, ',', ' ') }} FCFA</span>
                                        <span class="promo-bar__badge">-{{ $product->discountPercent() }}%</span>
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
    @endforeach

    @once
        <style>
            :root {
                --promo-bar-height: 38px;
                /* Shades derived from the theme purple, plus a warm gold accent. */
                --promo-dark: color-mix(in srgb, var(--theme-color) 60%, #000);
                --promo-pink: color-mix(in srgb, var(--theme-color) 65%, #ff4fa3);
                --promo-gold: #ffd27a;
                --promo-gold-deep: #f2a74b;
            }

            .promo-bar {
                position: fixed;
                left: 0;
                right: 0;
                z-index: 9999;
                height: var(--promo-bar-height);
                overflow: hidden;
                background-color: var(--theme-color);
                background-image: linear-gradient(90deg,
                    var(--promo-dark), var(--theme-color), var(--promo-pink),
                    var(--theme-color), var(--promo-dark));
                background-size: 200% 100%;
                animation: promo-bar-glow 12s ease-in-out infinite alternate;
                color: #fff;
                text-shadow: 0 1px 2px rgba(0, 0, 0, .25);
                font-size: 14px;
                line-height: calc(var(--promo-bar-height) - 2px); /* minus the gold border */
                white-space: nowrap;
            }
            .promo-bar--top {
                top: 0;
                border-bottom: 2px solid var(--promo-gold);
                box-shadow: 0 4px 14px rgba(0, 0, 0, .2);
            }
            .promo-bar--bottom {
                bottom: 0;
                border-top: 2px solid var(--promo-gold);
                box-shadow: 0 -4px 14px rgba(0, 0, 0, .2);
            }
            .promo-bar__track {
                display: flex;
                width: max-content;
                animation: promo-bar-scroll var(--promo-bar-duration, 40s) linear infinite;
            }
            .promo-bar:hover .promo-bar__track,
            .promo-bar:focus-within .promo-bar__track {
                animation-play-state: paused;
            }
            .promo-bar__list {
                display: flex;
                margin: 0;
                padding: 0;
                list-style: none;
            }
            .promo-bar__item {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 0 32px;
                position: relative;
            }
            .promo-bar__item::after {
                content: "✦";
                position: absolute;
                right: -6px;
                font-size: 11px;
                color: var(--promo-gold);
            }
            .promo-bar__item a {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                color: #fff;
            }
            .promo-bar__item a:hover strong {
                color: var(--promo-gold);
            }
            .promo-bar__item i {
                color: var(--promo-gold);
            }
            .promo-bar__item del {
                opacity: .65;
            }
            .promo-bar__price {
                font-weight: 700;
                color: var(--promo-gold);
            }
            .promo-bar__badge {
                background-image: linear-gradient(135deg, var(--promo-gold), var(--promo-gold-deep));
                color: var(--promo-dark);
                text-shadow: none;
                border-radius: 20px;
                padding: 0 8px;
                line-height: 20px;
                font-size: 12px;
                font-weight: 700;
                box-shadow: 0 0 0 0 rgba(255, 210, 122, .7);
                animation: promo-bar-pulse 2.4s ease-out infinite;
            }
            @keyframes promo-bar-scroll {
                from { transform: translateX(0); }
                to { transform: translateX(-50%); }
            }
            @keyframes promo-bar-glow {
                from { background-position: 0% 50%; }
                to { background-position: 100% 50%; }
            }
            @keyframes promo-bar-pulse {
                0% { box-shadow: 0 0 0 0 rgba(255, 210, 122, .7); }
                70%, 100% { box-shadow: 0 0 0 6px rgba(255, 210, 122, 0); }
            }
            @media (prefers-reduced-motion: reduce) {
                .promo-bar { overflow-x: auto; animation: none; }
                .promo-bar__badge { animation: none; }
                .promo-bar__track { animation: none; }
                .promo-bar__list[aria-hidden="true"] { display: none; }
            }

            /* Top bar: push the header, the sticky menu and the first section below it. */
            body:has(.promo-bar--top) .th-header.header-absolute,
            body:has(.promo-bar--top) .th-header .sticky-wrapper.sticky {
                top: var(--promo-bar-height);
            }
            body:has(.promo-bar--top) .breadcumb-wrapper,
            body:has(.promo-bar--top) .th-hero-wrapper {
                border-top: var(--promo-bar-height) solid transparent;
            }

            /* Bottom bar: keep the end of the footer and the "back to top" button above it. */
            body:has(.promo-bar--bottom) {
                /* Read by other fixed elements (e.g. the shop's floating cart button). */
                --promo-bar-offset: var(--promo-bar-height);
                padding-bottom: var(--promo-bar-height);
            }
            body:has(.promo-bar--bottom) .scroll-top {
                bottom: calc(30px + var(--promo-bar-offset));
            }
        </style>
    @endonce

    @php
        // Same reading speed whatever the number of items (~6s per item, 20s minimum).
        $duration = max(20, $items->count() * 6);
    @endphp
    <style>.promo-bar { --promo-bar-duration: {{ $duration }}s; }</style>
@endif

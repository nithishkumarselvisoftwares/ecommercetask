@props(['images'])

@if($images->isNotEmpty())
<section id="homeCarousel" class="group relative w-full overflow-hidden bg-transparent" aria-roledescription="carousel" aria-label="Featured collections">
    <div class="relative aspect-video w-full sm:aspect-[24/10] lg:aspect-[28/10]">
        @foreach($images as $image)
            <div class="home-carousel-slide absolute inset-0 transition-[opacity,transform] duration-[900ms] ease-[cubic-bezier(0.16,1,0.3,1)] {{ $loop->first ? 'z-10 scale-100 opacity-100' : 'pointer-events-none scale-[1.035] opacity-0' }}" data-index="{{ $loop->index }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                @if(($image['type'] ?? 'image') === 'video')
                    <video class="home-carousel-video h-full w-full object-contain" muted autoplay playsinline preload="{{ $loop->first ? 'auto' : 'metadata' }}" aria-label="{{ $image['alt'] }}">
                        <source src="{{ $image['url'] }}" type="video/mp4">
                    </video>
                @else
                    <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" class="h-full w-full object-contain" width="1672" height="941" {{ $loop->first ? 'fetchpriority=high' : 'loading=lazy' }}>
                @endif
            </div>
        @endforeach
    </div>

    @if($images->count() > 1)
        <button type="button" data-carousel-previous class="absolute left-3 top-1/2 z-20 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/40 bg-slate-950/45 text-white opacity-90 shadow-xl backdrop-blur transition hover:scale-105 hover:bg-slate-950/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-6 sm:h-12 sm:w-12" aria-label="Previous banner">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" /></svg>
        </button>
        <button type="button" data-carousel-next class="absolute right-3 top-1/2 z-20 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/40 bg-slate-950/45 text-white opacity-90 shadow-xl backdrop-blur transition hover:scale-105 hover:bg-slate-950/70 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-6 sm:h-12 sm:w-12" aria-label="Next banner">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" /></svg>
        </button>

        <div class="absolute inset-x-0 bottom-4 z-20 flex justify-center gap-2 sm:bottom-6" role="group" aria-label="Choose banner">
            @foreach($images as $image)
                <button type="button" data-carousel-dot="{{ $loop->index }}" class="h-2.5 rounded-full border border-white/70 transition-all duration-500 {{ $loop->first ? 'w-9 bg-white' : 'w-2.5 bg-white/35 hover:bg-white/70' }}" aria-label="Show banner {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
    @endif
</section>

@if($images->count() > 1)
<script>
    $(function () {
        const carousel = document.getElementById('homeCarousel');
        if (!carousel) return;

        const slides = Array.from(carousel.querySelectorAll('.home-carousel-slide'));
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let activeIndex = 0;
        let timer = null;
        let touchStartX = null;

        function showSlide(nextIndex) {
            const normalizedIndex = (nextIndex + slides.length) % slides.length;
            slides.forEach(function (slide, index) {
                const active = index === normalizedIndex;
                const video = slide.querySelector('video');
                slide.classList.toggle('z-10', active);
                slide.classList.toggle('opacity-100', active);
                slide.classList.toggle('scale-100', active);
                slide.classList.toggle('pointer-events-none', !active);
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('scale-[1.035]', !active);
                slide.setAttribute('aria-hidden', String(!active));

                if (video) {
                    if (active) {
                        video.currentTime = 0;
                        video.play().catch(() => {});
                    } else {
                        video.pause();
                        video.currentTime = 0;
                    }
                }
            });

            dots.forEach(function (dot, index) {
                const active = index === normalizedIndex;
                dot.classList.toggle('w-9', active);
                dot.classList.toggle('bg-white', active);
                dot.classList.toggle('w-2.5', !active);
                dot.classList.toggle('bg-white/35', !active);
                dot.setAttribute('aria-current', String(active));
            });

            activeIndex = normalizedIndex;
            startAutoplay();
        }

        function stopAutoplay() {
            if (timer) window.clearTimeout(timer);
            timer = null;
        }

        function startAutoplay() {
            stopAutoplay();
            if (document.hidden || slides[activeIndex].querySelector('video')) return;
            if (!reducedMotion) {
                timer = window.setTimeout(() => showSlide(activeIndex + 1), 4800);
            }
        }

        carousel.querySelector('[data-carousel-previous]').addEventListener('click', function () {
            showSlide(activeIndex - 1);
        });
        carousel.querySelector('[data-carousel-next]').addEventListener('click', function () {
            showSlide(activeIndex + 1);
        });
        dots.forEach(dot => dot.addEventListener('click', function () {
            showSlide(Number(this.dataset.carouselDot));
        }));

        carousel.querySelectorAll('.home-carousel-video').forEach(function (video) {
            video.addEventListener('ended', () => showSlide(activeIndex + 1));
        });
        carousel.addEventListener('touchstart', event => { touchStartX = event.changedTouches[0].clientX; }, { passive: true });
        carousel.addEventListener('touchend', function (event) {
            if (touchStartX === null) return;
            const distance = event.changedTouches[0].clientX - touchStartX;
            if (Math.abs(distance) > 45) showSlide(activeIndex + (distance < 0 ? 1 : -1));
            touchStartX = null;
        }, { passive: true });
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopAutoplay();
                slides[activeIndex].querySelector('video')?.pause();
                return;
            }

            const video = slides[activeIndex].querySelector('video');
            if (video) video.play().catch(() => {}); else startAutoplay();
        });

        const initialVideo = slides[activeIndex].querySelector('video');
        if (initialVideo) initialVideo.play().catch(() => {}); else startAutoplay();
    });
</script>
@endif
@endif

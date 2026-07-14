<div id="brandSplash" class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/95 backdrop-blur-sm">
    <div class="brand-splash-stage flex flex-col items-center gap-5">
        <div class="brand-splash-orbit" aria-hidden="true">
            <span class="brand-splash-ring brand-splash-ring-one"></span>
            <span class="brand-splash-ring brand-splash-ring-two"></span>
            <span class="brand-splash-ring brand-splash-ring-three"></span>
            <img src="{{ asset('brand/bluriz-logo.svg') }}" alt="" class="brand-splash-logo drop-shadow-2xl">
        </div>
        <div class="text-center">
            <p class="text-sm font-bold uppercase tracking-[0.4em] text-sky-700">Bluriz Commerce</p>
            <p class="mt-2 text-sm text-slate-500">Loading your store experience...</p>
        </div>
    </div>
</div>

<style>
    #brandSplash {
        perspective: 1200px;
        transform-style: preserve-3d;
        will-change: opacity, backdrop-filter;
    }

    .brand-splash-stage {
        animation: brand-splash-arrive 650ms cubic-bezier(0.16, 1, 0.3, 1) both;
        backface-visibility: hidden;
        transform-style: preserve-3d;
        will-change: transform, opacity, filter;
    }

    .brand-splash-orbit {
        position: relative;
        width: 11rem;
        height: 11rem;
        display: grid;
        place-items: center;
        perspective: 900px;
        transform-style: preserve-3d;
    }

    .brand-splash-logo {
        width: 7rem;
        height: 7rem;
        position: relative;
        z-index: 3;
        border-radius: 1.75rem;
        animation: brand-logo-breathe 1.2s ease-in-out infinite alternate;
    }

    .brand-splash-ring {
        position: absolute;
        inset: 0;
        border-radius: 9999px;
        border: 3px solid transparent;
        transform-style: preserve-3d;
        will-change: transform;
    }

    .brand-splash-ring-one {
        border-top-color: #0284c7;
        border-right-color: #22d3ee;
        box-shadow: 0 0 22px rgb(14 165 233 / 0.32), inset 0 0 18px rgb(34 211 238 / 0.12);
        animation: brand-ring-one 1.15s linear infinite;
    }

    .brand-splash-ring-two {
        inset: 0.7rem;
        border-width: 2px;
        border-right-color: #0f4c81;
        border-bottom-color: #38d3c8;
        animation: brand-ring-two 1.7s linear infinite reverse;
    }

    .brand-splash-ring-three {
        inset: 1.35rem;
        border-width: 1px;
        border-top-color: rgb(14 165 233 / 0.7);
        border-left-color: rgb(56 211 200 / 0.7);
        animation: brand-ring-three 2.1s linear infinite;
    }

    @keyframes brand-ring-one {
        from { transform: rotateZ(0) rotateX(58deg) rotateY(12deg); }
        to { transform: rotateZ(360deg) rotateX(58deg) rotateY(12deg); }
    }

    @keyframes brand-ring-two {
        from { transform: rotateZ(0) rotateY(68deg) rotateX(8deg); }
        to { transform: rotateZ(360deg) rotateY(68deg) rotateX(8deg); }
    }

    @keyframes brand-ring-three {
        from { transform: rotateZ(0) rotateX(72deg) rotateY(-22deg); }
        to { transform: rotateZ(-360deg) rotateX(72deg) rotateY(-22deg); }
    }

    @keyframes brand-logo-breathe {
        from { transform: translateZ(18px) scale(0.96); }
        to { transform: translateZ(42px) scale(1.04); }
    }

    @keyframes brand-splash-arrive {
        from {
            opacity: 0;
            transform: translate3d(0, 22px, -180px) rotateX(-7deg) scale(0.82);
            filter: blur(8px);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0) rotateX(0) scale(1);
            filter: blur(0);
        }
    }

    #brandSplash.is-hidden {
        animation: brand-splash-backdrop-out 1000ms cubic-bezier(0.76, 0, 0.24, 1) forwards;
        pointer-events: none;
    }

    #brandSplash.is-hidden .brand-splash-stage {
        animation: brand-splash-zoom-out 1000ms cubic-bezier(0.76, 0, 0.24, 1) forwards;
    }

    @keyframes brand-splash-zoom-out {
        0% {
            opacity: 1;
            transform: translate3d(0, 0, 0) rotateX(0) rotateZ(0) scale(1);
            filter: blur(0);
        }
        35% {
            opacity: 1;
            transform: translate3d(0, -6px, 120px) rotateX(3deg) rotateZ(-0.8deg) scale(1.15);
            filter: blur(0);
        }
        100% {
            opacity: 0;
            transform: translate3d(0, 20px, -1400px) rotateX(-24deg) rotateZ(2.5deg) scale(0.08);
            filter: blur(18px);
        }
    }

    @keyframes brand-splash-backdrop-out {
        0%, 45% { opacity: 1; }
        100% { opacity: 0; visibility: hidden; }
    }

    @media (prefers-reduced-motion: reduce) {
        .brand-splash-stage {
            animation: none;
        }

        .brand-splash-ring,
        .brand-splash-logo {
            animation: none;
        }

        #brandSplash.is-hidden,
        #brandSplash.is-hidden .brand-splash-stage {
            animation: brand-splash-reduced-out 180ms ease-out forwards;
        }

        @keyframes brand-splash-reduced-out {
            to { opacity: 0; visibility: hidden; }
        }
    }
</style>

<script>
    window.addEventListener('load', function () {
        setTimeout(function () {
            const splash = document.getElementById('brandSplash');
            if (splash) {
                splash.classList.add('is-hidden');
                splash.addEventListener('animationend', function removeSplash(event) {
                    if (event.target === splash) {
                        splash.removeEventListener('animationend', removeSplash);
                        splash.remove();
                    }
                });
            }
        }, 900);
    });
</script>

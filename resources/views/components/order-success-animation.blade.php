@props(['orderNumber'])

<div id="orderSuccessOverlay" class="order-success-overlay fixed inset-0 z-[9998] grid place-items-center overflow-hidden bg-slate-950/95 px-4" role="dialog" aria-modal="true" aria-labelledby="orderSuccessTitle">
    <div class="order-success-particles" aria-hidden="true">
        @for($particle = 0; $particle < 18; $particle++)
            <span style="--particle:{{ $particle }}"></span>
        @endfor
    </div>
    <div class="order-success-card relative z-10 max-w-lg text-center text-white">
        <div class="order-success-rings mx-auto grid h-44 w-44 place-items-center rounded-full">
            <div class="order-success-check grid h-28 w-28 place-items-center rounded-full bg-white shadow-2xl shadow-cyan-400/30">
                <svg class="h-16 w-16 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path class="order-success-check-path" stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/></svg>
            </div>
        </div>
        <p class="mt-8 text-sm font-bold uppercase tracking-[0.35em] text-cyan-300">Order confirmed</p>
        <h2 id="orderSuccessTitle" class="mt-3 text-4xl font-black sm:text-5xl">Thank you for your order</h2>
        <p class="mt-4 text-base text-slate-300">Your order <strong class="text-white">{{ $orderNumber }}</strong> was placed successfully.</p>
        <button id="closeOrderSuccess" type="button" class="mt-8 rounded-2xl bg-white px-6 py-3 font-bold text-slate-900 transition hover:bg-cyan-50">View order details</button>
    </div>
</div>

<style>
    .order-success-overlay { opacity:0; pointer-events:none; perspective:1200px; }
    .order-success-overlay.is-active { animation:order-overlay-in .45s ease-out forwards; pointer-events:auto; }
    .order-success-overlay.is-leaving { animation:order-overlay-out .5s ease-in forwards; }
    .order-success-card { opacity:0; transform:translate3d(0,30px,-180px) scale(.8); }
    .order-success-overlay.is-active .order-success-card { animation:order-card-in .8s cubic-bezier(.16,1,.3,1) .12s forwards; }
    .order-success-rings { background:conic-gradient(from 0deg,#22d3ee,#10b981,#0ea5e9,#22d3ee); animation:order-ring-spin 2.4s linear infinite; box-shadow:0 0 70px rgb(34 211 238 / .35); }
    .order-success-check { animation:order-check-pop .7s cubic-bezier(.34,1.56,.64,1) .45s both; }
    .order-success-check-path { stroke-dasharray:24; stroke-dashoffset:24; animation:order-check-draw .55s ease-out .85s forwards; }
    .order-success-particles span { --angle:calc(var(--particle) * 20deg); position:absolute; left:50%; top:50%; width:8px; height:22px; border-radius:99px; background:hsl(calc(175 + var(--particle) * 5) 80% 58%); opacity:0; transform:rotate(var(--angle)) translateY(-70px); }
    .order-success-overlay.is-active .order-success-particles span { animation:order-particle-burst 1.5s ease-out calc(.3s + var(--particle) * 18ms) forwards; }
    @keyframes order-overlay-in { to { opacity:1; } }
    @keyframes order-overlay-out { to { opacity:0; visibility:hidden; transform:scale(1.08); } }
    @keyframes order-card-in { to { opacity:1; transform:translate3d(0,0,0) scale(1); } }
    @keyframes order-ring-spin { to { transform:rotate(360deg); } }
    @keyframes order-check-pop { from { transform:scale(0); } to { transform:scale(1); } }
    @keyframes order-check-draw { to { stroke-dashoffset:0; } }
    @keyframes order-particle-burst { 0% { opacity:1; } 100% { opacity:0; transform:rotate(var(--angle)) translateY(-330px) rotate(180deg); } }
    @media (prefers-reduced-motion:reduce) { .order-success-overlay.is-active,.order-success-overlay.is-leaving,.order-success-overlay.is-active .order-success-card,.order-success-rings,.order-success-check,.order-success-check-path,.order-success-overlay.is-active .order-success-particles span { animation-duration:.01ms; animation-iteration-count:1; animation-delay:0ms; } }
</style>

<script>
    (function () {
        const overlay = document.getElementById('orderSuccessOverlay');
        const closeButton = document.getElementById('closeOrderSuccess');
        if (!overlay) return;

        let closeTimer;
        const close = function () {
            window.clearTimeout(closeTimer);
            overlay.classList.remove('is-active');
            overlay.classList.add('is-leaving');
            window.setTimeout(() => overlay.remove(), 520);
        };
        const start = function () {
            overlay.classList.add('is-active');
            closeTimer = window.setTimeout(close, 3200);
        };
        const splash = document.getElementById('brandSplash');

        closeButton?.addEventListener('click', close);
        document.addEventListener('keydown', (event) => event.key === 'Escape' && close());
        if (splash) {
            const observer = new MutationObserver(() => {
                if (!document.body.contains(splash)) {
                    observer.disconnect();
                    start();
                }
            });
            observer.observe(document.body, { childList:true, subtree:true });
        } else {
            start();
        }
    })();
</script>

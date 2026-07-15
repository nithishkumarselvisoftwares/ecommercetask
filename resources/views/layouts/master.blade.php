<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('brand/favicon.svg') }}">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <x-splash-screen />

    @auth
        @if(! auth()->user()->isSuperAdmin())
            <div class="fixed bottom-6 right-6 z-40 flex flex-col items-end gap-3">
                <button id="openCustomerAssistant" type="button" class="group flex items-center gap-3 rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow-2xl shadow-slate-900/25 transition hover:-translate-y-1">
                    <x-brand-logo class="h-10 w-10 rounded-full bg-white object-contain p-1" />
                    <span>Help bot</span>
                </button>
            </div>

            <div id="customerAssistantPanel" class="fixed inset-0 z-[100] hidden" aria-hidden="true">
                <button id="customerAssistantBackdrop" type="button" class="absolute inset-0 h-full w-full cursor-default bg-slate-950/60 backdrop-blur-sm" aria-label="Close help bot"></button>
                <section role="dialog" aria-modal="true" aria-labelledby="customerAssistantTitle" class="absolute inset-x-3 bottom-3 flex max-h-[calc(100dvh-1.5rem)] flex-col overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-2xl shadow-slate-950/30 sm:inset-x-auto sm:bottom-6 sm:right-6 sm:w-full sm:max-w-md">
                    <div class="flex items-center justify-between border-b border-slate-200 bg-gradient-to-r from-sky-50 to-emerald-50 px-5 py-4">
                        <div class="flex items-center gap-3">
                            <x-brand-logo class="h-11 w-11 rounded-2xl bg-white object-contain shadow-sm" />
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.3em] text-sky-700">Bluriz guide</p>
                                <p id="customerAssistantTitle" class="text-sm font-semibold text-slate-900">Help bot and chat</p>
                            </div>
                        </div>
                        <button id="closeCustomerAssistant" type="button" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-slate-600 shadow-sm transition hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500" aria-label="Close help bot" title="Close">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
                        </button>
                    </div>
                    <div class="space-y-4 overflow-y-auto overscroll-contain p-4 sm:p-5">
                        <p class="text-sm leading-6 text-slate-600">Ask anything about browsing, cart, orders, checkout, or product search. I can also highlight the main areas for you.</p>
                        <div id="assistantMessages" class="max-h-72 space-y-3 overflow-y-auto rounded-2xl bg-slate-50 p-3"></div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="assistant-chip rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700">How do I buy?</button>
                            <button type="button" class="assistant-chip rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700">Where is cart?</button>
                            <button type="button" class="assistant-chip rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700">Search products</button>
                            <button type="button" class="assistant-chip rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700">Track order</button>
                            <button type="button" class="assistant-chip rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700">How do I cancel an order?</button>
                            <button type="button" class="assistant-chip rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700">Manage addresses</button>
                        </div>
                        <div class="grid gap-3">
                            <button type="button" class="assistant-step rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-800" data-target="#products">Browse latest products</button>
                            <button type="button" class="assistant-step rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-800" data-target="search">Search products</button>
                            <button type="button" class="assistant-step rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-800" data-target="#navCartLink">Open cart</button>
                            <button type="button" class="assistant-step rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-left text-sm font-semibold text-slate-800" data-target="#navOrdersLink">Track orders</button>
                        </div>
                        <div id="assistantCaption" class="rounded-2xl border border-sky-100 bg-sky-50 p-4 text-sm leading-6 text-sky-900">Use the buttons above to explore the main areas of the store.</div>
                        <form id="assistantChatForm" class="flex gap-2">
                            <input id="assistantChatInput" type="text" placeholder="Type a question..." class="min-w-0 flex-1 rounded-2xl border border-slate-300 px-4 py-3 outline-none focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                            <button class="rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white">Send</button>
                        </form>
                    </div>
                </section>
            </div>
        @endif
        <nav class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 shadow-sm backdrop-blur" aria-label="Main navigation">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ config('app.name') }} home">
                    <x-brand-logo class="h-11 w-11 rounded-xl bg-white object-contain shadow-md shadow-sky-600/10" />
                    <span class="text-lg font-bold tracking-tight text-slate-900">{{ config('app.name') }}</span>
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('home') }}" class="rounded-xl bg-sky-50 px-4 py-2 text-sm font-semibold text-sky-700">Home</a>
                    @unless(auth()->user()->isSuperAdmin())
                        <button id="navSearchLauncher" type="button" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-slate-700 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700" aria-label="Open search">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-3.5-3.5"></path>
                            </svg>
                        </button>
                    @endunless
                    <a href="{{ route('products.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Products</a>
                    @unless(auth()->user()->isSuperAdmin())
                        <a id="navOrdersLink" href="{{ route('orders.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">My orders</a>
                        <a id="navCartLink" href="{{ route('cart.index') }}" class="rounded-xl px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Cart</a>
                    @endunless
                </div>

                <div class="hidden items-center gap-4 md:flex">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="max-w-48 truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">Logout</button>
                    </form>
                </div>

                <button id="mobileMenuButton" type="button" class="rounded-xl border border-slate-300 p-2 text-slate-700 md:hidden" aria-controls="mobileMenu" aria-expanded="false">
                    <span class="sr-only">Open navigation menu</span>
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="mobileMenu" class="hidden border-t border-slate-200 bg-white px-4 py-4 md:hidden">
                <div class="space-y-1">
                    <a href="{{ route('home') }}" class="block rounded-xl bg-sky-50 px-4 py-3 text-sm font-semibold text-sky-700">Home</a>
                    <a href="{{ route('products.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100">Products</a>
                    @unless(auth()->user()->isSuperAdmin())
                        <a href="{{ route('orders.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100">My orders</a>
                        <a href="{{ route('cart.index') }}" class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100">Cart</a>
                    @endunless
                </div>
                <div class="mt-4 border-t border-slate-200 pt-4">
                    <p class="px-4 text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="px-4 text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    <form method="POST" action="{{ route('logout') }}" class="mt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700">Logout</button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    @if (session('success'))
        <div class="mx-auto mt-4 max-w-7xl rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="mx-auto mt-4 max-w-7xl rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-700">{{ session('warning') }}</div>
    @endif
    @if (session('errors')?->has('authorization'))
        <div class="mx-auto mt-4 max-w-7xl rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">{{ session('errors')->first('authorization') }}</div>
    @endif

    @auth
        @if(! auth()->user()->isSuperAdmin())
            <div id="searchModal" class="fixed inset-0 z-50 hidden">
                <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
                <div class="relative mx-auto mt-24 w-[calc(100vw-1.5rem)] max-w-xl rounded-[2rem] border border-slate-200 bg-white p-5 shadow-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.3em] text-sky-700">Semantic Search</p>
                            <h2 class="mt-1 text-xl font-bold text-slate-900">Search products</h2>
                        </div>
                        <button id="closeSearchModal" type="button" class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-600 hover:text-slate-900">Close</button>
                    </div>
                    <form method="GET" action="{{ route('products.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row">
                        <div class="search-field group relative flex-1">
                            <input id="semanticSearchInput" name="search" type="search" placeholder=" " class="peer w-full rounded-2xl border border-slate-300 px-4 py-4 outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20">
                            <label for="semanticSearchInput" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-slate-500 transition-all duration-200 peer-focus:top-2 peer-focus:-translate-y-0 peer-focus:text-xs peer-focus:font-semibold peer-focus:text-sky-700 peer-[:not(:placeholder-shown)]:top-2 peer-[:not(:placeholder-shown)]:-translate-y-0 peer-[:not(:placeholder-shown)]:text-xs peer-[:not(:placeholder-shown)]:font-semibold peer-[:not(:placeholder-shown)]:text-sky-700">
                                Search by name, SKU, category...
                            </label>
                        </div>
                        <button class="inline-flex items-center justify-center gap-2 rounded-2xl bg-sky-600 px-5 py-4 font-semibold text-white transition hover:bg-sky-700">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m20 20-3.5-3.5"></path>
                            </svg>
                            Search
                        </button>
                    </form>
                    <p class="mt-3 text-sm text-slate-500">Use natural terms like “summer shoes”, “blue dress”, or a category name.</p>
                </div>
            </div>
        @endif
    @endauth

    @yield('content')

    @stack('scripts')

    @auth
        <script>
            $(function () {
                const isCustomer = @json(! auth()->user()->isSuperAdmin());

                $('#mobileMenuButton').on('click', function () {
                    const menu = $('#mobileMenu');
                    const isOpen = !menu.hasClass('hidden');

                    menu.toggleClass('hidden');
                    $(this).attr('aria-expanded', String(!isOpen));
                });

                $('#mobileMenu a').on('click', function () {
                    $('#mobileMenu').addClass('hidden');
                    $('#mobileMenuButton').attr('aria-expanded', 'false');
                });

                if (isCustomer) {
                    const searchModal = $('#searchModal');
                    const assistantPanel = $('#customerAssistantPanel');
                    const assistantMessages = $('#assistantMessages');
                    const assistantChatForm = $('#assistantChatForm');
                    const assistantChatInput = $('#assistantChatInput');
                    const caption = $('#assistantCaption');
                    const highlightClass = 'ring-4 ring-sky-400 ring-offset-4 ring-offset-white shadow-2xl shadow-sky-200/40';
                    let highlightTimer = null;
                    let assistantTrigger = null;

                    function appendMessage(role, text) {
                        const bubbleClass = role === 'bot'
                            ? 'bg-white text-slate-800 border border-slate-200'
                            : 'bg-sky-600 text-white ml-auto';

                        $('<div>')
                            .addClass(`max-w-[85%] rounded-2xl px-4 py-3 text-sm leading-6 shadow-sm ${bubbleClass}`)
                            .text(text)
                            .appendTo(assistantMessages);
                        assistantMessages.scrollTop(assistantMessages[0].scrollHeight);
                    }

                    const botRoutes = {
                        home: @json(route('home')),
                        products: @json(route('products.index')),
                        orders: @json(route('orders.index')),
                        cart: @json(route('cart.index')),
                        profile: @json(route('profile.show')),
                        addresses: @json(route('profile.addresses.index')),
                        checkout: @json(route('checkout.index')),
                    };

                    const syncStateUrl = @json(route('sync.state'));
                    let syncInFlight = false;

                    function applyLiveState(payload) {
                        if (payload?.account_status) {
                            $('[data-live-account-status]').text(String(payload.account_status).toLowerCase());
                        }

                        (payload?.orders || []).forEach((order) => {
                            const $status = $(`[data-live-order-status-id="${order.id}"]`);
                            if ($status.length) {
                                $status.text(order.status_label || order.status || '');
                            }

                            const $receipt = $(`[data-live-order-receipt-id="${order.id}"]`);
                            if ($receipt.length) {
                                $receipt.toggleClass('hidden', !order.can_view_receipt);
                            }

                            const $cancel = $(`[data-live-order-cancel-id="${order.id}"]`);
                            if ($cancel.length) {
                                $cancel.toggleClass('hidden', !order.can_cancel);
                            }
                        });
                    }

                    function syncLiveState() {
                        if (syncInFlight) return;
                        syncInFlight = true;

                        $.ajax({
                            url: syncStateUrl,
                            method: 'GET',
                            dataType: 'json',
                            success(response) {
                                applyLiveState(response);
                            },
                            complete() {
                                syncInFlight = false;
                            }
                        });
                    }

                    function botReply(message) {
                        const text = message.toLowerCase().replace(/[^a-z0-9\s]/g, ' ').replace(/\s+/g, ' ').trim();
                        const intents = [
                            { pattern: /\b(cancel|cancellation)\b.*\border\b|\border\b.*\b(cancel|cancellation)\b/, reply: 'You can cancel eligible pending or confirmed unpaid orders from the bottom of the Products card on the order details page.', action: botRoutes.orders },
                            { pattern: /\b(track|tracking|order status|where is my order|my orders|order history)\b/, reply: 'My orders shows your complete order history and live status. Open an order to see its products and delivery details.', action: botRoutes.orders },
                            { pattern: /\b(receipt|invoice|download invoice|download receipt)\b/, reply: 'A View receipt and Download receipt option appears in order history after an order is delivered.', action: botRoutes.orders },
                            { pattern: /\b(address|addresses|delivery address|shipping address)\b/, reply: 'You can add, edit, delete, and select delivery addresses from your address book or during checkout.', action: botRoutes.addresses },
                            { pattern: /\b(password|change password|account security|profile|phone|mobile number|name)\b/, reply: 'Your profile page lets you update personal details, profile photo, phone number, and password.', action: botRoutes.profile },
                            { pattern: /\b(cart|basket|remove item|update quantity|quantity)\b/, reply: 'Open Cart to review items, change quantities, remove products, clear the cart, or continue to checkout.', action: botRoutes.cart },
                            { pattern: /\b(checkout|payment|pay|cash on delivery|cod)\b/, reply: 'At checkout, select one delivery address, review the total and payment option, then confirm your order.', action: botRoutes.checkout },
                            { pattern: /\b(buy|purchase|place an order|how to order|buy now)\b/, reply: 'Open a product, select the quantity, then use Buy now to add it and open your cart. Continue to checkout when ready.', action: botRoutes.products },
                            { pattern: /\b(search|find|looking for|locate|sku|category)\b/, reply: 'Use the search icon after Home to find products by name, category, SKU, or description.', action: 'search' },
                            { pattern: /\b(delivery|shipping|when will|arrive|arrival)\b/, reply: 'Delivery progress appears in My orders. Open the order to view its current status and selected delivery address.', action: botRoutes.orders },
                            { pattern: /\b(return|refund|exchange)\b/, reply: 'Returns, exchanges, and refunds are not self-service yet. Please contact Bluriz Commerce support with your order number.', action: null },
                            { pattern: /\b(stock|available|availability|out of stock)\b/, reply: 'Each product details page shows live stock availability and the maximum quantity you can select.', action: botRoutes.products },
                            { pattern: /\b(latest|new products|home page|products|browse)\b/, reply: 'Browse all products from Products, or see the newest items on Home. Select any product card for full details.', action: botRoutes.products },
                            { pattern: /\b(hello|hi|hey|good morning|good evening)\b/, reply: 'Hello! I can help you find products, manage your cart, checkout, track orders, update addresses, and download receipts.', action: null },
                            { pattern: /\b(help|what can you do|how to use)\b/, reply: 'Ask me about searching, buying, cart quantities, checkout, payment, delivery, cancellation, receipts, addresses, profile settings, or stock.', action: null },
                            { pattern: /\b(thanks|thank you)\b/, reply: 'You are welcome. Ask another question whenever you need help.', action: null },
                        ];

                        const intent = intents.find((item) => item.pattern.test(text));
                        if (intent) return intent;

                        return {
                            reply: 'I could not match that question yet. Try asking about products, search, cart, checkout, payment, delivery, order status, cancellation, receipts, addresses, or profile settings.',
                            action: null,
                        };
                    }

                    function openAssistant() {
                        assistantTrigger = document.activeElement;
                        assistantPanel.removeClass('hidden').attr('aria-hidden', 'false');
                        $('body').addClass('overflow-hidden');
                        if (!assistantMessages.children().length) {
                            appendMessage('bot', 'Hello, I am your Bluriz guide. Ask me how to use the store or tap a quick topic.');
                        }
                        $('#closeCustomerAssistant').trigger('focus');
                    }

                    function closeAssistant(restoreFocus = true) {
                        assistantPanel.addClass('hidden').attr('aria-hidden', 'true');
                        $('body').removeClass('overflow-hidden');
                        clearHighlight();
                        if (restoreFocus && assistantTrigger) assistantTrigger.focus();
                    }

                    function clearHighlight() {
                        $('[data-tour-highlight="1"]').removeClass(highlightClass).removeAttr('data-tour-highlight');
                    }

                    function highlightTarget(selector, text) {
                        clearHighlight();
                        const target = $(selector).first();
                        if (!target.length) {
                            caption.text(text || 'This area is not available on the current screen.');
                            return;
                        }

                        target.attr('data-tour-highlight', '1').addClass(highlightClass);
                        target[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                        caption.text(text);

                        if (highlightTimer) {
                            clearTimeout(highlightTimer);
                        }

                        highlightTimer = setTimeout(clearHighlight, 4000);
                    }

                    $('#navSearchLauncher').on('click', function () {
                        searchModal.removeClass('hidden');
                        $('#semanticSearchInput').trigger('focus');
                    });

                    $('#closeSearchModal').on('click', function () {
                        searchModal.addClass('hidden');
                    });

                    searchModal.on('click', function (event) {
                        if (event.target === this) {
                            searchModal.addClass('hidden');
                        }
                    });

                    $('#openCustomerAssistant').on('click', function () {
                        openAssistant();
                    });

                    $('#closeCustomerAssistant, #customerAssistantBackdrop').on('click', function () {
                        closeAssistant();
                    });

                    $('.assistant-step').on('click', function () {
                        const target = $(this).data('target');
                        const label = $(this).text();
                        const messages = {
                            browse: 'This section shows your latest products and account summary.',
                            search: 'Use search to find products by name, SKU, category, or description.',
                        };

                        if (target === 'browse') {
                            closeAssistant(false);
                            const hero = $('#products');
                            if (hero.length) {
                                hero[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
                                highlightTarget('#products', 'This is where the latest products are shown. Click a card to open its detail page.');
                            }
                        } else if (target === 'search') {
                            closeAssistant(false);
                            searchModal.removeClass('hidden');
                            $('#semanticSearchInput').trigger('focus');
                        } else if (/^https?:\/\//.test(String(target))) {
                            closeAssistant(false);
                            window.location.href = target;
                        } else {
                            highlightTarget(target, messages[target] || label);
                        }
                    });

                    $(document).on('keydown', function (event) {
                        if (event.key === 'Escape') {
                            searchModal.addClass('hidden');
                            closeAssistant();
                        }
                    });

                    $('.assistant-chip').on('click', function () {
                        assistantChatInput.val($(this).text()).trigger('focus');
                    });

                    assistantChatForm.on('submit', function (event) {
                        event.preventDefault();
                        const message = assistantChatInput.val().trim();
                        if (!message) {
                            return;
                        }

                        appendMessage('user', message);
                        assistantChatInput.val('');

                        const result = botReply(message);
                        setTimeout(function () {
                            appendMessage('bot', result.reply);
                            if (result.action && result.action !== 'search' && !/^https?:\/\//.test(String(result.action))) {
                                highlightTarget(result.action, result.reply);
                            }
                            if (result.action === 'search') {
                                closeAssistant(false);
                                searchModal.removeClass('hidden');
                                $('#semanticSearchInput').trigger('focus');
                            } else if (/^https?:\/\//.test(String(result.action))) {
                                closeAssistant(false);
                                window.location.href = result.action;
                            }
                        }, 250);
                    });

                    syncLiveState();
                    setInterval(syncLiveState, 8000);
                }
            });
        </script>
    @endauth
</body>
</html>

@props([
    'pageTitle' => 'Admin Panel',
    'breadcrumbs' => null,
])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel | Polyplex DigiPrint</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('Favicon.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('Favicon.jpg') }}">
    <script>
        (function () {
            const KEY = 'admin_scroll_restore';
            try {
                const raw = sessionStorage.getItem(KEY);
                if (!raw) return;
                const saved = JSON.parse(raw);
                const isSamePath = saved && saved.path === window.location.pathname;
                const isFresh = saved && (Date.now() - saved.ts) < 180000;
                if (!isSamePath || !isFresh || typeof saved.y !== 'number') {
                    sessionStorage.removeItem(KEY);
                    return;
                }
                if ('scrollRestoration' in history) {
                    history.scrollRestoration = 'manual';
                }
                if (saved.y > 0) {
                    document.documentElement.classList.add('admin-scroll-pending');
                    window.__adminPendingScrollY = saved.y;
                    setTimeout(function () {
                        document.documentElement.classList.remove('admin-scroll-pending');
                    }, 1500);
                } else {
                    sessionStorage.removeItem(KEY);
                }
            } catch (e) {
                sessionStorage.removeItem(KEY);
            }
        })();
    </script>
    <style>
        html.admin-scroll-pending body { visibility: hidden !important; }
    </style>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700|montserrat:600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .admin-sidebar { width: 260px; min-height: 100vh; }
        .admin-content { margin-left: 260px; }
        @media (max-width: 1024px) {
            .admin-sidebar { width: 100%; min-height: auto; position: static; }
            .admin-content { margin-left: 0; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="admin-sidebar fixed top-0 left-0 bg-[#0E4174] text-white flex flex-col z-30 shadow-xl">
        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-blue-800">
            <div class="bg-white rounded-lg p-2 inline-block mb-1">
                <x-logo />
            </div>
            <p class="text-blue-200 text-xs font-medium mt-2 tracking-wide uppercase">Admin Panel</p>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-4 py-6 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Products
            </a>

            <a href="{{ route('admin.brands.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.brands.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                Brands
            </a>

            <a href="{{ route('admin.blogs.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.blogs.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                Blogs
            </a>

            <a href="{{ route('admin.news.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.news.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                News &amp; Events
            </a>

            <a href="{{ route('admin.careers.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.careers.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                Careers
            </a>

            @php
                $unreadEnquiriesBadge = 0;
                try {
                    if (\Illuminate\Support\Facades\Schema::hasTable('contact_enquiries')) {
                        $unreadEnquiriesBadge = \App\Models\ContactEnquiry::where('is_read', false)->count();
                    }
                } catch (\Throwable) {
                    $unreadEnquiriesBadge = 0;
                }
            @endphp
            <a href="{{ route('admin.enquiries.index') }}"
               class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.enquiries.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Enquiries
                </span>
                @if($unreadEnquiriesBadge > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-400 text-slate-900">
                        {{ $unreadEnquiriesBadge }}
                    </span>
                @endif
            </a>

            <a href="{{ route('admin.announcement.edit') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.announcement.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
                Announcement Bar
            </a>

            <a href="{{ route('admin.contact-info.edit') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.contact-info.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Contact Info
            </a>

            <a href="{{ route('admin.testimonials.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.testimonials.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                Testimonials
            </a>

            <a href="{{ route('admin.support-pages.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.support-pages.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Support Pages
            </a>

            <a href="{{ route('admin.gallery.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.gallery.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                Video Gallery
            </a>

            <a href="{{ route('admin.hero-media.edit') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.hero-media.*') ? 'bg-white/20 text-white' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Hero Banners
            </a>

            <div class="pt-4 mt-4 border-t border-blue-800">
                <a href="{{ url('/') }}" target="_blank"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-blue-100 hover:bg-white/10 hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    View Website
                </a>
            </div>
        </nav>

        {{-- User info + logout --}}
        <div class="px-4 py-4 border-t border-blue-800">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <p class="text-white text-xs font-semibold">Administrator</p>
                    <p class="text-blue-200 text-[11px]">{{ session('admin_email') }}</p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-blue-100 hover:bg-white/10 hover:text-white transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="admin-content flex-1 flex flex-col min-h-screen">

        {{-- Top bar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 sticky top-0 z-20 shadow-sm">
            <div class="flex items-center justify-between">
                <h1 class="text-lg font-semibold text-gray-800">{{ $pageTitle ?? 'Admin Panel' }}</h1>
                <div class="flex items-center gap-3">
                    @if(isset($breadcrumbs))
                        <nav class="flex items-center gap-1 text-sm text-gray-500">
                            @foreach($breadcrumbs as $label => $url)
                                @if(!$loop->last)
                                    <a href="{{ $url }}" class="hover:text-[#0E4174] transition-colors">{{ $label }}</a>
                                    <span>/</span>
                                @else
                                    <span class="text-gray-800 font-medium">{{ $label }}</span>
                                @endif
                            @endforeach
                        </nav>
                    @endif
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="mx-6 mt-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg flex items-center gap-2 text-sm">
                <svg class="w-4 h-4 text-green-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mx-6 mt-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg flex items-center gap-2 text-sm">
                <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mx-6 mt-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm" role="alert">
                <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="font-semibold">Unable to save changes. Please fix the following:</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5 text-xs sm:text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

        <footer class="px-6 py-4 bg-white border-t border-gray-100 text-xs text-gray-400 text-center">
            &copy; {{ date('Y') }} Polyplex DigiPrint &mdash; Admin Panel
        </footer>
    </div>
</div>

@if(session('success') || session('error') || $errors->any())
    <div id="admin-floating-toast"
         class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl shadow-lg border px-4 py-3 text-xs sm:text-sm flex items-start gap-2.5 transition-opacity duration-300 {{ ($errors->any() || session('error')) ? 'bg-red-50 border-red-200 text-red-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800' }}"
         role="status">
        @if($errors->any() || session('error'))
            <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <p class="font-semibold">{{ session('error') ?? $errors->first() }}</p>
            </div>
        @else
            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
            <div class="flex-1">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        @endif
        <button type="button"
                onclick="this.parentElement.remove()"
                aria-label="Dismiss notification"
                class="text-current opacity-60 hover:opacity-100 leading-none text-base cursor-pointer">&times;</button>
    </div>
@endif

<script>
    (function () {
        const SCROLL_STORAGE_KEY = 'admin_scroll_restore';

        function saveCurrentScroll() {
            try {
                sessionStorage.setItem(SCROLL_STORAGE_KEY, JSON.stringify({
                    path: window.location.pathname,
                    y: window.scrollY || window.pageYOffset || 0,
                    ts: Date.now(),
                }));
            } catch (e) {
                // Ignore storage errors in restricted contexts
            }
        }

        // Save scroll position before any admin form submission (including programmatic submit)
        document.addEventListener('submit', saveCurrentScroll, true);
        const nativeFormSubmit = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function () {
            saveCurrentScroll();
            return nativeFormSubmit.apply(this, arguments);
        };

        // Restore scroll position immediately before first paint so the page never flashes at y=0
        function restoreSavedScroll() {
            const finishPendingReveal = () => {
                document.documentElement.classList.remove('admin-scroll-pending');
            };

            try {
                const raw = sessionStorage.getItem(SCROLL_STORAGE_KEY);
                if (!raw) {
                    finishPendingReveal();
                    return;
                }

                const saved = JSON.parse(raw);
                const isSamePath = saved && saved.path === window.location.pathname;
                const isFresh = saved && (Date.now() - saved.ts) < 180000;

                if (!isSamePath || !isFresh || typeof saved.y !== 'number' || saved.y <= 0) {
                    sessionStorage.removeItem(SCROLL_STORAGE_KEY);
                    finishPendingReveal();
                    return;
                }

                const targetY = saved.y;
                let userScrolled = false;
                const markUserScrolled = () => { userScrolled = true; };

                window.addEventListener('wheel', markUserScrolled, { passive: true, once: true });
                window.addEventListener('touchstart', markUserScrolled, { passive: true, once: true });

                const applyScroll = () => {
                    if (userScrolled) return;
                    window.scrollTo(0, targetY);
                };

                // Apply immediately, then commit before revealing body on next frame
                applyScroll();
                requestAnimationFrame(() => {
                    applyScroll();
                    finishPendingReveal();
                });

                document.addEventListener('DOMContentLoaded', applyScroll, { once: true });

                // Re-apply if images/media above the fold expand layout height while loading
                let resizeObserver = null;
                if (typeof ResizeObserver !== 'undefined' && document.body) {
                    resizeObserver = new ResizeObserver(applyScroll);
                    resizeObserver.observe(document.body);
                }

                const cleanup = () => {
                    if (resizeObserver) {
                        resizeObserver.disconnect();
                        resizeObserver = null;
                    }
                    sessionStorage.removeItem(SCROLL_STORAGE_KEY);
                    finishPendingReveal();
                };

                window.addEventListener('load', () => {
                    applyScroll();
                    requestAnimationFrame(() => {
                        applyScroll();
                        cleanup();
                    });
                }, { once: true });

                setTimeout(cleanup, 3000);
            } catch (e) {
                sessionStorage.removeItem(SCROLL_STORAGE_KEY);
                finishPendingReveal();
            }
        }

        restoreSavedScroll();

        // Auto-dismiss success toast after 4 seconds
        const toast = document.getElementById('admin-floating-toast');
        if (toast && toast.classList.contains('bg-emerald-50')) {
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        const MAX_IMAGE_BYTES = 6 * 1024 * 1024; // 6MB
        const MAX_AVATAR_BYTES = 5 * 1024 * 1024; // 5MB

        function getMaxBytes(input) {
            return input.name === 'avatar_file' ? MAX_AVATAR_BYTES : MAX_IMAGE_BYTES;
        }

        function clearClientFileError(input) {
            const existing = input.parentElement ? input.parentElement.querySelector('.admin-client-file-error') : null;
            if (existing) {
                existing.remove();
            }
            input.classList.remove('border-red-400');
        }

        function showClientFileError(input, message) {
            clearClientFileError(input);
            input.classList.add('border-red-400');
            if (!input.parentElement) return;
            const err = document.createElement('p');
            err.className = 'admin-client-file-error mt-1 text-xs font-medium text-red-600';
            err.textContent = message;
            input.parentElement.appendChild(err);
        }

        document.addEventListener('change', function (event) {
            const input = event.target;
            if (!(input instanceof HTMLInputElement) || input.type !== 'file') return;
            if (!input.accept || !input.accept.includes('image')) return;

            clearClientFileError(input);
            const file = input.files && input.files[0];
            if (!file) return;

            const maxBytes = getMaxBytes(input);
            const maxMb = Math.round(maxBytes / (1024 * 1024));
            if (file.size > maxBytes) {
                const fileMb = (file.size / (1024 * 1024)).toFixed(1);
                input.value = '';
                showClientFileError(
                    input,
                    `Selected image (${fileMb} MB) exceeds the ${maxMb}MB maximum limit. Please choose a smaller image.`
                );
            }
        });
    })();
</script>

</body>
</html>

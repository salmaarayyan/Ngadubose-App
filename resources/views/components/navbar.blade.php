<header id="main-navbar"
        class="sticky top-0 z-40 border-b border-white/10 bg-navy text-white shadow-md transition-transform duration-300">
    <nav class="mx-auto max-w-6xl px-4 py-4 sm:px-6"
         aria-label="{{ config('wbs.navigation.aria_label', 'Navigasi utama') }}">
        <div class="flex items-center justify-between gap-3">
            {{-- Logo --}}
            <a href="{{ route('home') }}"
               class="shrink-0 text-2xl font-extrabold tracking-tight text-white"
               onclick="localStorage.removeItem('active_menu')">
                {{ config('wbs.brand', 'ngadubose') }}
            </a>

            {{-- Menu Desktop --}}
            <div class="hidden items-center justify-end gap-1 text-xs font-semibold sm:text-sm md:flex">
                @foreach ((array) config('wbs.navigation.links', []) as $route => $label)
                    @php
                        $href = \Illuminate\Support\Facades\Route::has($route) ? route($route) : url('/');
                        $isActive = \Illuminate\Support\Facades\Route::has($route) && request()->routeIs($route);
                    @endphp
                    <a href="{{ $href }}"
                       data-menu="{{ $route }}"
                       @if ($isActive) aria-current="page" @endif
                       class="nav-link whitespace-nowrap rounded-full px-4 py-2 text-white transition {{ $isActive ? 'bg-white/15' : 'hover:bg-white/10' }}">
                        {{ $label }}
                    </a>
                @endforeach

                @php
                    $reportHref = \Illuminate\Support\Facades\Route::has('laporan.form') ? route('laporan.form') : url('/form-lapor');
                    $isReportActive = \Illuminate\Support\Facades\Route::has('laporan.form') && request()->routeIs('laporan.form');
                @endphp
                <a href="{{ $reportHref }}"
                   data-menu="laporan.form"
                   @if ($isReportActive) aria-current="page" @endif
                   class="nav-link ml-2 inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-lg bg-blue px-4 py-2 text-white transition hover:bg-blue/80 {{ $isReportActive ? 'ring-2 ring-white/40' : '' }}">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                    </svg>
                    {{ config('wbs.navigation.report', 'Buat Laporan') }}
                </a>
            </div>

            {{-- Tombol Garis 3 (hanya di HP / < md) --}}
            <button id="menu-toggle"
                    type="button"
                    aria-label="Buka menu"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    class="flex shrink-0 items-center justify-center rounded-lg p-2 text-white transition hover:bg-white/10 focus:outline-none md:hidden">
                <svg id="icon-open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg id="icon-close" class="hidden h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- Menu Mobile --}}
        <div id="mobile-menu" class="mt-4 hidden flex-col space-y-2 border-t border-white/15 pt-4 md:hidden">
            @foreach ((array) config('wbs.navigation.links', []) as $route => $label)
                @php
                    $href = \Illuminate\Support\Facades\Route::has($route) ? route($route) : url('/');
                    $isActive = \Illuminate\Support\Facades\Route::has($route) && request()->routeIs($route);
                @endphp
                <a href="{{ $href }}"
                   data-menu="{{ $route }}"
                   @if ($isActive) aria-current="page" @endif
                   class="nav-link rounded-xl px-4 py-2.5 text-sm font-semibold text-white transition {{ $isActive ? 'bg-white/15' : 'hover:bg-white/10' }}">
                    {{ $label }}
                </a>
            @endforeach

            <a href="{{ $reportHref }}"
               data-menu="laporan.form"
               @if ($isReportActive) aria-current="page" @endif
               class="nav-link mt-2 inline-flex items-center justify-center gap-2 rounded-lg bg-blue px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue/80 {{ $isReportActive ? 'ring-2 ring-white/40' : '' }}">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                </svg>
                {{ config('wbs.navigation.report', 'Buat Laporan') }}
            </a>

            <div id="mobile-page-sections" class="mt-2 hidden border-t border-white/15 pt-3">
                <p class="px-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-white/60">Bagian Halaman Ini</p>
                <div id="mobile-page-sections-list" class="flex flex-col space-y-1"></div>
            </div>
        </div>
    </nav>
</header>

<script>
(function () {
    const navbar = document.getElementById('main-navbar');
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');
    const navLinks = document.querySelectorAll('.nav-link');
    const sectionsWrapper = document.getElementById('mobile-page-sections');
    const sectionsList = document.getElementById('mobile-page-sections-list');

    if (!navbar || !toggle || !menu) return;

    let lastY = window.scrollY;

    function setMenuOpen(isOpen) {
        menu.classList.toggle('hidden', !isOpen);
        menu.classList.toggle('flex', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        iconOpen.classList.toggle('hidden', isOpen);
        iconClose.classList.toggle('hidden', !isOpen);
        if (isOpen) {
            navbar.style.transform = 'translateY(0)';
        }
    }

    const activeMenu = localStorage.getItem('active_menu');
    if (activeMenu) {
        navLinks.forEach((link) => {
            if (link.getAttribute('data-menu') === activeMenu) {
                link.classList.add('bg-white/15');
            }
        });
    }

    navLinks.forEach((link) => {
        link.addEventListener('click', function () {
            const menuName = this.getAttribute('data-menu');
            if (menuName) {
                localStorage.setItem('active_menu', menuName);
            }
            setMenuOpen(false);
        });
    });

    toggle.addEventListener('click', function () {
        setMenuOpen(menu.classList.contains('hidden'));
    });

    const pageSections = document.querySelectorAll('main section[id], main [data-nav-section][id]');
    if (pageSections.length > 0 && sectionsWrapper && sectionsList) {
        let count = 0;
        pageSections.forEach((sec) => {
            const label = sec.getAttribute('data-nav-label') || sec.querySelector('h1, h2, h3')?.textContent?.trim();
            if (!label) return;

            const link = document.createElement('a');
            link.href = `#${sec.id}`;
            link.textContent = label;
            link.className = 'rounded-xl px-4 py-2 text-sm font-medium text-white/90 transition hover:bg-white/10 hover:text-white';
            link.addEventListener('click', () => setMenuOpen(false));

            sectionsList.appendChild(link);
            count++;
        });

        if (count > 0) {
            sectionsWrapper.classList.remove('hidden');
        }
    }

    window.addEventListener('scroll', function () {
        const y = window.scrollY;
        const menuOpen = !menu.classList.contains('hidden');

        if (y <= 10 || menuOpen) {
            navbar.style.transform = 'translateY(0)';
        } else if (Math.abs(y - lastY) > 5) {
            navbar.style.transform = y > lastY ? 'translateY(-100%)' : 'translateY(0)';
        }

        lastY = y;
    }, { passive: true });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) {
            setMenuOpen(false);
        }
    });
})();
</script>
<aside :class="isOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0 md:-ml-64'"
       class="fixed inset-y-0 left-0 z-50 flex min-h-screen w-64 shrink-0 flex-col justify-between bg-navy text-white shadow-xl transition-transform duration-300 ease-in-out"
       aria-label="{{ config('wbs.admin.navigation.section') }}">
    <div>
        <div class="flex items-center gap-3 border-b border-white/10 p-6">
            <div class="rounded-lg bg-white/10 p-2 text-blue-200">
                <i class="fas fa-user-shield text-xl"></i>
            </div>
            <div>
                <h1 class="text-base font-black tracking-wider">{{ config('wbs.admin.navigation.brand') }}</h1>
                <span class="block text-[10px] font-semibold uppercase tracking-wide text-blue-200">{{ config('wbs.admin.navigation.subtitle') }}</span>
            </div>
        </div>

        <nav class="space-y-1 p-4" aria-label="{{ config('wbs.admin.navigation.section') }}">
            <span class="mb-2 block px-3 text-[10px] font-bold uppercase tracking-wider text-blue-200">{{ config('wbs.admin.navigation.section') }}</span>

            @foreach (config('wbs.admin.navigation.links') as $link)
                @php $active = request()->routeIs($link['route']); @endphp
                <a href="{{ route($link['route']) }}"
                   @if ($active) aria-current="page" @endif
                   class="group flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition {{ $active ? 'bg-white/15 text-white' : 'text-blue-100 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas {{ $link['icon'] }} text-base transition group-hover:scale-110 {{ $active ? 'text-blue-200' : 'text-blue-300' }}" aria-hidden="true"></i>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="border-t border-white/10 bg-black/10 p-4">
        <div class="mb-3 flex items-center gap-3 px-2">
           <div class="flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/10 text-xs font-bold text-blue-200">
                {{ Auth::user() ? strtoupper(substr(Auth::user()->nama, 0, 2)) : config('wbs.admin.avatar_fallback') }}
            </div>

            <div class="overflow-hidden">
                <span class="block truncate text-xs font-bold text-white">
                    {{ Auth::user()->nama ?? config('wbs.admin.role') }}
                </span>
                <span class="flex items-center gap-1 text-[10px] font-medium text-emerald-300">
                    <span class="inline-block h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-300"></span>
                    {{ config('wbs.admin.active') }}
                </span>
            </div>
        </div>

        <form action="{{ url('/admin/logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-300/20 bg-red-500/10 px-4 py-2.5 text-xs font-bold text-red-200 transition hover:border-transparent hover:bg-red-600 hover:text-white">
                <i class="fas fa-sign-out-alt text-xs"></i>
                <span>{{ config('wbs.admin.logout') }}</span>
            </button>
        </form>
    </div>
</aside>
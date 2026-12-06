<div class="space-y-6">
    
    <div class="bg-white border border-slate-100 p-6 rounded-2xl shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-lg font-black text-slate-800">{{ config('wbs.admin.users.title') }}</h2>
            <p class="mt-0.5 text-xs text-slate-400">{{ config('wbs.admin.users.description') }}</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full sm:w-auto">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </span>
                <input type="text" wire:model.live.debounce.300ms="search" 
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-9 pr-4 text-xs transition focus:bg-white focus:outline-none focus:ring-1 focus:ring-navy sm:w-64"
                       placeholder="{{ config('wbs.admin.users.search_placeholder') }}">
            </div>

            <button wire:click="create" class="flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-navy px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-navy-deep">
                <i class="fas fa-user-plus text-xs"></i>
                <span>{{ config('wbs.admin.users.add') }}</span>
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs px-4 py-3 rounded-xl flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-600 text-sm"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 text-xs px-4 py-3 rounded-xl flex items-center gap-2">
            <i class="fas fa-exclamation-circle text-red-600 text-sm"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="px-6 py-4">{{ config('wbs.admin.users.number') }}</th>
                        <th class="px-6 py-4">{{ config('wbs.admin.users.name') }}</th>
                        <th class="px-6 py-4">{{ config('wbs.admin.users.email') }}</th>
                        <th class="px-6 py-4">{{ config('wbs.admin.users.phone') }}</th>
                        <th class="px-6 py-4 text-center">{{ config('wbs.admin.users.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs text-slate-600">
                    @forelse ($users as $index => $user)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-6 font-mono text-slate-400">
                                {{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-800 flex items-center gap-3">
                                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-blue/10 text-xs font-bold uppercase text-navy">
                                    {{ substr($user->nama, 0, 1) }}
                                </div>
                                {{ $user->nama }}
                            </td>
                            <td class="py-4 px-6">{{ $user->email }}</td>
                            <td class="py-4 px-6">{{ $user->nomor_hp }}</td>
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="edit({{ $user->id }})" class="cursor-pointer rounded-lg bg-amber-50 p-2 text-amber-600 transition hover:bg-amber-100" title="{{ config('wbs.admin.users.edit') }}" aria-label="{{ config('wbs.admin.users.edit') }}">
                                        <i class="fas fa-edit text-xs"></i>
                                    </button>
                                    <button wire:click="delete({{ $user->id }})" 
                                            wire:confirm="{{ config('wbs.admin.users.confirm_delete') }}"
                                            class="cursor-pointer rounded-lg bg-red-50 p-2 text-red-600 transition hover:bg-red-100" title="{{ config('wbs.admin.users.delete') }}" aria-label="{{ config('wbs.admin.users.delete') }}">
                                        <i class="fas fa-trash-alt text-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">
                                @if($search)
                                    {{ config('wbs.admin.users.search_empty') }} "<span class="font-semibold text-slate-600">{{ $search }}</span>".
                                @else
                                    {{ config('wbs.admin.users.empty') }}
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $users->links('components.pagination') }}
        </div>
    </div>

    @if($isOpen)
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden animate-in fade-in zoom-in duration-200">
                
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                    <h3 class="text-sm font-black text-slate-800">
                        {{ $isEditMode ? config('wbs.admin.users.edit_title') : config('wbs.admin.users.create_title') }}
                    </h3>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600 cursor-pointer">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form wire:submit.prevent="save" class="p-6 space-y-4">
                    
                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-600">{{ config('wbs.admin.users.name') }}</label>
                        <input type="text" wire:model="nama" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-navy" placeholder="{{ config('wbs.admin.users.name_placeholder') }}">
                        @error('nama') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-600">{{ config('wbs.admin.users.email') }}</label>
                        <input type="email" wire:model="email" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-navy" placeholder="{{ config('wbs.admin.users.email_placeholder') }}">
                        @error('email') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-bold text-slate-600">{{ config('wbs.admin.users.phone') }}</label>
                        <input type="text" wire:model="nomor_hp" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-navy" placeholder="{{ config('wbs.admin.users.phone_placeholder') }}">
                        @error('nomor_hp') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">
                            {{ config('wbs.admin.users.password') }} {{ $isEditMode ? '('.config('wbs.admin.users.password_edit_help').')' : '' }}
                        </label>
                        <input type="password" wire:model="password" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-1 focus:ring-navy" placeholder="{{ config('wbs.admin.users.password_placeholder') }}">
                        @error('password') <span class="text-red-500 text-[10px] mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex justify-end gap-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold rounded-xl transition cursor-pointer">
                            {{ config('wbs.admin.users.cancel') }}
                        </button>
                        <button type="submit" class="flex cursor-pointer items-center gap-2 rounded-xl bg-navy px-4 py-2 text-xs font-bold text-white transition hover:bg-navy-deep">
                            <span wire:loading.remove>{{ config('wbs.admin.users.save') }}</span>
                            <span wire:loading>{{ config('wbs.admin.users.saving') }}</span>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    @endif

</div>
@include('components.helpers')

@php
    $allowedBranchIds = madar_allowed_branch_ids();
    $branches = $branches ?? (count($allowedBranchIds) > 1
        ? \App\Models\Branch::query()->whereIn('id', $allowedBranchIds)->where('is_active', true)->orderBy('name')->pluck('name', 'id')
        : collect());
    $activeBranch = session()->exists('branch_id') ? session('branch_id') : auth()->user()?->branch_id;
    $pageHeading = $title ?? __('messages.admin.dashboard.title');
@endphp

<header class="admin-topbar">
    <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
        <button type="button" class="btn-quiet lg:hidden" x-on:click="toggle()" aria-label="{{ __('messages.nav.menu') }}">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>

        <div class="min-w-0 flex-1">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brass">{{ __('messages.nav.admin') }}</p>
            <p class="truncate font-display text-base font-bold text-primary sm:text-lg">{{ $pageHeading }}</p>
        </div>

        @if (\Illuminate\Support\Facades\Route::has('home'))
            <a href="{{ route('home') }}" class="btn-ghost btn-sm hidden sm:inline-flex" title="{{ __('messages.nav.home') }}">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-9Z"/><path d="M9 21v-7h6v7"/></svg>
                <span class="hidden lg:inline">{{ __('messages.nav.home') }}</span>
            </a>
        @endif

        @if ($branches instanceof \Illuminate\Support\Collection && $branches->isNotEmpty())
            <form method="POST" action="{{ route('admin.branch.switch') }}" class="hidden md:block">
                @csrf
                <label class="sr-only" for="admin-branch">{{ __('messages.admin.branch.switch') }}</label>
                <select id="admin-branch" name="branch_id" class="input w-auto py-2 text-xs" x-on:change="$el.form.submit()">
                    @if (count($allowedBranchIds) > 1)
                        <option value="" @selected($activeBranch === '' || $activeBranch === null)>{{ __('messages.admin.branch.all') }}</option>
                    @endif
                    @foreach ($branches as $key => $branch)
                        @php
                            $branchId = is_object($branch) ? $branch->id : $key;
                            $branchName = is_object($branch) ? madar_field($branch, 'name') : $branch;
                        @endphp
                        <option value="{{ $branchId }}" @selected((string) $activeBranch === (string) $branchId)>{{ $branchName }}</option>
                    @endforeach
                </select>
            </form>
        @endif

        {{-- Admin Theme Switcher --}}
        <button type="button"
                x-data="madarTheme()"
                x-on:click="toggle()"
                class="relative inline-flex size-9 items-center justify-center rounded-lg border border-border-card bg-surface text-heading transition-all duration-200 hover:border-accent hover:text-accent focus:outline-none"
                :title="theme === 'dark' ? 'التبديل إلى الوضع الفاتح' : 'التبديل إلى الوضع الداكن'"
                aria-label="Toggle Theme">
            <template x-if="theme === 'dark'">
                <svg class="size-4 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
            </template>
            <template x-if="theme === 'light'">
                <svg class="size-4 text-slate-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
            </template>
        </button>

        <div class="relative" x-data="{ open: false }">
            <button type="button" class="flex items-center gap-2 rounded-sm border border-sand bg-surface px-2.5 py-1.5 text-sm transition-all duration-200 hover:border-secondary/40 hover:bg-canvas"
                    x-on:click="open = !open"
                    x-bind:aria-expanded="open ? 'true' : 'false'"
                    aria-haspopup="true"
                    aria-label="{{ __('messages.nav.account') }}">
                <span class="inline-flex size-7 items-center justify-center rounded-sm bg-secondary/10 text-xs font-bold text-secondary" aria-hidden="true">
                    {{ mb_substr(auth()->user()?->name ?? '', 0, 1) }}
                </span>
                <span class="hidden max-w-32 truncate font-semibold text-primary sm:block">{{ auth()->user()?->name }}</span>
                <svg class="size-4 text-muted transition-transform duration-200 motion-reduce:transform-none" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>

            <div x-cloak x-show="open" x-transition.opacity.duration.150ms x-on:click.outside="open = false"
                 class="absolute end-0 top-full z-50 mt-2 w-60 rounded-sm border border-sand bg-surface p-2 shadow-lift">
                <div class="border-b border-sand px-3 py-2.5">
                    <p class="truncate text-sm font-bold text-primary">{{ auth()->user()?->name }}</p>
                    <p class="truncate text-xs text-muted" dir="ltr">{{ auth()->user()?->email }}</p>
                </div>
                <div class="pt-1.5">
                    <x-nav-link route="customer.profile.edit" :label="__('messages.common.profile')" class="w-full justify-start text-sm" x-on:click="open = false" />
                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-quiet w-full justify-start text-sm">{{ __('messages.nav.logout') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</header>

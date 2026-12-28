@php
    $rj_sidebarPermMap = [
        'admin.dashboard' => 'dashboard.view',
        'admin.posts' => 'posts.view|posts.create|posts.edit|posts.delete|posts.publish',
        'admin.pages' => 'pages.view|pages.create|pages.edit|pages.delete',
        'admin.media' => 'media.view|media.upload|media.delete',
        'admin.comments' => 'comments.view|comments.moderate|comments.delete',
        'admin.themes' => 'themes.manage',
        'admin.menus' => 'menus.manage',
        'admin.appearance' => 'themes.manage|menus.manage|templates.manage|builder.use|fonts.manage',
        'admin.widgets' => 'builder.use|templates.manage',
        'admin.rjbuilder' => 'builder.use',
        'admin.template-library' => 'templates.manage',
        'admin.global-widgets' => 'builder.use|templates.manage',
        'admin.custom-fonts' => 'fonts.manage',
        'admin.custom-icons' => 'templates.manage|fonts.manage|builder.use',
        'admin.plugins' => 'plugins.manage',
        'admin.ai' => 'settings.manage',
        'admin.users' => 'users.manage',
        'admin.roles' => 'roles.manage',
        'admin.permissions' => 'roles.manage',
        'admin.support' => 'dashboard.view',
        'admin.tools' => 'backups.manage|logs.view|settings.manage|updates.manage',
        'admin.updates' => 'updates.manage',
        'admin.settings' => 'settings.manage',
        'admin.about' => 'dashboard.view',
        'admin.notifications' => 'dashboard.view',
        'admin.activity-log' => 'logs.view',
        'admin.revisions' => 'posts.edit|pages.edit',
        'admin.kyc' => 'users.manage',
        'admin.newsletter' => 'settings.manage',
        'admin.post-types' => 'settings.manage',
        'admin.taxonomies' => 'settings.manage',
        'admin.terms' => 'settings.manage',
        'admin.custom-fields' => 'settings.manage',
    ];

    $rj_sidebarCan = function (?string $route) use ($rj_sidebarPermMap): bool {
        if (!$route) {
            return true;
        }

        $user = auth()->user();
        if (!$user) {
            return false;
        }

        foreach ($rj_sidebarPermMap as $prefix => $perms) {
            if ($route === $prefix || str_starts_with($route, $prefix . '.')) {
                foreach (array_filter(array_map('trim', explode('|', $perms))) as $p) {
                    if ($user->hasPermission($p)) {
                        return true;
                    }
                }
                return false;
            }
        }

        return true;
    };

    // Alt menyusu olmayan bəndlərdə route açarı yoxdur, URL-dən tapırıq
    $rj_urlRoutes = [];
    foreach ([
        'admin.dashboard', 'admin.rjbuilder.index', 'admin.users.index',
        'admin.newsletter.index', 'admin.kyc.index', 'admin.updates.index',
        'admin.services.index', 'admin.settings.index', 'admin.apps.index',
        'admin.about.index',
    ] as $name) {
        $rj_urlRoutes[route($name)] = $name;
    }
    foreach ($pluginMenuRoots as $root) {
        if (!empty($root['route'])) {
            $rj_urlRoutes[$resolveUrl($root)] = $root['route'];
        }
    }

    $rj_sidebarFilterItem = function ($item) use ($rj_sidebarCan, $rj_urlRoutes) {
        if (!empty($item['children'])) {
            $item['children'] = array_values(array_filter(
                $item['children'],
                fn($c) => $rj_sidebarCan($c['route'] ?? null)
            ));

            return empty($item['children']) ? null : $item;
        }

        $route = $item['route'] ?? ($rj_urlRoutes[$item['url'] ?? ''] ?? null);

        return $rj_sidebarCan($route) ? $item : null;
    };

    // Mobil tabların adları (Dashboard, Posts, Media, Appearance) filtrdən əvvəl götürülür
    $rj_tabLabels = [];
    foreach ([0, 1, 3, 5] as $ix) {
        $rj_tabLabels[] = $navSections[0]['items'][$ix]['label'] ?? null;
    }

    $rj_filtered = array_map(function ($section) use ($rj_sidebarFilterItem) {
        $section['items'] = array_values(array_filter(array_map($rj_sidebarFilterItem, $section['items'] ?? [])));
        return $section;
    }, $navSections);

    $rj_mobTabs = [];
    foreach ($rj_filtered[0]['items'] as $item) {
        if (in_array($item['label'], $rj_tabLabels, true)) {
            $rj_mobTabs[] = $mobMap($item);
        }
    }

    $rj_mobSections = array_map(fn($s) => [
        'title' => $s['title'],
        'items' => array_map($mobMap, $s['items']),
    ], $rj_filtered);

    $rj_canNotif = $rj_sidebarCan('admin.notifications.index');

    $rj_allowedUrls = [route('admin.profile.edit')];
    if ($rj_canNotif) {
        $rj_allowedUrls[] = route('admin.notifications.index');
    }
    foreach ($rj_filtered as $section) {
        foreach ($section['items'] as $item) {
            if (!empty($item['url'])) {
                $rj_allowedUrls[] = $item['url'];
            }
            foreach ($item['children'] ?? [] as $child) {
                $rj_allowedUrls[] = $child['url'] ?? '';
            }
        }
    }

    $rj_searchIndex = array_values(array_filter(
        $searchIndex,
        fn($s) => in_array($s['url'], $rj_allowedUrls, true)
    ));

    $navSections = array_values(array_filter($rj_filtered, fn($s) => !empty($s['items'])));
@endphp

<aside class="rj-aside hidden lg:flex w-64 h-screen sticky top-0 self-start z-50 bg-gradient-to-b from-rj-dark-1 via-rj-dark-2 to-rj-dark-1 text-gray-300 flex-shrink-0 flex-col">
    <div class="h-20 flex items-center justify-center px-5 border-b border-white/5 flex-shrink-0 relative">
        <a href="{{ route('admin.dashboard') }}" class="hover:opacity-90 transition inline-flex items-center">
            @if ($logoMask)
                <div class="rj-logo-mask h-12 w-40" style="-webkit-mask-image: url('{{ $logoMask }}'); mask-image: url('{{ $logoMask }}');"></div>
            @else
                <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="h-12 w-auto">
            @endif
        </a>
    </div>

    <nav class="rj-scrollbar flex-1 overflow-y-auto p-3 space-y-0.5 text-sm">
        @php $rj_renderedSections = 0; @endphp

        @foreach ($navSections as $section)
            @if (!empty($section['items']))

                @if ($section['title'])
                    <div class="{{ $rj_renderedSections > 0 ? 'pt-3 mt-3 border-t border-white/5' : '' }}">
                        <div class="px-3 mb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            {{ $section['title'] }}
                        </div>
                @elseif ($rj_renderedSections > 0)
                    <div class="pt-3 mt-3 border-t border-white/5" role="separator"></div>
                @endif

                @foreach ($section['items'] as $item)
                     @php
                        $hasChildren = !empty($item['children']);
                        $itemUrl = $item['url'] ?? ($hasChildren ? $item['children'][0]['url'] : '#');

                        $hasActiveChild = false;
                        if ($hasChildren) {
                            foreach ($item['children'] as $child) {
                                if (!empty($child['route']) && request()->routeIs($child['route'])) {
                                    $hasActiveChild = true;
                                    break;
                                }
                            }
                        }
                        $isParentActive = ($item['active'] ?? false) || $hasActiveChild;

                        $rj_navLabel = $item['label'] ?? '';
                        if ($rj_navLabel === __('Posts') && isset($rj_isPost)) {
                            $isParentActive = $rj_isPost;
                        } elseif ($rj_navLabel === __('Pages') && isset($rj_isPage)) {
                            $isParentActive = $rj_isPage;
                        }
                    @endphp

                    @if ($hasChildren)
                        @if ($isParentActive)
                            <div>
                                <a href="{{ $itemUrl }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition bg-white/10 text-white">
                                    <span class="w-5 h-5 flex-shrink-0 flex items-center justify-center text-current">{!! $item['icon'] !!}</span>
                                    <span>{{ $item['label'] }}</span>
                                </a>
                                <div class="mt-1 space-y-0.5 ms-4 border-s border-white/10 ps-2">
                                    @foreach ($item['children'] as $child)
                                        @php $childActive = !empty($child['route']) && request()->routeIs($child['route']); @endphp
                                        <a href="{{ $child['url'] }}"
                                           class="block px-3 py-1.5 rounded-lg text-sm transition {{ $childActive ? 'text-white bg-white/10' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="relative"
                                 x-data="{
                                     open: false,
                                     top: 0,
                                     timer: null,
                                     show(el) {
                                         clearTimeout(this.timer);
                                         this.open = true;
                                         const r = el.getBoundingClientRect();
                                         this.top = r.top;
                                         this.$nextTick(() => {
                                             const h = this.$refs.fly ? this.$refs.fly.offsetHeight : 0;
                                             this.top = Math.max(8, Math.min(r.top, window.innerHeight - h - 8));
                                         });
                                     },
                                     hide() {
                                         this.timer = setTimeout(() => { this.open = false; }, 150);
                                     },
                                     keep() {
                                         clearTimeout(this.timer);
                                     }
                                 }"
                                 @mouseenter="show($el)"
                                 @mouseleave="hide()">

                                <a href="{{ $itemUrl }}" class="flex items-center gap-3 px-3 py-2 rounded-lg transition hover:bg-white/5 hover:text-white">
                                    <span class="w-5 h-5 flex-shrink-0 flex items-center justify-center text-current">{!! $item['icon'] !!}</span>
                                    <span>{{ $item['label'] }}</span>
                                </a>

                                <div x-show="open" x-cloak x-ref="fly"
                                     @mouseenter="keep()"
                                     @mouseleave="hide()"
                                     class="fixed z-[99999] ps-2"
                                     :style="`top:${top}px; inset-inline-start:16rem;`">
                                    <div class="min-w-[12rem] overflow-hidden rounded-lg border border-white/10 shadow-2xl py-2 text-sm bg-gradient-to-b from-rj-dark-1 via-rj-dark-2 to-rj-dark-1"
                                         style="background-color:#14121f;">
                                        <div class="px-4 pb-1.5 mb-1 border-b border-white/10 text-white font-semibold">{{ $item['label'] }}</div>
                                        @foreach ($item['children'] as $child)
                                            @php $childActive = !empty($child['route']) && request()->routeIs($child['route']); @endphp
                                            <a href="{{ $child['url'] }}"
                                               class="block px-4 py-1.5 transition {{ $childActive ? 'text-white bg-white/10' : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                                                {{ $child['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <a href="{{ $itemUrl }}"
                           class="flex items-center gap-3 px-3 py-2 rounded-lg transition {{ ($item['active'] ?? false) ? 'bg-gradient-to-r from-rj-purple/30 to-rj-pink/20 text-white border-s-2 border-rj-purple-light' : 'hover:bg-white/5 hover:text-white' }}">
                            <span class="w-5 h-5 flex-shrink-0 flex items-center justify-center text-current">{!! $item['icon'] !!}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach

                @if ($section['title'])
                    </div>
                @endif

                @php $rj_renderedSections++; @endphp
            @endif
        @endforeach
    </nav>

    <div class="p-3 border-t border-white/5 text-xs text-gray-500 flex items-center justify-between flex-shrink-0">
        <span>v{{ config('app.version', '1.0.0') }}</span>
        <a href="{{ route('home') }}" target="_blank" class="hover:text-white transition flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            {{ __('View Site') }}
        </a>
    </div>
</aside>

@unless ($rj_canNotif)
    <style>
        .rj-sh-q[href="{{ route('admin.notifications.index') }}"],
        .rj-pop > a[href="{{ route('admin.notifications.index') }}"] { display: none !important; }
    </style>
@endunless

<script>
    // Layout-dakı mobil menyu və axtarış məlumatını icazəyə görə süzülmüş siyahı ilə əvəz edir
    document.addEventListener('alpine:init', () => {
        const original = window.rjAdminShell;
        if (!original) return;

        window.rjAdminShell = () => {
            const shell = original();
            shell.mobTabs = @js($rj_mobTabs);
            shell.mobSections = @js($rj_mobSections);
            shell.menuIndex = @js($rj_searchIndex);

            const loadRecent = shell.loadRecent;
            shell.loadRecent = function () {
                loadRecent.call(this);
                this.recent = this.recent.filter(r => this.menuIndex.some(m => m.url === r.url));
            };

            return shell;
        };
    }, { once: true });
</script>
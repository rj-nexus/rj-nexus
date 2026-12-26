@extends('admin.layouts.app')

@section('title', 'Le Bistro Menu')

@section('content')
@php
    $paths = [
        'plus'  => 'M12 4v16m8-8H4',
        'check' => 'M5 13l4 4L19 7',
        'ok'    => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'book'  => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
        'grid'  => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
        'tag'   => 'M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3zM6 6h.008v.008H6V6z',
        'star'  => 'M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9z',
        'image' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z',
        'edit'  => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
        'trash' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3',
    ];
    $i = fn ($n) => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $paths[$n] . '"/></svg>';

    $create = route('admin.le-bistro.menu.create');
    $newCat = route('admin.le-bistro.categories.create');
    $tagsUrl = route('admin.le-bistro.tags.index');
@endphp

<div class="lbm" x-data="{ tab: 'items' }">
    <header class="lbm-head">
        <div>
            <h2>Le Bistro Menu</h2>
            <p class="lbm-muted">{{ __('Manage your restaurant menu, categories, and tags.') }}</p>
        </div>
        <nav class="lbm-actions">
            <a href="{{ $create }}" class="lbm-btn" style="--c:#8a6d2f">{!! $i('plus') !!}{{ __('Add Dish') }}</a>
            <a href="{{ $newCat }}" class="lbm-btn" style="--c:#8b2635">{!! $i('grid') !!}{{ __('Add Group') }}</a>
            <a href="{{ $tagsUrl }}" class="lbm-btn" style="--c:#7c3aed">{!! $i('tag') !!}{{ __('Add Label') }}</a>
        </nav>
    </header>

    @if(session('success'))
        <div class="lbm-alert" role="alert">{!! $i('check') !!}<span>{{ session('success') }}</span></div>
    @endif

    <div class="lbm-stats">
        @foreach([
            ['items', 'book', __('Menu Items')], ['categories', 'grid', __('Categories')], ['tags', 'tag', __('Tags')],
            ['available', 'ok', __('Available')], ['featured', 'star', __('Featured')],
        ] as [$key, $icon, $label])
            <div class="lbm-stat">{!! $i($icon) !!}<div><b>{{ $stats[$key] }}</b><span>{{ $label }}</span></div></div>
        @endforeach
    </div>

    <div class="lbm-panel">
        <div class="lbm-tabs" role="tablist">
            @foreach(['items' => __('Menu Items'), 'categories' => __('Categories'), 'tags' => __('Tags')] as $key => $label)
                <button type="button" role="tab" @click="tab = '{{ $key }}'" :class="{ 'on': tab === '{{ $key }}' }" :aria-selected="tab === '{{ $key }}'">{{ $label }}</button>
            @endforeach
        </div>

        {{-- Items --}}
        <div x-show="tab === 'items'" class="lbm-body">
            @forelse($recentItems as $item)
                <div class="lbm-row">
                    <div class="lbm-pic">
                        @if($item->image)<img src="{{ asset($item->image) }}" alt="" loading="lazy">@else{!! $i('image') !!}@endif
                    </div>
                    <div class="lbm-info">
                        <h3>{{ $item->name() }} @if($item->is_featured)<span class="lbm-star">★</span>@endif</h3>
                        <div class="lbm-muted">
                            {{ collect([$item->category?->name(), $item->calories ? $item->calories.' kcal' : null])->filter()->join(' · ') }}
                        </div>
                        <div class="lbm-meta">
                            <strong>${{ number_format($item->price, 2) }}</strong>
                            <span class="lbm-status {{ $item->is_available ? 'ok' : '' }}">{{ $item->is_available ? __('Available') : __('Hidden') }}</span>
                        </div>
                    </div>
                    <div class="lbm-tools">
                        <a href="{{ route('admin.le-bistro.menu.edit', $item) }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">{!! $i('edit') !!}</a>
                        <form method="POST" action="{{ route('admin.le-bistro.menu.destroy', $item) }}" onsubmit="return confirm(@js(__('Are you sure you want to delete this item?')))">
                            @csrf @method('DELETE')
                            <button type="submit" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">{!! $i('trash') !!}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="lbm-empty">
                    <h3>{{ __('No menu items yet') }}</h3>
                    <p>{{ __('Get started by creating your first dish or drink.') }}</p>
                    <a href="{{ $create }}" class="lbm-btn">{{ __('Create First Item') }}</a>
                </div>
            @endforelse
            @if($recentItems->isNotEmpty())<a href="{{ $create }}" class="lbm-more">{{ __('Add More Items') }} →</a>@endif
        </div>

        {{-- Categories --}}
        <div x-show="tab === 'categories'" x-cloak class="lbm-body">
            <div class="lbm-cards">
                @foreach($categories as $category)
                    <div class="lbm-card">
                        <div class="lbm-card-top">
                            <div class="lbm-pic">
                                @if($category->icon)<img src="{{ asset($category->icon) }}" alt="" loading="lazy">@else{!! $i('image') !!}@endif
                            </div>
                            <div class="lbm-info"><h3>{{ $category->name() }}</h3></div>
                            <div class="lbm-tools">
                                <a href="{{ route('admin.le-bistro.categories.edit', $category) }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">{!! $i('edit') !!}</a>
                                <form method="POST" action="{{ route('admin.le-bistro.categories.destroy', $category) }}" onsubmit="return confirm(@js(__('Are you sure you want to delete this category?')))">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">{!! $i('trash') !!}</button>
                                </form>
                            </div>
                        </div>
                        @if($category->description())<p class="lbm-muted lbm-clamp">{{ $category->description() }}</p>@endif
                        <div class="lbm-meta">
                            <span class="lbm-muted">{{ $category->items->count() }} {{ __('items') }}</span>
                            <span class="lbm-status {{ $category->is_active ? 'ok' : '' }}">{{ $category->is_active ? __('Active') : __('Inactive') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($categories->isEmpty())
                <div class="lbm-empty">
                    <h3>{{ __('No categories yet') }}</h3>
                    <p>{{ __('Create your first category to organize menu items.') }}</p>
                    <a href="{{ $newCat }}" class="lbm-btn">{{ __('Create First Category') }}</a>
                </div>
            @else
                <a href="{{ $newCat }}" class="lbm-more">{{ __('Add More Categories') }} →</a>
            @endif
        </div>

        {{-- Tags --}}
        <div x-show="tab === 'tags'" x-cloak class="lbm-body">
            <div class="lbm-cards">
                @foreach($tags as $tag)
                    <div class="lbm-card">
                        <div class="lbm-card-top">
                            <div class="lbm-pic" style="background:{{ $tag->color }};color:#fff">
                                @if($tag->icon)<img src="{{ asset($tag->icon) }}" alt="" loading="lazy">@else<b>{{ mb_strtoupper(mb_substr($tag->name(), 0, 1)) }}</b>@endif
                            </div>
                            <div class="lbm-info"><h3>{{ $tag->name() }}</h3><div class="lbm-muted">{{ $tag->slug }}</div></div>
                            <div class="lbm-tools">
                                <a href="{{ $tagsUrl }}" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">{!! $i('edit') !!}</a>
                                <form method="POST" action="{{ route('admin.le-bistro.tags.destroy', $tag) }}" onsubmit="return confirm(@js(__('Are you sure you want to delete this tag?')))">
                                    @csrf @method('DELETE')
                                    <button type="submit" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">{!! $i('trash') !!}</button>
                                </form>
                            </div>
                        </div>
                        <div class="lbm-meta">
                            <span class="lbm-muted">{{ $tag->items->count() }} {{ __('items') }}</span>
                            <span class="lbm-status {{ $tag->is_active ? 'ok' : '' }}">{{ $tag->is_active ? __('Active') : __('Inactive') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($tags->isEmpty())
                <div class="lbm-empty">
                    <h3>{{ __('No tags yet') }}</h3>
                    <p>{{ __('Create tags to label your menu items.') }}</p>
                    <a href="{{ $tagsUrl }}" class="lbm-btn">{{ __('Create First Tag') }}</a>
                </div>
            @else
                <a href="{{ $tagsUrl }}" class="lbm-more">{{ __('Manage All Tags') }} →</a>
            @endif
        </div>
    </div>

    <div class="lbm-banner">
        <h3>{{ __('Le Bistro Menu System') }}</h3>
        <p>{{ __('Create a beautiful, multi-language menu for your restaurant. Add dishes, organize by categories, and tag items with special labels like Halal, Vegan, or Spicy.') }}</p>
        <div class="lbm-banner-links">
            <a href="{{ $create }}">{{ __('New Item') }}</a>
            <a href="{{ $newCat }}">{{ __('Manage Categories') }}</a>
            <a href="{{ $tagsUrl }}">{{ __('Manage Tags') }}</a>
        </div>
    </div>
</div>

<style>
    /* Bütün selektorlar .lbm ilə başlayır: saytın qalanına təsir etmir */
    .lbm { display: flex; flex-direction: column; gap: 20px; min-width: 0; color: #1f2937; }
    .lbm *, .lbm *::before, .lbm *::after { box-sizing: border-box; }
    .lbm [x-cloak] { display: none !important; }
    .lbm h2, .lbm h3, .lbm p { margin: 0; }
    .lbm h2 { font-size: 24px; font-weight: 700; }
    .lbm h3 { font-size: 15px; font-weight: 600; overflow-wrap: anywhere; }
    .lbm svg { width: 20px; height: 20px; flex-shrink: 0; }
    .lbm .lbm-muted { font-size: 13px; color: #6b7280; }

    .lbm .lbm-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 14px; }
    .lbm .lbm-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .lbm .lbm-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px; padding: 8px 18px; border-radius: 10px; background: var(--c, #8a6d2f); color: #fff; font-size: 14px; font-weight: 600; text-align: center; }
    .lbm .lbm-alert { display: flex; gap: 10px; padding: 12px 14px; border-radius: 10px; background: #ecfdf5; color: #065f46; font-size: 14px; }

    .lbm .lbm-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; }
    .lbm .lbm-stat, .lbm .lbm-panel, .lbm .lbm-card { background: #fff; border: 1px solid #e8e6e1; border-radius: 14px; }
    .lbm .lbm-stat { display: flex; align-items: center; gap: 12px; padding: 14px; color: #8a6d2f; }
    .lbm .lbm-stat b { display: block; font-size: 22px; line-height: 1.2; color: #111827; }
    .lbm .lbm-stat span { font-size: 12px; color: #6b7280; }

    .lbm .lbm-tabs { display: flex; gap: 4px; padding: 6px; border-bottom: 1px solid #e8e6e1; }
    .lbm .lbm-tabs button { min-height: 42px; padding: 8px 18px; border: 0; border-radius: 9px; background: none; font-size: 14px; font-weight: 600; color: #6b7280; cursor: pointer; }
    .lbm .lbm-tabs button.on { background: #f6f0e1; color: #755b23; }
    .lbm .lbm-body { padding: 16px; }

    .lbm .lbm-row { display: flex; align-items: center; gap: 12px; padding: 12px 0; border-bottom: 1px solid #f0efeb; }
    .lbm .lbm-pic { width: 56px; height: 56px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; border-radius: 12px; background: #f3f4f6; color: #9ca3af; }
    .lbm .lbm-pic img { width: 100%; height: 100%; object-fit: cover; }
    .lbm .lbm-info { flex: 1; min-width: 0; }
    .lbm .lbm-star { color: #f59e0b; }
    .lbm .lbm-meta { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; margin-top: 6px; font-size: 14px; }
    .lbm .lbm-row .lbm-meta { justify-content: flex-start; }
    .lbm .lbm-status { padding: 2px 9px; border-radius: 99px; background: #f3f4f6; color: #4b5563; font-size: 12px; }
    .lbm .lbm-status.ok { background: #ecfdf5; color: #047857; }

    .lbm .lbm-tools { display: flex; gap: 4px; flex-shrink: 0; }
    .lbm .lbm-tools form { margin: 0; }
    .lbm .lbm-tools a, .lbm .lbm-tools button { display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border: 0; border-radius: 10px; background: #f7f7f5; color: #4b5563; cursor: pointer; }
    .lbm .lbm-tools button { color: #b91c1c; }

    .lbm .lbm-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 280px), 1fr)); gap: 12px; }
    .lbm .lbm-card { padding: 14px; min-width: 0; }
    .lbm .lbm-card-top { display: flex; align-items: center; gap: 10px; }
    .lbm .lbm-card-top .lbm-pic { width: 46px; height: 46px; }
    .lbm .lbm-clamp { margin-top: 10px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .lbm .lbm-more { display: block; margin-top: 14px; padding: 10px; text-align: center; color: #755b23; font-size: 14px; font-weight: 600; }
    .lbm .lbm-empty { padding: 32px 8px; text-align: center; }
    .lbm .lbm-empty p { margin: 6px 0 16px; color: #6b7280; }

    .lbm .lbm-banner { padding: 22px; border-radius: 14px; color: #fff; background: linear-gradient(120deg, #8a6d2f, #8b2635); }
    .lbm .lbm-banner p { margin: 6px 0 14px; font-size: 14px; max-width: 70ch; }
    .lbm .lbm-banner-links { display: flex; flex-wrap: wrap; gap: 8px; }
    .lbm .lbm-banner-links a { padding: 9px 14px; border-radius: 9px; background: rgba(255, 255, 255, .18); color: #fff; font-size: 13px; font-weight: 600; }

    @media (max-width: 1024px) {
        .lbm .lbm-stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 640px) {
        .lbm h2 { font-size: 20px; }
        .lbm .lbm-actions { display: grid; grid-template-columns: 1fr 1fr; width: 100%; }
        .lbm .lbm-actions a:first-child { grid-column: 1 / -1; }
        .lbm .lbm-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .lbm .lbm-stat:last-child { grid-column: 1 / -1; }
        .lbm .lbm-tabs button { flex: 1; padding: 8px 4px; font-size: 13px; }
        .lbm .lbm-body { padding: 12px; }
        .lbm .lbm-row .lbm-tools { flex-direction: column; }
    }
</style>
@endsection
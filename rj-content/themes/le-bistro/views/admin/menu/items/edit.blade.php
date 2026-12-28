@extends('admin.layouts.app')

@section('title', __('Edit Menu Item'))

@section('content')
@php
    $localeList = collect($locales)->values();
    $currentLocale = app()->getLocale();
    $requiredLocale = $localeList->contains($currentLocale) ? $currentLocale : ($localeList->first() ?? $currentLocale);
    $errorLocale = $localeList->first(fn ($l) => $errors->has("translations.{$l}.name") || $errors->has("translations.{$l}.description"));

    $flagUrl = function (string $code) {
        $names = array_unique([
            $code,
            strtolower($code),
            str_replace('_', '-', strtolower($code)),
            strtolower(preg_split('/[-_]/', $code)[0]),
        ]);
        foreach ($names as $n) {
            foreach (['svg', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'avif'] as $e) {
                if (file_exists(public_path("images/flags/{$n}.{$e}"))) {
                    return asset("images/flags/{$n}.{$e}");
                }
            }
        }
        return null;
    };
@endphp

<div class="cc" x-data="menuItemEditForm(@js($errorLocale ?? $requiredLocale), @js($item->image ? asset($item->image) : ''))" @pageshow.window="submitting = false">

    <div class="cc-head">
        <a href="{{ route('admin.le-bistro.menu') }}" class="cc-back" aria-label="{{ __('Back') }}">←</a>
        <div class="cc-title">
            <h2>{{ __('Edit Menu Item') }}</h2>
            <p>{{ $item->name() }}</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="cc-errors" role="alert">
            @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    <form x-ref="form" method="POST" action="{{ route('admin.le-bistro.menu.update', $item) }}" enctype="multipart/form-data" novalidate @submit="onSubmit($event)">
        @csrf
        @method('PUT')
        <div class="cc-grid">
            <div class="cc-side">
                <div class="cc-card">
                    <div class="cc-langbar">
                        <button type="button" class="cc-arrow" x-show="overflow" x-cloak :disabled="!canL" @click="go(-1)" aria-label="{{ __('Previous') }}">‹</button>

                        <div class="cc-tabs" x-ref="tabs" role="tablist"
                             @scroll.passive="update()"
                             @wheel="wheel($event)"
                             @pointerdown="start($event)"
                             @pointermove.window="drag($event)"
                             @pointerup.window="down = false"
                             @pointercancel.window="down = false"
                             @click.capture="if (moved) { $event.stopPropagation(); moved = false }"
                             @dragstart.prevent>
                            @foreach($localeList as $locale)
                                @php($flag = $flagUrl($locale))
                                <button type="button" role="tab" class="cc-tab" data-tab="{{ $locale }}"
                                        @click="activeTab = @js($locale)"
                                        :class="{ 'on': activeTab === @js($locale) }"
                                        :aria-selected="activeTab === @js($locale)">
                                    @if($flag)
                                        <img src="{{ $flag }}" alt="" class="cc-flag">
                                    @else
                                        <span class="cc-flag">{{ strtoupper(substr($locale, 0, 2)) }}</span>
                                    @endif
                                    <span>{{ rj_lang_name($locale) }}</span>
                                    <small>{{ strtoupper($locale) }}</small>
                                    @if ($errors->has("translations.{$locale}.name") || $errors->has("translations.{$locale}.description") || $errors->has("translations.{$locale}.ingredients") || $errors->has("translations.{$locale}.allergens") || $errors->has("translations.{$locale}.preparation"))
                                        <i class="cc-dot"></i>
                                    @endif
                                </button>
                            @endforeach
                        </div>

                        <button type="button" class="cc-arrow" x-show="overflow" x-cloak :disabled="!canR" @click="go(1)" aria-label="{{ __('Next') }}">›</button>
                    </div>

                    @foreach($localeList as $locale)
                        @php($trans = $item->translations->firstWhere('locale', $locale))
                        <div x-show="activeTab === @js($locale)" x-cloak class="cc-fields">
                            <label>
                                <span>{{ __('Name') }} @if ($locale === $requiredLocale)<b>*</b>@endif</span>
                                <input type="text" name="translations[{{ $locale }}][name]" value="{{ old("translations.{$locale}.name", $trans?->name) }}"
                                       data-locale="{{ $locale }}" @if ($locale === $requiredLocale) data-required="1" @endif>
                                @error("translations.{$locale}.name")<em>{{ $message }}</em>@enderror
                            </label>
                            <label>
                                <span>{{ __('Description') }}</span>
                                <textarea name="translations[{{ $locale }}][description]" rows="3">{{ old("translations.{$locale}.description", $trans?->description) }}</textarea>
                                @error("translations.{$locale}.description")<em>{{ $message }}</em>@enderror
                            </label>
                            <label>
                                <span>{{ __('Ingredients') }}</span>
                                <textarea name="translations[{{ $locale }}][ingredients]" rows="3" placeholder="{{ __('e.g. Tomato, Basil, Mozzarella...') }}">{{ old("translations.{$locale}.ingredients", $trans?->ingredients ?? $item->ingredients($locale)) }}</textarea>
                                @error("translations.{$locale}.ingredients")<em>{{ $message }}</em>@enderror
                            </label>
                            <label>
                                <span>{{ __('Allergens') }}</span>
                                <textarea name="translations[{{ $locale }}][allergens]" rows="2" placeholder="{{ __('e.g. Gluten, Dairy, Nuts...') }}">{{ old("translations.{$locale}.allergens", $trans?->allergens ?? $item->allergens($locale)) }}</textarea>
                                @error("translations.{$locale}.allergens")<em>{{ $message }}</em>@enderror
                            </label>
                            <label>
                                <span>{{ __('Preparation Notes') }}</span>
                                <textarea name="translations[{{ $locale }}][preparation]" rows="2" placeholder="{{ __('Chef notes, serving suggestions...') }}">{{ old("translations.{$locale}.preparation", $trans?->preparation ?? $item->preparation($locale)) }}</textarea>
                                @error("translations.{$locale}.preparation")<em>{{ $message }}</em>@enderror
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="cc-side">
                <div class="cc-card cc-fields">
                    <h3>{{ __('Item Image') }}</h3>
                    <div class="cc-preview" x-show="imagePreview" x-cloak>
                        <img :src="imagePreview" alt="">
                        <button type="button" @click="imagePreview = ''; $refs.file.value = ''" aria-label="{{ __('Remove') }}">×</button>
                    </div>
                    <button type="button" class="cc-drop" x-show="!imagePreview" @click="$refs.file.click()">
                        <span>{{ __('Click to upload image') }}</span>
                    </button>
                    <input type="file" name="image" x-ref="file" hidden accept="image/*"
                           @change="imagePreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : ''">
                </div>

                <div class="cc-card cc-fields">
                    <h3>{{ __('Pricing') }}</h3>
                    <div class="cc-two">
                        @foreach([
                            ['price', __('Price').' *', '0.01', 'decimal'],
                            ['old_price', __('Old Price'), '0.01', 'decimal'],
                            ['calories', __('Calories (kcal)'), '1', 'numeric'],
                            ['weight', __('Weight (g)'), '1', 'numeric'],
                        ] as [$field, $label, $step, $mode])
                            <label>
                                <span>{{ $label }}</span>
                                <input type="number" name="{{ $field }}" step="{{ $step }}" inputmode="{{ $mode }}" value="{{ old($field, $item->$field) }}"
                                       @if($field === 'price') data-required="1" @endif>
                                @error($field)<em>{{ $message }}</em>@enderror
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="cc-card cc-fields">
                    <h3>{{ __('Organization') }}</h3>
                    <label>
                        <span>{{ __('Category') }}</span>
                        <select name="category_id">
                            <option value="">{{ __('— Select Category —') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id) == $cat->id)>{{ $cat->name() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <h3>{{ __('Tags') }}</h3>
                    @if($tags->isEmpty())
                        <p>{{ __('No tags available. Create tags first.') }}</p>
                    @else
                        @php($selectedTags = old('tags', $item->tags->pluck('id')->toArray()))
                        <div class="cc-tags">
                            @foreach($tags as $tag)
                                <label class="cc-tag">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags))>
                                    <span style="background:{{ $tag->color }}20;color:{{ $tag->color }}">{{ $tag->name() }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="cc-card cc-fields">
                    <h3>{{ __('Settings') }}</h3>
                    @foreach(['is_available' => __('Available'), 'is_featured' => __('Featured'), 'is_recommended' => __('Recommended')] as $field => $label)
                        <label class="cc-check">
                            <span>{{ $label }}</span>
                            <input type="hidden" name="{{ $field }}" value="0">
                            <input type="checkbox" name="{{ $field }}" value="1" @checked(old($field, $item->$field))>
                        </label>
                    @endforeach
                    <label>
                        <span>{{ __('Sort Order') }}</span>
                        <input type="number" name="sort_order" inputmode="numeric" value="{{ old('sort_order', $item->sort_order) }}">
                    </label>
                </div>
            </div>
        </div>

        <div class="cc-bar">
            <a href="{{ route('admin.le-bistro.menu') }}" class="cc-btn">{{ __('Cancel') }}</a>
            <button type="submit" class="cc-btn cc-save" :disabled="submitting"
                    x-text="submitting ? @js(__('Saving...')) : @js(__('Update Item'))">{{ __('Update Item') }}</button>
        </div>
    </form>
</div>

<style>
    .cc { --cc-nav: 0px; --cc-gold: #8a6d2f; display: flex; flex-direction: column; gap: 16px; width: 100%; max-width: 100%; min-width: 0; color: #1f2937; }
    .cc *, .cc *::before, .cc *::after { box-sizing: border-box; }
    .cc [x-cloak] { display: none !important; }
    .cc h2, .cc h3, .cc p { margin: 0; }
    .cc h2 { font-size: 22px; font-weight: 700; }
    .cc h3 { font-size: 15px; font-weight: 600; }

    .cc .cc-head { display: flex; align-items: center; gap: 10px; }
    .cc .cc-back { display: flex; align-items: center; justify-content: center; width: 44px; height: 44px; flex-shrink: 0; border-radius: 10px; background: #f3f4f6; font-size: 20px; }
    .cc .cc-title { min-width: 0; }
    .cc .cc-title p { font-size: 13px; color: #6b7280; }
    .cc .cc-errors { padding: 12px 14px; border-radius: 10px; background: #fef2f2; color: #991b1b; font-size: 13px; }

    .cc .cc-grid { display: grid; grid-template-columns: minmax(0, 1fr); gap: 16px; }
    .cc .cc-side { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
    .cc .cc-card { min-width: 0; background: #fff; border: 1px solid #e8e6e1; border-radius: 14px; }

    .cc .cc-langbar { contain: inline-size; display: flex; align-items: center; gap: 6px; width: 100%; padding: 8px; border-bottom: 1px solid #e8e6e1; }
    .cc .cc-tabs { position: relative; display: flex; flex: 1 1 0; min-width: 0; gap: 6px; overflow-x: auto; overflow-y: hidden; scrollbar-width: none; overscroll-behavior-x: contain; touch-action: pan-x pan-y; cursor: grab; user-select: none; }
    .cc .cc-tabs::-webkit-scrollbar { display: none; }
    .cc .cc-tab { display: inline-flex; flex: 0 0 auto; align-items: center; gap: 7px; height: 42px; padding: 0 14px; border: 1px solid #e8e6e1; border-radius: 10px; background: #fff; font-size: 13px; font-weight: 600; color: #6b7280; white-space: nowrap; cursor: pointer; }
    .cc .cc-tab.on { border-color: var(--cc-gold); background: #f8f3e6; color: #6f5620; }
    .cc .cc-tab small { font-size: 10px; opacity: .7; }
    .cc .cc-flag { display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; object-fit: cover; background: #e5e7eb; font-size: 8px; }
    .cc .cc-dot { width: 7px; height: 7px; border-radius: 50%; background: #ef4444; }
    .cc .cc-arrow { flex: 0 0 34px; height: 42px; border: 1px solid #e8e6e1; border-radius: 10px; background: #fff; font-size: 20px; cursor: pointer; }
    .cc .cc-arrow:disabled { opacity: .3; cursor: default; }

    .cc .cc-fields { display: flex; flex-direction: column; gap: 14px; padding: 16px; }
    .cc .cc-fields label { display: flex; flex-direction: column; gap: 6px; margin: 0; font-size: 13px; font-weight: 600; }
    .cc .cc-fields b, .cc .cc-fields em { color: #ef4444; }
    .cc .cc-fields em { font-style: normal; font-weight: 400; font-size: 12px; }
    .cc input[type="text"], .cc input[type="number"], .cc select, .cc textarea { width: 100%; min-height: 44px; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 16px; font-weight: 400; background: #fff; }
    .cc .cc-fields label.cc-check { flex-direction: row; align-items: center; justify-content: space-between; min-height: 44px; }
    .cc .cc-check input[type="checkbox"] { width: 22px; height: 22px; accent-color: var(--cc-gold); }

    .cc .cc-drop { display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 24px 12px; border: 2px dashed #d1d5db; border-radius: 12px; background: none; font-size: 13px; color: #6b7280; cursor: pointer; }
    .cc .cc-preview { position: relative; width: 100%; max-width: 220px; margin: 0 auto; aspect-ratio: 1; }
    .cc .cc-preview img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; }
    .cc .cc-preview button { position: absolute; top: 8px; right: 8px; width: 36px; height: 36px; border: 0; border-radius: 50%; background: #dc2626; color: #fff; font-size: 20px; cursor: pointer; }

    .cc .cc-bar { position: sticky; bottom: 16px; z-index: 30; display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px; padding: 10px; background: #fff; border: 1px solid #e8e6e1; border-radius: 14px; box-shadow: 0 8px 24px rgba(0, 0, 0, .08); }
    .cc .cc-btn { display: inline-flex; align-items: center; justify-content: center; height: 44px; padding: 0 20px; border: 1px solid #d1d5db; border-radius: 10px; background: #fff; color: #374151; font-size: 14px; font-weight: 600; cursor: pointer; }
    .cc .cc-save { border: 0; background: linear-gradient(90deg, #8a6d2f, #8b2635); color: #fff; }
    .cc .cc-save:disabled { opacity: .5; }

    .cc .cc-two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; align-items: end; }
    .cc .cc-tags { max-height: 220px; overflow-y: auto; padding: 4px 10px; border: 1px solid #e8e6e1; border-radius: 10px; }
    .cc .cc-fields label.cc-tag { flex-direction: row; align-items: center; gap: 10px; min-height: 44px; }
    .cc .cc-tag input { width: 20px; height: 20px; accent-color: var(--cc-gold); }
    .cc .cc-tag span { padding: 3px 9px; border-radius: 6px; font-size: 12px; }

    @media (min-width: 1025px) {
        .cc .cc-grid { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); align-items: start; }
    }

    @media (max-width: 1024px) {
        .cc { --cc-nav: 68px; padding-bottom: calc(var(--cc-nav) + env(safe-area-inset-bottom, 0px)); }
        .cc .cc-bar { bottom: calc(var(--cc-nav) + env(safe-area-inset-bottom, 0px) + 8px); }
        .cc .cc-btn { flex: 1; min-width: 0; padding: 0 10px; }
    }
</style>

<script>
function menuItemEditForm(initialTab, initialImage) {
    return {
        activeTab: initialTab,
        imagePreview: initialImage,
        submitting: false,
        overflow: false,
        canL: false,
        canR: false,
        down: false,
        moved: false,
        startX: 0,
        startLeft: 0,

        init() {
            this.$nextTick(() => {
                new ResizeObserver(() => this.update()).observe(this.$refs.tabs);
                this.reveal();
                this.update();
            });
            this.$watch('activeTab', () => this.$nextTick(() => this.reveal()));
        },
        update() {
            const e = this.$refs.tabs;
            const max = e.scrollWidth - e.clientWidth;
            this.overflow = max > 2;
            this.canL = e.scrollLeft > 2;
            this.canR = e.scrollLeft < max - 2;
        },
        go(dir) {
            this.$refs.tabs.scrollBy({ left: dir * Math.max(140, this.$refs.tabs.clientWidth * 0.6), behavior: 'smooth' });
        },
        reveal() {
            const e = this.$refs.tabs;
            const tab = e.querySelector('[data-tab="' + this.activeTab + '"]');
            if (tab) e.scrollTo({ left: tab.offsetLeft - (e.clientWidth - tab.offsetWidth) / 2, behavior: 'smooth' });
        },
        wheel(ev) {
            if (!this.overflow || Math.abs(ev.deltaX) > Math.abs(ev.deltaY)) return;
            if ((ev.deltaY < 0 && !this.canL) || (ev.deltaY > 0 && !this.canR)) return;
            ev.preventDefault();
            this.$refs.tabs.scrollLeft += ev.deltaY;
        },
        start(ev) {
            this.moved = false;
            if (ev.pointerType !== 'mouse' || ev.button !== 0) return;
            this.down = true;
            this.startX = ev.clientX;
            this.startLeft = this.$refs.tabs.scrollLeft;
        },
        drag(ev) {
            if (!this.down) return;
            const dx = ev.clientX - this.startX;
            if (Math.abs(dx) > 5) this.moved = true;
            if (this.moved) this.$refs.tabs.scrollLeft = this.startLeft - dx;
        },
        onSubmit(e) {
            if (this.submitting) return e.preventDefault();
            const empty = [...this.$refs.form.querySelectorAll('[data-required]')].find(el => !el.value.trim());
            if (empty) {
                e.preventDefault();
                if (empty.dataset.locale) this.activeTab = empty.dataset.locale;
                this.$nextTick(() => {
                    empty.focus();
                    empty.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
                return;
            }
            this.submitting = true;
        },
    };
}
</script>
@endsection
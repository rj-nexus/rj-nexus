@extends('admin.layouts.app')

@section('title', __('Menu Tags'))

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.le-bistro.menu') }}" class="text-gray-400 hover:text-gray-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ __('Menu Tags') }}</h2>
                <p class="text-sm text-gray-500 mt-1">{{ __('Create tags to label your menu items (Halal, Spicy, Vegan, etc.).') }}</p>
            </div>
        </div>
        <button type="button" onclick="openCreateModal()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg text-white text-sm font-semibold hover:opacity-90 transition shadow-md" style="background-color: #7c3aed;">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            {{ __('Add Tag') }}
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded-r-lg flex items-center gap-3" role="alert">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-r-lg" role="alert">
            <ul class="text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tags Grid --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
        @if($tags->isEmpty())
            <div class="p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                <h3 class="text-lg font-medium text-gray-900 mb-1">{{ __('No tags yet') }}</h3>
                <p class="text-gray-500 mb-6">{{ __('Create your first tag to label menu items.') }}</p>
                <button type="button" onclick="openCreateModal()" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-white text-sm font-medium hover:opacity-90 transition" style="background-color: #7c3aed;">
                    {{ __('Create First Tag') }}
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-6">
                @foreach($tags as $tag)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition group">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center gap-3">
                                @if($tag->icon)
                                    <img src="{{ asset($tag->icon) }}" alt="" class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-lg" style="background-color: {{ $tag->color }}">
                                        {{ strtoupper(substr($tag->name(), 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h3 class="text-base font-semibold text-gray-900">{{ $tag->name() }}</h3>
                                    <span class="text-xs text-gray-500">{{ $tag->slug }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition">
                                <button type="button" onclick='openEditModal(@json($tag))' class="p-1.5 text-gray-400 hover:text-[#c9a961] hover:bg-[#c9a961]/10 rounded-lg transition" title="{{ __('Edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form method="POST" action="{{ route('admin.le-bistro.tags.destroy', $tag) }}" onsubmit="return confirm('{{ __('Are you sure?') }}')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="{{ __('Delete') }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-500">
                                {{ $tag->items->count() }} {{ __('items') }}
                            </span>
                            @if($tag->is_active)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded" style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $tag->color }}"></span> {{ __('Active') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-gray-50 text-gray-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> {{ __('Inactive') }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modal Form --}}
    <div id="tagModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform transition-all">
            <div class="sticky top-0 bg-white border-b border-gray-100 px-6 py-4 flex items-center justify-between z-10">
                <h3 id="modalTitle" class="text-lg font-bold text-gray-900">{{ __('Create Tag') }}</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition bg-gray-100 hover:bg-gray-200 rounded-full p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form id="tagForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="methodField"></div>

                <div class="p-6 space-y-6">
                    
                    {{-- Çoxdilli Tablar (Yeni Dizayn) --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('Translations') }}</label>
                        <div class="flex flex-wrap gap-2 mb-4" id="localeTabs">
                            @foreach($locales as $index => $locale)
                                <button type="button" onclick="switchLocaleTab('{{ $locale }}')"
                                        class="px-4 py-2 rounded-full text-sm font-medium transition border {{ $index === 0 ? 'bg-[#c9a961] text-white border-[#c9a961] shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-[#c9a961] hover:text-[#c9a961]' }}"
                                        data-locale="{{ $locale }}">
                                    <span class="uppercase text-xs font-bold mr-1 opacity-80">{{ $locale }}</span>
                                </button>
                            @endforeach
                        </div>

                        <div class="space-y-4 bg-gray-50 p-4 rounded-lg border border-gray-100">
                            @foreach($locales as $index => $locale)
                                <div id="localeContent-{{ $locale }}" class="space-y-4 {{ $index === 0 ? '' : 'hidden' }}">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                            {{ __('Tag Name') }} 
                                            @if($index === 0) <span class="text-red-500">*</span> @endif
                                            @if($index !== 0) <span class="text-xs text-gray-400 font-normal ml-1">({{ __('Leave empty to use base language') }})</span> @endif
                                        </label>
                                        <input type="text" 
                                               name="translations[{{ $locale }}][name]"
                                               class="w-full rounded-lg border-gray-300 focus:border-[#c9a961] focus:ring-[#c9a961] text-base font-medium bg-white"
                                               {{ $index === 0 ? 'required' : '' }}
                                               placeholder="{{ $index === 0 ? __('Enter name in') . ' ' . $locale : __('Optional') }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- İkon və Rəng --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Icon') }}</label>
                            <div class="space-y-3">
                                <div id="iconPreview" class="hidden relative rounded-lg overflow-hidden border border-gray-200 aspect-square bg-gray-50 flex items-center justify-center">
                                    <img id="iconPreviewImg" src="" class="w-full h-full object-cover">
                                    <button type="button" onclick="removeIcon()" class="absolute top-2 right-2 w-6 h-6 bg-red-600 text-white rounded-full flex items-center justify-center hover:bg-red-700 transition shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <div id="iconUpload" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#c9a961] hover:bg-[#c9a961]/5 transition cursor-pointer" onclick="document.getElementById('iconInput').click()">
                                    <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z"/></svg>
                                    <p class="text-sm text-gray-500 font-medium">{{ __('Click to upload icon') }}</p>
                                </div>
                                <input type="file" id="iconInput" name="icon" class="hidden" accept="image/*" onchange="previewIcon(this)">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">{{ __('Color') }}</label>
                            <div class="flex items-center gap-3 bg-gray-50 p-3 rounded-lg border border-gray-100">
                                <input type="color" id="colorPicker" name="color" value="#c9a961" class="w-12 h-12 rounded-lg border-0 cursor-pointer bg-transparent">
                                <input type="text" id="colorText" value="#c9a961" readonly class="flex-1 rounded-md border-gray-300 bg-white text-sm font-mono text-gray-600">
                            </div>
                            <p class="text-xs text-gray-400 mt-2">{{ __('Used for the tag badge background.') }}</p>
                        </div>
                    </div>

                    {{-- Active Toggle --}}
                    <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <div>
                            <span class="block text-sm font-medium text-gray-700">{{ __('Active') }}</span>
                            <span class="text-xs text-gray-400">{{ __('Show this tag on the frontend') }}</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" id="isActive" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#c9a961]/30 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#c9a961]"></div>
                        </label>
                    </div>
                </div>

                <div class="sticky bottom-0 bg-gray-50 border-t border-gray-100 px-6 py-4 flex items-center justify-end gap-3 rounded-b-xl">
                    <button type="button" onclick="closeModal()" class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 text-sm font-medium hover:bg-gray-100 transition">
                        {{ __('Cancel') }}
                    </button>
                    <button type="submit" class="px-6 py-2.5 rounded-lg text-white text-sm font-semibold hover:opacity-90 transition shadow-md flex items-center gap-2" style="background-color: #7c3aed;">
                        <span id="submitText">{{ __('Create Tag') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
let currentLocale = @js($locales[0]);
let editingTagId = null;

function openCreateModal() {
    editingTagId = null;
    document.getElementById('modalTitle').textContent = '{{ __('Create Tag') }}';
    document.getElementById('submitText').textContent = '{{ __('Create Tag') }}';
    document.getElementById('methodField').innerHTML = '';
    document.getElementById('tagForm').action = '{{ route('admin.le-bistro.tags.store') }}';
    
    document.getElementById('tagForm').reset();
    document.getElementById('colorPicker').value = '#c9a961';
    document.getElementById('colorText').value = '#c9a961';
    document.getElementById('isActive').checked = true;
    removeIcon();
    
    switchLocaleTab(currentLocale);
    document.getElementById('tagModal').classList.remove('hidden');
}

function openEditModal(tag) {
    editingTagId = tag.id;
    document.getElementById('modalTitle').textContent = '{{ __('Edit Tag') }}';
    document.getElementById('submitText').textContent = '{{ __('Update Tag') }}';
    document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
    document.getElementById('tagForm').action = '/admin/le-bistro/tags/' + tag.id;
    
    document.getElementById('colorPicker').value = tag.color || '#c9a961';
    document.getElementById('colorText').value = tag.color || '#c9a961';
    document.getElementById('isActive').checked = tag.is_active;
    
    if (tag.icon) {
        document.getElementById('iconPreviewImg').src = '{{ asset("") }}' + tag.icon;
        document.getElementById('iconPreview').classList.remove('hidden');
        document.getElementById('iconUpload').classList.add('hidden');
    } else {
        removeIcon();
    }
    
    @foreach($locales as $locale)
        const trans{{ $locale }} = tag.translations?.find(t => t.locale === '{{ $locale }}');
        const input{{ $locale }} = document.querySelector('input[name="translations[{{ $locale }}][name]"]');
        if (input{{ $locale }}) {
            input{{ $locale }}.value = trans{{ $locale }}?.name || '';
        }
    @endforeach
    
    switchLocaleTab(currentLocale);
    document.getElementById('tagModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('tagModal').classList.add('hidden');
}

function switchLocaleTab(locale) {
    currentLocale = locale;
    
    document.querySelectorAll('#localeTabs button').forEach(btn => {
        if (btn.dataset.locale === locale) {
            btn.className = 'px-4 py-2 rounded-full text-sm font-medium transition border bg-[#c9a961] text-white border-[#c9a961] shadow-sm';
        } else {
            btn.className = 'px-4 py-2 rounded-full text-sm font-medium transition border bg-white text-gray-600 border-gray-200 hover:border-[#c9a961] hover:text-[#c9a961]';
        }
    });
    
    @foreach($locales as $locale)
        document.getElementById('localeContent-{{ $locale }}').classList.add('hidden');
    @endforeach
    document.getElementById('localeContent-' + locale).classList.remove('hidden');
}

function previewIcon(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('iconPreviewImg').src = e.target.result;
            document.getElementById('iconPreview').classList.remove('hidden');
            document.getElementById('iconUpload').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeIcon() {
    document.getElementById('iconPreview').classList.add('hidden');
    document.getElementById('iconUpload').classList.remove('hidden');
    document.getElementById('iconInput').value = '';
}

document.getElementById('colorPicker').addEventListener('input', function(e) {
    document.getElementById('colorText').value = e.target.value;
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeModal();
});

document.getElementById('tagModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>
@endsection
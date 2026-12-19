@extends('admin.layouts.app')

@section('title', __('Upload Media'))

@section('content')
<div class="space-y-4 sm:space-y-6" x-data="mediaUpload()" @pageshow.window="uploading = false">

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.media.index') }}" class="text-gray-400 hover:text-gray-600 transition flex-shrink-0 p-1 -m-1" aria-label="{{ __('Back') }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div class="min-w-0">
            <h2 class="text-base font-semibold text-gray-900 truncate">{{ __('Upload Media') }}</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                <span class="sm:hidden">{{ __('Tap to select files.') }}</span>
                <span class="hidden sm:inline">{{ __('Drag and drop files, or click to browse.') }}</span>
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="space-y-4 sm:space-y-6" @submit="uploading = true">
        @csrf

        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-3 sm:p-6">

            <div @dragover.prevent="dragging = true"
                 @dragleave.prevent="dragging = false"
                 @drop.prevent="handleDrop($event)"
                 @click="$refs.fileInput.click()"
                 @keydown.enter.prevent="$refs.fileInput.click()"
                 @keydown.space.prevent="$refs.fileInput.click()"
                 tabindex="0" role="button"
                 :class="dragging ? 'border-rj-purple bg-rj-purple/5' : 'border-gray-300 hover:border-gray-400'"
                 class="border-2 border-dashed rounded-xl p-8 sm:p-12 text-center cursor-pointer transition focus:outline-none focus-visible:border-rj-purple">

                <input type="file" name="files[]" multiple x-ref="fileInput" @change="handleFiles($event.target.files)" class="hidden" accept="image/*,video/*,audio/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt">

                <div class="flex flex-col items-center">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-rj-purple/10 flex items-center justify-center mb-3 sm:mb-4">
                        <svg class="w-7 h-7 sm:w-8 sm:h-8 text-rj-purple" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    </div>
                    <p class="text-sm font-medium text-gray-900">
                        <span class="sm:hidden">{{ __('Tap to select files') }}</span>
                        <span class="hidden sm:inline">{{ __('Drop files here or click to browse') }}</span>
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ __('Maximum file size: 10 MB per file') }}</p>
                </div>
            </div>

            <div x-show="files.length > 0" x-cloak class="mt-4 sm:mt-6">
                <div class="flex items-center justify-between mb-3 gap-3">
                    <div class="text-sm font-medium text-gray-700">
                        <span x-text="files.length"></span> {{ __('file(s) selected') }}
                    </div>
                    <button type="button" @click="clearAll()" class="px-2 py-2 -mr-2 text-xs text-red-600 hover:underline">
                        {{ __('Clear all') }}
                    </button>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5 sm:gap-3">
                    <template x-for="(file, index) in files" :key="index">
                        <div class="relative rounded-lg overflow-hidden border border-gray-200 group bg-white">
                            <div class="aspect-square bg-gray-50 flex items-center justify-center overflow-hidden">
                                <template x-if="file.preview">
                                    <img :src="file.preview" alt="" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!file.preview">
                                    <div class="flex flex-col items-center justify-center p-3 text-center w-full">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <div class="text-[10px] text-gray-600 mt-2 truncate w-full" x-text="file.name"></div>
                                    </div>
                                </template>
                            </div>

                            <div class="p-2 bg-white">
                                <div class="text-xs text-gray-900 truncate" x-text="file.name" :title="file.name"></div>
                                <div class="text-[10px] text-gray-500 mt-0.5" x-text="file.size_human"></div>
                            </div>

                            <button type="button" @click="removeFile(index)"
                                    :aria-label="t.remove + ' ' + file.name"
                                    class="absolute top-1.5 right-1.5 sm:top-2 sm:right-2 w-8 h-8 sm:w-7 sm:h-7 rounded-full bg-red-600 text-white flex items-center justify-center shadow transition opacity-100 md:opacity-0 md:group-hover:opacity-100 focus:opacity-100">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

        </div>

        <div x-show="files.length > 0" x-cloak
             class="sticky bottom-0 z-20 -mx-4 px-4 py-3 sm:mx-0 sm:px-0 sm:py-0 bg-white/95 sm:bg-transparent backdrop-blur sm:backdrop-blur-none border-t border-gray-200 sm:border-0 flex flex-col-reverse sm:flex-row sm:items-center gap-2 sm:gap-3">

            <a href="{{ route('admin.media.index') }}" class="inline-flex items-center justify-center py-2 sm:py-0 text-sm text-gray-600 hover:text-gray-900">
                {{ __('Cancel') }}
            </a>

            <button type="submit" :disabled="uploading"
                    class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-4 py-3 sm:py-2 rounded-lg bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-medium hover:opacity-90 transition disabled:opacity-50 sm:order-first">
                <svg x-show="!uploading" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                <svg x-show="uploading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                <span x-text="uploading ? t.uploading : t.upload.replace(':count', files.length)"></span>
            </button>
        </div>

    </form>

</div>

<script>
function mediaUpload() {
    return {
        files: [],
        dragging: false,
        uploading: false,
        t: {
            uploading: @js(__('Uploading...')),
            upload: @js(__('Upload :count file(s)')),
            remove: @js(__('Remove')),
        },
        handleDrop(event) {
            this.dragging = false;
            this.addFiles(event.dataTransfer.files);
        },
        handleFiles(fileList) {
            this.addFiles(fileList);
        },
        addFiles(fileList) {
            Array.from(fileList).forEach(file => {
                const preview = file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
                this.files.push({
                    file: file,
                    name: file.name,
                    size: file.size,
                    size_human: this.formatSize(file.size),
                    preview: preview,
                });
            });
            this.syncInput();
        },
        removeFile(index) {
            if (this.files[index].preview) {
                URL.revokeObjectURL(this.files[index].preview);
            }
            this.files.splice(index, 1);
            this.syncInput();
        },
        clearAll() {
            this.files.forEach(f => f.preview && URL.revokeObjectURL(f.preview));
            this.files = [];
            this.syncInput();
        },
        syncInput() {
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f.file));
            this.$refs.fileInput.files = dt.files;
        },
        formatSize(bytes) {
            const units = ['B', 'KB', 'MB', 'GB'];
            let i = 0;
            while (bytes >= 1024 && i < units.length - 1) {
                bytes /= 1024;
                i++;
            }
            return bytes.toFixed(2) + ' ' + units[i];
        }
    }
}
</script>
@endsection
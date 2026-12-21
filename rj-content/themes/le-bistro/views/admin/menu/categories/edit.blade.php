@extends('admin.layouts.app')

@section('title', __('Edit Category'))

@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.le-bistro.categories.index') }}" class="text-gray-400 hover:text-gray-600 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Edit Category') }}</h2>
            <p class="text-sm text-gray-500 mt-1">{{ $category->name() }}</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 px-4 py-3 rounded-r-lg" role="alert">
            <ul class="text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.le-bistro.categories.update', $category) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('le-bistro::admin.menu.categories.form', ['category' => $category])
    </form>
</div>
@endsection
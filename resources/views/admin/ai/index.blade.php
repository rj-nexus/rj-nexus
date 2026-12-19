@extends('admin.layouts.app')

@section('title', __('AI Center'))

@section('content')
<div class="max-w-6xl mx-auto space-y-4 sm:space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-rj-purple flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                {{ __('AI Center') }}
            </h2>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage models, prompts, and monitor AI usage across your site.') }}</p>
        </div>
        <div class="flex items-center gap-2">
            @if($aiEnabled)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-semibold shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    {{ __('API Connected') }}
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm font-semibold shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    {{ __('API Disconnected') }}
                </span>
            @endif
        </div>
    </div>

    {{-- Tabs: horizontally scrollable on mobile, bleed to screen edges --}}
    <div class="border-b border-gray-200 -mx-4 sm:mx-0">
        <nav class="flex gap-1 sm:gap-4 overflow-x-auto px-2 sm:px-0 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
            <a href="{{ route('admin.ai.index') }}" class="flex-shrink-0 whitespace-nowrap px-3 sm:px-4 py-3.5 sm:py-3 border-b-2 border-rj-purple text-rj-purple font-semibold text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                {{ __('Overview') }}
            </a>
            <a href="{{ route('admin.ai.models') }}" class="flex-shrink-0 whitespace-nowrap px-3 sm:px-4 py-3.5 sm:py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm flex items-center gap-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                {{ __('Models') }}
            </a>
            <a href="{{ route('admin.ai.prompts') }}" class="flex-shrink-0 whitespace-nowrap px-3 sm:px-4 py-3.5 sm:py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm flex items-center gap-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                {{ __('Prompts') }}
            </a>
            <a href="{{ route('admin.ai.usage') }}" class="flex-shrink-0 whitespace-nowrap px-3 sm:px-4 py-3.5 sm:py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm flex items-center gap-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                {{ __('Usage') }}
            </a>
            <a href="{{ route('admin.ai.tools') }}" class="flex-shrink-0 whitespace-nowrap px-3 sm:px-4 py-3.5 sm:py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium text-sm flex items-center gap-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ __('Tools') }}
            </a>
        </nav>
    </div>

    {{-- Stats: 2 cols on mobile --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-5 shadow-sm min-w-0">
            <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <div class="text-xs sm:text-sm font-medium text-gray-500 leading-tight">{{ __('Total Requests') }}</div>
            </div>
            <div class="text-2xl sm:text-3xl font-bold text-gray-900 truncate">{{ number_format($totalRequests) }}</div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-5 shadow-sm min-w-0">
            <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </div>
                <div class="text-xs sm:text-sm font-medium text-gray-500 leading-tight">{{ __('Total Tokens') }}</div>
            </div>
            <div class="text-2xl sm:text-3xl font-bold text-gray-900 truncate">{{ number_format($totalTokens) }}</div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-5 shadow-sm min-w-0">
            <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="text-xs sm:text-sm font-medium text-gray-500 leading-tight">{{ __('Total Cost') }}</div>
            </div>
            <div class="text-2xl sm:text-3xl font-bold text-gray-900 truncate">${{ number_format($totalCost, 4) }}</div>
        </div>

        <div class="bg-gradient-to-br from-rj-purple to-rj-pink rounded-2xl border border-transparent p-4 sm:p-5 shadow-sm text-white relative overflow-hidden min-w-0">
            <div class="absolute -end-4 -top-4 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
            <div class="flex items-center gap-2.5 sm:gap-3 mb-2.5 sm:mb-3 relative z-10">
                <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white/20 text-white flex items-center justify-center backdrop-blur-sm flex-shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div class="text-xs sm:text-sm font-medium text-white/80 leading-tight">{{ __('Today\'s Requests') }}</div>
            </div>
            <div class="text-2xl sm:text-3xl font-bold relative z-10 truncate">{{ number_format($todayRequests) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4">{{ __('Active Configuration') }}</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-gray-100">
                    <span class="text-sm text-gray-500 flex-shrink-0">{{ __('Default Model') }}</span>
                    <span class="text-xs sm:text-sm font-mono font-medium text-gray-900 bg-gray-100 px-2 py-1 rounded break-all text-end min-w-0">{{ $activeModel }}</span>
                </div>
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-gray-100">
                    <span class="text-sm text-gray-500">{{ __('API Status') }}</span>
                    <span class="text-sm font-medium {{ $aiEnabled ? 'text-emerald-600' : 'text-red-600' }}">
                        {{ $aiEnabled ? __('Connected') : __('Not Configured') }}
                    </span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm text-gray-500">{{ __('Today\'s Cost') }}</span>
                    <span class="text-sm font-medium text-gray-900">${{ number_format($todayCost, 4) }}</span>
                </div>
            </div>
            <div class="mt-5 sm:mt-6">
                <a href="{{ route('admin.settings.ai') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800 transition">
                    {{ __('Configure API') }}
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-4 sm:p-6 shadow-sm">
            <h3 class="text-base font-bold text-gray-900 mb-4">{{ __('Quick Actions') }}</h3>
            <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                <a href="{{ route('admin.ai.prompts') }}" class="flex flex-col items-center justify-center p-3 sm:p-4 min-h-[88px] rounded-xl border border-gray-200 hover:border-rj-purple/40 hover:bg-rj-purple/5 active:bg-rj-purple/5 transition text-center group">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-rj-purple mb-2 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-rj-purple">{{ __('Edit Prompts') }}</span>
                </a>
                <a href="{{ route('admin.ai.models') }}" class="flex flex-col items-center justify-center p-3 sm:p-4 min-h-[88px] rounded-xl border border-gray-200 hover:border-rj-purple/40 hover:bg-rj-purple/5 active:bg-rj-purple/5 transition text-center group">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-rj-purple mb-2 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-rj-purple">{{ __('Switch Models') }}</span>
                </a>
                <a href="{{ route('admin.ai.usage') }}" class="flex flex-col items-center justify-center p-3 sm:p-4 min-h-[88px] rounded-xl border border-gray-200 hover:border-rj-purple/40 hover:bg-rj-purple/5 active:bg-rj-purple/5 transition text-center group">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-rj-purple mb-2 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-rj-purple">{{ __('View Usage') }}</span>
                </a>
                <a href="{{ route('admin.ai.tools') }}" class="flex flex-col items-center justify-center p-3 sm:p-4 min-h-[88px] rounded-xl border border-gray-200 hover:border-rj-purple/40 hover:bg-rj-purple/5 active:bg-rj-purple/5 transition text-center group">
                    <svg class="w-6 h-6 text-gray-400 group-hover:text-rj-purple mb-2 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="text-sm font-medium text-gray-700 group-hover:text-rj-purple">{{ __('AI Tools') }}</span>
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
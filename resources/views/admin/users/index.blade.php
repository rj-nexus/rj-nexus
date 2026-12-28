@extends('admin.layouts.app')

@section('title', __('Users'))

@section('content')
<div class="space-y-4 sm:space-y-6 pb-12" x-data="{
    deleteModalOpen: false,
    deleteUrl: '',
    userName: ''
}">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4">
        <div class="min-w-0">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 flex items-center gap-2">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-rj-purple flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                {{ __('Users') }}
            </h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('Manage your system users, roles, and permissions.') }}</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-rj-purple to-rj-pink text-white text-sm font-bold shadow-md hover:opacity-90 transition">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            {{ __('Add New User') }}
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        @if ($users->isEmpty())
            <div class="px-6 py-12 sm:py-16 text-center">
                <div class="w-16 h-16 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-base font-semibold text-gray-900">{{ __('No users found') }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ __('Get started by adding your first user.') }}</p>
            </div>
        @else

            <div class="md:hidden divide-y divide-gray-100">
                @foreach ($users as $user)
                    @php
                        $userRoles = $user->roles;
                        $hasRoles = $userRoles->isNotEmpty();
                    @endphp
                    <div class="p-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rj-purple/20 to-rj-pink/20 text-rj-purple flex items-center justify-center text-sm font-bold flex-shrink-0 border border-rj-purple/10">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="font-semibold text-gray-900 truncate">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500 truncate mt-0.5">{{ $user->email }}</div>
                            </div>

                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-500 bg-gray-50 hover:bg-rj-purple/10 hover:text-rj-purple transition" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>

                                <button type="button"
                                        @click="deleteModalOpen = true; deleteUrl = @js(route('admin.users.destroy', $user)); userName = @js($user->name)"
                                        class="inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-500 bg-gray-50 hover:bg-red-50 hover:text-red-600 transition"
                                        title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="mt-3 flex items-center flex-wrap gap-2">
                            @if ($hasRoles)
                                @foreach ($userRoles as $role)
                                    @php $isAdminRole = in_array($role->slug, ['super-admin', 'admin'], true) || $role->level >= 90; @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg {{ $isAdminRole ? 'bg-rj-purple/10 text-rj-purple border-rj-purple/20' : 'bg-blue-50 text-blue-700 border-blue-100' }} text-[11px] font-semibold border">
                                        @if ($isAdminRole)
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        @else
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        @endif
                                        {{ $role->name }}
                                    </span>
                                @endforeach
                            @elseif($user->role === 'admin')
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg bg-rj-purple/10 text-rj-purple text-[11px] font-semibold border border-rj-purple/20">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    {{ __('Administrator') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-lg bg-blue-50 text-blue-700 text-[11px] font-semibold border border-blue-100">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    {{ __('User') }}
                                </span>
                            @endif

                            @if($user->status === 'active')
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    {{ __('Active') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-[11px] font-semibold border border-gray-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                    {{ __('Inactive') }}
                                </span>
                            @endif

                            <span class="text-xs text-gray-400">{{ $user->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-sm text-start">
                    <thead class="bg-gray-50/80 border-b border-gray-200 text-xs uppercase text-gray-500 font-semibold">
                        <tr>
                            <th class="px-4 lg:px-6 py-4 text-start">{{ __('User') }}</th>
                            <th class="px-4 lg:px-6 py-4 text-start">{{ __('Role') }}</th>
                            <th class="px-4 lg:px-6 py-4 text-start">{{ __('Status') }}</th>
                            <th class="px-4 lg:px-6 py-4 text-start hidden lg:table-cell">{{ __('Joined Date') }}</th>
                            <th class="px-4 lg:px-6 py-4 text-end">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            @php
                                $userRoles = $user->roles;
                                $hasRoles = $userRoles->isNotEmpty();
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition group">

                                <td class="px-4 lg:px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rj-purple/20 to-rj-pink/20 text-rj-purple flex items-center justify-center text-sm font-bold flex-shrink-0 border border-rj-purple/10">
                                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-semibold text-gray-900 truncate max-w-[200px] lg:max-w-xs">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500 truncate max-w-[200px] lg:max-w-xs mt-0.5">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 lg:px-6 py-4">
                                    @if ($hasRoles)
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($userRoles as $role)
                                                @php $isAdminRole = in_array($role->slug, ['super-admin', 'admin'], true) || $role->level >= 90; @endphp
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg {{ $isAdminRole ? 'bg-rj-purple/10 text-rj-purple border-rj-purple/20' : 'bg-blue-50 text-blue-700 border-blue-100' }} text-xs font-semibold border">
                                                    @if ($isAdminRole)
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                                    @else
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                    @endif
                                                    {{ $role->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @elseif($user->role === 'admin')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rj-purple/10 text-rj-purple text-xs font-semibold border border-rj-purple/20">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            {{ __('Administrator') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-100">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            {{ __('User') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 lg:px-6 py-4">
                                    @if($user->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ __('Active') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-semibold border border-gray-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                                            {{ __('Inactive') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 lg:px-6 py-4 text-gray-600 text-sm whitespace-nowrap hidden lg:table-cell">
                                    {{ $user->created_at->format('M d, Y') }}
                                </td>

                                <td class="px-4 lg:px-6 py-4 text-end">
                                    <div class="flex items-center justify-end gap-2 opacity-100 [@media(hover:hover)]:opacity-0 [@media(hover:hover)]:group-hover:opacity-100 focus-within:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-rj-purple/10 hover:text-rj-purple transition" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>

                                        <button type="button"
                                                @click="deleteModalOpen = true; deleteUrl = @js(route('admin.users.destroy', $user)); userName = @js($user->name)"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-600 transition"
                                                title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if($users->hasPages())
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif

    <div x-show="deleteModalOpen" x-cloak class="fixed inset-0 z-[9999] flex items-end sm:items-center justify-center sm:p-4" role="dialog" aria-modal="true"
         @keydown.escape.window="deleteModalOpen = false">
        <div x-show="deleteModalOpen" x-transition.opacity @click="deleteModalOpen = false" class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"></div>

        <div x-show="deleteModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-4 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-95"
             class="relative w-full sm:max-w-md bg-white rounded-t-2xl sm:rounded-2xl shadow-2xl overflow-hidden"
             style="padding-bottom: env(safe-area-inset-bottom, 0px);">

            <div class="p-5 sm:p-6 flex items-start gap-4">
                <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 bg-red-100 text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
                </div>

                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-bold text-gray-900">{{ __('Delete User') }}</h3>
                    <p class="text-sm text-gray-500 mt-2 leading-relaxed break-words">
                        {{ __('Are you sure you want to delete') }} <strong class="text-gray-900" x-text="userName"></strong>?
                        {{ __('This action cannot be undone.') }}
                    </p>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-4 bg-gray-50 grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-3 border-t border-gray-100">
                <button type="button" @click="deleteModalOpen = false" class="px-4 py-2.5 sm:py-2 rounded-lg bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    {{ __('Cancel') }}
                </button>

                <form :action="deleteUrl" method="POST" class="contents sm:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-700 transition shadow-sm">
                        {{ __('Yes, Delete User') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
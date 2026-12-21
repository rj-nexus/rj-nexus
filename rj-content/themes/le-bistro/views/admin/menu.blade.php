@extends('admin.layouts.app')

@section('title', 'Le Bistro Menu')

@section('content')
<div style="max-width: 1100px; margin: 0 auto; padding: 24px;">

    <div style="display: flex; align-items: center; justify-content: space-between; gap: 24px; margin-bottom: 32px; padding-bottom: 24px; border-bottom: 1px solid var(--rj-border, #e5e7eb);">
        <div>
            <h1 style="font-family: 'Playfair Display', Georgia, serif; font-size: 28px; font-weight: 700; color: var(--rj-text, #1f2937); letter-spacing: -0.02em; margin: 0;">Le Bistro Menu</h1>
            <p style="font-size: 14px; color: var(--rj-muted, #6b7280); margin-top: 4px;">{{ __('Manage your restaurant menu items, categories, and pricing.') }}</p>
        </div>
    </div>

    <div style="background: #fff; border: 1px solid var(--rj-border, #e5e7eb); border-radius: 12px; padding: 32px; margin-bottom: 24px;">
        <h2 style="font-family: 'Playfair Display', Georgia, serif; font-size: 20px; margin-bottom: 16px; color: var(--rj-text, #1f2937);">{{ __('Menu Management') }}</h2>
        <p style="font-size: 15px; color: var(--rj-muted, #6b7280); margin-bottom: 12px;">{{ __('This page will allow you to manage your restaurant menu directly from the admin panel.') }}</p>
        <ul style="list-style: none; padding: 0; margin: 0;">
            <li style="padding: 10px 0; border-bottom: 1px solid var(--rj-border, #e5e7eb); font-size: 14px; color: var(--rj-text, #1f2937); display: flex; align-items: center; gap: 12px;">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--rj-primary, #7c3aed); flex-shrink: 0;"></span>
                {{ __('Add and organize menu categories') }}
            </li>
            <li style="padding: 10px 0; border-bottom: 1px solid var(--rj-border, #e5e7eb); font-size: 14px; color: var(--rj-text, #1f2937); display: flex; align-items: center; gap: 12px;">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--rj-primary, #7c3aed); flex-shrink: 0;"></span>
                {{ __('Create menu items with descriptions and prices') }}
            </li>
            <li style="padding: 10px 0; border-bottom: 1px solid var(--rj-border, #e5e7eb); font-size: 14px; color: var(--rj-text, #1f2937); display: flex; align-items: center; gap: 12px;">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--rj-primary, #7c3aed); flex-shrink: 0;"></span>
                {{ __('Upload food images') }}
            </li>
            <li style="padding: 10px 0; border-bottom: 1px solid var(--rj-border, #e5e7eb); font-size: 14px; color: var(--rj-text, #1f2937); display: flex; align-items: center; gap: 12px;">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--rj-primary, #7c3aed); flex-shrink: 0;"></span>
                {{ __('Set availability and seasonal items') }}
            </li>
            <li style="padding: 10px 0; font-size: 14px; color: var(--rj-text, #1f2937); display: flex; align-items: center; gap: 12px;">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: var(--rj-primary, #7c3aed); flex-shrink: 0;"></span>
                {{ __('Reorder items with drag-and-drop') }}
            </li>
        </ul>
    </div>

    <div style="text-align: center; padding: 64px 24px; color: var(--rj-muted, #6b7280);">
        <svg style="width: 48px; height: 48px; margin-bottom: 16px; opacity: 0.4;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
        </svg>
        <h3 style="font-family: 'Playfair Display', Georgia, serif; font-size: 18px; margin-bottom: 8px; color: var(--rj-text, #1f2937);">{{ __('Coming Soon') }}</h3>
        <p style="font-size: 14px;">{{ __('The full menu editor is under development.') }}</p>
    </div>

</div>
@endsection
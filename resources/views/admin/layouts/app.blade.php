<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ rj_dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Dashboard')) - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/admin.css', 'resources/js/app.js'])
    <style>
        :root { {!! rj_css_variables() !!} }

        [x-cloak] { display: none !important; }

        @property --rj-a {
            syntax: '<angle>';
            inherits: false;
            initial-value: 0deg;
        }

        .rj-aside { transition: transform .25s ease; }
        .rj-aside-back {
            position: fixed;
            inset: 0;
            z-index: 45;
            background: rgba(15, 23, 42, .55);
            -webkit-backdrop-filter: blur(3px);
            backdrop-filter: blur(3px);
        }
        @media (max-width: 1023px) {
            .rj-aside {
                position: fixed;
                top: 0;
                bottom: 0;
                inset-inline-start: 0;
                transform: translateX(-100%);
                max-width: 86vw;
                overflow-y: auto;
                overscroll-behavior: contain;
            }
            [dir="rtl"] .rj-aside { transform: translateX(100%); }
            .rj-aside.is-open { transform: none; }
        }

        .rj-flag {
            display: inline-block;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            background: #e2e8f0;
            box-shadow: 0 0 0 1px rgba(15, 23, 42, .08), 0 2px 6px -1px rgba(15, 23, 42, .18);
        }
        .rj-flag-sm { width: 26px; height: 26px; }

        .rj-lang-menu {
            position: absolute;
            inset-inline-end: 0;
            z-index: 60;
            display: flex;
            flex-direction: column;
            width: 288px;
            max-width: calc(100vw - 24px);
            margin-top: 8px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 20px 45px -12px rgba(15, 23, 42, .3);
        }
        .rj-lang-search {
            flex-shrink: 0;
            padding: 8px;
            border-bottom: 1px solid #f1f5f9;
            background: #f8fafc;
        }
        .rj-lang-list {
            flex: 1 1 auto;
            min-height: 0;
            max-height: min(300px, 55vh) !important;
            padding: 4px 0;
            overflow-x: hidden !important;
            overflow-y: auto !important;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .rj-lang-list::-webkit-scrollbar { width: 6px; }
        .rj-lang-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 6px; }
        .rj-lang-list::-webkit-scrollbar-track { background: transparent; }
        .rj-lang-foot {
            flex-shrink: 0;
            padding: 8px 16px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            color: #94a3b8;
            font-size: 11px;
            text-align: center;
        }
        .rj-lang-it { transition: background .12s; }
        .rj-lang-it:hover { background: #f8fafc; }
        .rj-lang-it.is-on { background: linear-gradient(90deg, rgba(139, 92, 246, .1), rgba(236, 72, 153, .04)); }

        .rj-sb {
            position: relative;
            isolation: isolate;
            display: inline-flex;
            align-items: center;
            flex-shrink: 0;
            gap: 9px;
            width: 300px;
            height: 38px;
            padding: 0 10px 0 11px;
            border: 0;
            border-radius: 999px;
            background: transparent;
            color: #64748b;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            line-height: 1;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .25s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .rj-sb::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            border-radius: inherit;
            background: conic-gradient(from var(--rj-a), #8b5cf6, #ec4899, #f59e0b, #22d3ee, #8b5cf6);
            animation: rj-ang 4s linear infinite;
        }
        .rj-sb::after {
            content: "";
            position: absolute;
            inset: 1.5px;
            z-index: -1;
            border-radius: inherit;
            background: #fff;
        }
        .rj-sb:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px -10px rgba(139, 92, 246, .6);
            color: #334155;
        }
        .rj-sb:active { transform: scale(.96); }
        .rj-sb-ic { display: grid; flex-shrink: 0; place-items: center; color: #8b5cf6; }
        .rj-sb-ic svg { width: 17px; height: 17px; animation: rj-spark 2.4s ease-in-out infinite; }
        .rj-sb-t {
            display: block;
            flex: 1 1 0;
            min-width: 0;
            overflow: hidden;
            text-align: start;
            text-overflow: ellipsis;
            white-space: nowrap;
            opacity: 0;
            transform: translateY(5px);
            transition: opacity .25s ease, transform .25s ease;
        }
        .rj-sb-t.is-on { opacity: 1; transform: none; }
        .rj-sb kbd {
            flex-shrink: 0;
            padding: 3px 6px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #f1f5f9;
            color: #94a3b8;
            font-family: ui-sans-serif, system-ui, sans-serif;
            font-size: 10px;
            font-weight: 600;
            line-height: 1;
        }

        .rj-sm {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 10vh 16px 16px;
        }
        .rj-sm-back {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, .45);
            -webkit-backdrop-filter: blur(8px);
            backdrop-filter: blur(8px);
        }
        .rj-sm-box {
            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: 680px;
        }
        .rj-sm-box::before,
        .rj-sm-box::after {
            content: "";
            position: absolute;
            border-radius: 22px;
            background: conic-gradient(from var(--rj-a), #8b5cf6, #ec4899, #f59e0b, #22d3ee, #8b5cf6);
            animation: rj-ang 5s linear infinite;
        }
        .rj-sm-box::before { inset: -2px; z-index: -2; filter: blur(16px); opacity: .5; }
        .rj-sm-box::after { inset: -1.5px; z-index: -1; opacity: .9; }
        .rj-sm-in {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 30px 70px -20px rgba(15, 23, 42, .5);
        }
        .rj-sm-load {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 2;
            height: 3px;
            overflow: hidden;
            opacity: 0;
            transition: opacity .2s;
        }
        .rj-sm-load.is-on { opacity: 1; }
        .rj-sm-load i {
            display: block;
            width: 40%;
            height: 100%;
            background: linear-gradient(90deg, transparent, #8b5cf6, #ec4899, transparent);
            animation: rj-ld 1s ease-in-out infinite;
        }
        .rj-sm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
        }
        .rj-sm-head > svg { flex-shrink: 0; width: 22px; height: 22px; color: #8b5cf6; }
        .rj-sm-input {
            flex: 1;
            min-width: 0;
            padding: 0 !important;
            border: 0 !important;
            outline: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            color: #0f172a;
            font-size: 17px;
        }
        .rj-sm-input::placeholder { color: #94a3b8; }
        .rj-sm-x, .rj-sm-esc {
            flex-shrink: 0;
            padding: 4px 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
            color: #94a3b8;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: color .15s, border-color .15s;
        }
        .rj-sm-x:hover, .rj-sm-esc:hover { color: #475569; border-color: #cbd5e1; }
        .rj-sm-x { display: grid; place-items: center; width: 26px; height: 26px; padding: 0; border-radius: 50%; }
        .rj-sm-x svg { width: 12px; height: 12px; }
        .rj-sm-esc-m { display: none; }

        .rj-sm-list {
            max-height: min(60vh, 460px);
            padding: 8px;
            overflow-y: auto;
            overscroll-behavior: contain;
        }
        .rj-sm-gh {
            padding: 10px 12px 6px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .rj-sm-it {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 12px;
            color: #0f172a;
            text-decoration: none;
            opacity: 0;
            animation: rj-it .32s cubic-bezier(.16, 1, .3, 1) forwards;
            animation-delay: calc(min(var(--i), 8) * 26ms);
            transition: background .12s;
        }
        .rj-sm-it.is-active { background: linear-gradient(90deg, rgba(139, 92, 246, .11), rgba(236, 72, 153, .05)); }
        .rj-sm-it.is-active::before {
            content: "";
            position: absolute;
            inset-inline-start: 0;
            top: 20%;
            bottom: 20%;
            width: 3px;
            border-radius: 3px;
            background: linear-gradient(#8b5cf6, #ec4899);
        }
        .rj-sm-ic {
            display: grid;
            place-items: center;
            flex: 0 0 38px;
            height: 38px;
            border: 1px solid #eef2f7;
            border-radius: 10px;
            background: #f8fafc;
            color: #94a3b8;
            transition: transform .2s cubic-bezier(.34, 1.56, .64, 1), background .15s, color .15s, border-color .15s;
        }
        .rj-sm-it.is-active .rj-sm-ic { border-color: #ddd6fe; background: #f5f3ff; color: #7c3aed; transform: scale(1.08) rotate(-4deg); }

        .rj-sm-it.is-ai-answer {
            align-items: flex-start;
            border: 1px solid #ddd6fe;
            background: #f5f3ff;
        }
        .rj-sm-it.is-ai-answer .rj-sm-ic {
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            color: #fff;
            border-color: transparent;
            margin-top: 2px;
        }
        .rj-sm-it.is-ai-answer .rj-sm-ic svg { animation: rj-spark 2s ease-in-out infinite; }

        .rj-sm-tx { flex: 1; min-width: 0; }
        .rj-sm-tx b {
            display: block;
            overflow: hidden;
            font-size: 14px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .rj-sm-tx small {
            display: block;
            color: #64748b;
            font-size: 12px;
        }
        .rj-sm-tx small.truncate-txt {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .rj-sm-tx small.ai-text {
            white-space: pre-wrap;
            line-height: 1.6;
            margin-top: 4px;
            font-size: 13.5px;
            color: #334155;
        }

        .rj-sm mark { padding: 0 1px; border-radius: 3px; background: rgba(250, 204, 21, .4); color: inherit; }
        .rj-sm-url {
            max-width: 180px;
            overflow: hidden;
            color: #94a3b8;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .rj-sm-go {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            color: #8b5cf6;
            opacity: 0;
            transform: translateX(-4px);
            transition: opacity .15s, transform .15s;
        }
        .rj-sm-it.is-active .rj-sm-go { opacity: 1; transform: none; }
        .rj-sm-it.is-ai-answer .rj-sm-go { display: none; }
        .rj-sm-empty { padding: 30px 16px 18px; color: #64748b; font-size: 14px; text-align: center; }
        .rj-sm-empty svg { display: block; width: 38px; height: 38px; margin: 0 auto 10px; color: #cbd5e1; animation: rj-float 3s ease-in-out infinite; }
        .rj-sm-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 16px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            color: #64748b;
            font-size: 11.5px;
        }
        .rj-sm-keys { display: flex; align-items: center; gap: 12px; }
        .rj-sm-keys span { display: inline-flex; align-items: center; gap: 5px; }
        .rj-sm-foot kbd {
            padding: 2px 6px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            background: #fff;
            color: #64748b;
            font-family: ui-sans-serif, system-ui, sans-serif;
            font-size: 10px;
            font-weight: 600;
        }
        .rj-sm-pw { display: inline-flex; align-items: center; gap: 6px; }
        .rj-sm-pw svg { width: 13px; height: 13px; color: #8b5cf6; }

        .rj-o-e { transition: opacity .22s ease; }
        .rj-o-l { transition: opacity .16s ease; }
        .rj-o-0 { opacity: 0; }
        .rj-o-1 { opacity: 1; }
        .rj-b-e { transition: opacity .28s ease, transform .4s cubic-bezier(.34, 1.56, .64, 1); }
        .rj-b-l { transition: opacity .16s ease, transform .16s ease; }
        .rj-b-0 { opacity: 0; transform: translateY(-18px) scale(.94); }
        .rj-b-1 { opacity: 1; transform: none; }

        @media (max-width: 1279px) {
            .rj-sb { width: 230px; }
        }
        @media (max-width: 1023px) {
            .rj-sb { width: 190px; }
            .rj-sb kbd { display: none; }
        }
        @media (max-width: 767px) {
            .rj-sb { width: 38px; padding: 0; gap: 0; justify-content: center; }
            .rj-sb-t, .rj-sb kbd { display: none; }
            .rj-sm { padding: 0; }
            .rj-sm-box { max-width: none; }
            .rj-sm-box::before, .rj-sm-box::after { border-radius: 0 0 22px 22px; }
            .rj-sm-in { border-radius: 0 0 20px 20px; }
            .rj-sm-head { padding: 14px; }
            .rj-sm-input { font-size: 16px; }
            .rj-sm-esc { display: none; }
            .rj-sm-esc-m { display: grid; }
            .rj-sm-list { max-height: calc(100vh - 190px); max-height: calc(100dvh - 190px); padding: 6px; }
            .rj-sm-url { display: none; }
            .rj-sm-keys { display: none; }
            .rj-sm-foot { justify-content: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            .rj-sb::before, .rj-sm-box::before, .rj-sm-box::after, .rj-sb-ic svg, .rj-sm-it, .rj-sm-load i, .rj-sm-empty svg, .rj-toast-ic svg { animation: none !important; }
            .rj-sm-it { opacity: 1; }
            .rj-aside { transition: none; }
            .rj-toast { animation: none; }
        }

        .rj-ni { display: grid; place-items: center; width: 100%; height: 100%; }
        .rj-ni svg { width: 16px; height: 16px; }
        .rj-notif-item { position: relative; transition: background .15s; }
        .rj-notif-item.is-unread::before {
            content: ""; position: absolute; inset-inline-start: 0; top: 18%; bottom: 18%;
            width: 3px; border-radius: 3px; background: linear-gradient(#8b5cf6, #ec4899);
        }
        .rj-perm {
            display: flex; align-items: center; gap: 10px; margin: 10px 12px 4px; padding: 10px 12px;
            border: 1px solid #ddd6fe; border-radius: 12px;
            background: linear-gradient(135deg, rgba(139,92,246,.10), rgba(236,72,153,.06));
            font-size: 12px; color: #475569;
        }
        .rj-perm button {
            flex-shrink: 0; padding: 6px 10px; border: 0; border-radius: 8px; cursor: pointer;
            background: linear-gradient(135deg, #8b5cf6, #ec4899); color: #fff; font-size: 11px; font-weight: 700;
            transition: transform .15s;
        }
        .rj-perm button:hover { transform: translateY(-1px); }

        .rj-toasts {
            position: fixed; inset-block-end: 20px; inset-inline-end: 20px; z-index: 120;
            display: flex; flex-direction: column-reverse; gap: 12px;
            width: 360px; max-width: calc(100vw - 24px); pointer-events: none;
        }
        .rj-toast {
            position: relative; isolation: isolate; overflow: hidden; pointer-events: auto;
            border: 1px solid #f1f5f9; border-radius: 16px;
            background: rgba(255,255,255,.96);
            -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px);
            box-shadow: 0 24px 50px -16px rgba(15,23,42,.35), 0 0 0 1px rgba(139,92,246,.08);
            animation: rj-toast-in .45s cubic-bezier(.34,1.56,.64,1) both;
        }
        .rj-toast.is-leaving { animation: rj-toast-out .22s ease forwards; }
        .rj-toast-body {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 44px 18px 14px; color: inherit; text-decoration: none;
        }
        [dir="rtl"] .rj-toast-body { padding: 14px 14px 18px 44px; }
        .rj-toast-ic {
            display: grid; place-items: center; flex: 0 0 38px; height: 38px;
            border-radius: 12px; background: color-mix(in srgb, var(--c) 14%, white); color: var(--c);
        }
        .rj-toast-ic svg { width: 19px; height: 19px; animation: rj-spark 2.4s ease-in-out infinite; }
        .rj-toast-tx { flex: 1; min-width: 0; }
        .rj-toast-tx b { display: block; font-size: 14px; font-weight: 700; color: #0f172a; }
        .rj-toast-tx p {
            margin: 2px 0 0; font-size: 12.5px; line-height: 1.5; color: #64748b;
            display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
        }
        .rj-toast-tx small { display: block; margin-top: 6px; font-size: 10.5px; color: #94a3b8; }
        .rj-toast-x {
            position: absolute; top: 10px; inset-inline-end: 10px;
            display: grid; place-items: center; width: 26px; height: 26px; padding: 0;
            border: 0; border-radius: 50%; background: #f1f5f9; color: #94a3b8; cursor: pointer;
            transition: background .15s, color .15s, transform .2s;
        }
        .rj-toast-x:hover { background: #fee2e2; color: #ef4444; transform: rotate(90deg); }
        .rj-toast-x svg { width: 12px; height: 12px; }
        .rj-toast-bar {
            position: absolute; inset-inline: 0; bottom: 0; height: 3px;
            background: linear-gradient(90deg, var(--c), #ec4899);
            transform-origin: left center;
            animation: rj-toast-bar 10s linear forwards;
        }
        [dir="rtl"] .rj-toast-bar { transform-origin: right center; }
        .rj-toast:hover .rj-toast-bar { animation-play-state: paused; }
        @media (max-width: 767px) {
            .rj-toasts { inset-inline: 12px; inset-block-end: calc(12px + env(safe-area-inset-bottom, 0px)); width: auto; }
        }

        @media (max-width: 767px) {
            .rj-shell { overflow-x: clip; }

            header .rj-pw { position: static !important; }
            .rj-pop {
                position: absolute !important;
                top: calc(100% + 8px) !important;
                inset-inline: 12px !important;
                width: auto !important;
                max-width: none !important;
                margin: 0 !important;
            }
            .rj-um { max-width: calc(100vw - 24px); }
            .rj-lang-code, .rj-lang-chev { display: none; }
            .rj-lang-search input { font-size: 16px; }
            .rj-lang-it { padding-top: 12px; padding-bottom: 12px; }
            .rj-pop .rj-notif-scroll { max-height: min(320px, 55vh); }

            .rj-sm-tx { overflow-wrap: anywhere; }

            .rj-alert { overflow-wrap: anywhere; }

            .rj-main { overflow-wrap: anywhere; }
            .rj-main table { display: block; max-width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
            .rj-main pre { max-width: 100%; overflow-x: auto; }
            .rj-main img, .rj-main video, .rj-main iframe, .rj-main canvas { max-width: 100%; }
            .rj-main input:not([type="checkbox"]):not([type="radio"]):not([type="range"]):not([type="color"]):not([type="file"]),
            .rj-main select,
            .rj-main textarea { max-width: 100%; font-size: 16px; }
        }

        @keyframes rj-toast-in { from { opacity: 0; transform: translateY(24px) scale(.92); } to { opacity: 1; transform: none; } }
        @keyframes rj-toast-out { to { opacity: 0; transform: translateX(30px) scale(.95); } }
        @keyframes rj-toast-bar { from { transform: scaleX(1); } to { transform: scaleX(0); } }

        @keyframes rj-ang { to { --rj-a: 360deg; } }
        @keyframes rj-spark { 0%, 100% { transform: scale(1) rotate(0); } 50% { transform: scale(1.18) rotate(14deg); } }
        @keyframes rj-ld { from { transform: translateX(-100%); } to { transform: translateX(260%); } }
        @keyframes rj-it { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
        @keyframes rj-float { 50% { transform: translateY(-5px); } }

        /* ===== Mobile app-style navigation ===== */
        .rj-bn, .rj-mob { display: none; }

        @media (max-width: 1023px) {
            .rj-aside, .rj-aside-back { display: none !important; }

            :root { --rj-bn-h: 64px; }

            .rj-main { padding-bottom: calc(var(--rj-bn-h) + 24px + env(safe-area-inset-bottom, 0px)) !important; }
            .rj-toasts { inset-block-end: calc(var(--rj-bn-h) + 12px + env(safe-area-inset-bottom, 0px)) !important; }

            .rj-bn {
                position: fixed; inset-inline: 0; bottom: 0; z-index: 50;
                display: flex; align-items: stretch; justify-content: space-around;
                height: calc(var(--rj-bn-h) + env(safe-area-inset-bottom, 0px));
                padding: 0 6px env(safe-area-inset-bottom, 0px);
                background: rgba(255,255,255,.94);
                -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);
                border-top: 1px solid #e2e8f0;
                box-shadow: 0 -8px 24px -12px rgba(15,23,42,.18);
            }
            .rj-bn-it {
                position: relative; flex: 1 1 0; min-width: 0;
                display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px;
                border: 0; background: transparent; color: #94a3b8; cursor: pointer;
                font-family: inherit; font-size: 10.5px; font-weight: 600;
                -webkit-tap-highlight-color: transparent;
                transition: color .15s, transform .15s;
            }
            .rj-bn-it:active { transform: scale(.92); }
            .rj-bn-ic { display: grid; place-items: center; width: 40px; height: 28px; border-radius: 14px; transition: background .2s, color .2s, transform .25s cubic-bezier(.34,1.56,.64,1); }
            .rj-bn-ic svg { width: 21px; height: 21px; }
            .rj-bn-lb { max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .rj-bn-it.is-on { color: #7c3aed; }
            .rj-bn-it.is-on .rj-bn-ic { background: linear-gradient(135deg, rgba(139,92,246,.16), rgba(236,72,153,.10)); transform: translateY(-2px); }

            .rj-mob { display: block; }
            .rj-sh-back {
                position: fixed; inset: 0; z-index: 48;
                background: rgba(15,23,42,.45);
                -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px);
            }
            .rj-sh {
                position: fixed; inset-inline: 0; z-index: 49;
                bottom: calc(var(--rj-bn-h) + env(safe-area-inset-bottom, 0px));
                max-height: calc(100dvh - var(--rj-bn-h) - env(safe-area-inset-bottom, 0px) - 56px);
                display: flex; flex-direction: column;
                border-radius: 22px 22px 0 0;
                background: #fff;
                box-shadow: 0 -20px 50px -16px rgba(15,23,42,.35);
                overflow: hidden;
            }
            .rj-sh-handle { flex-shrink: 0; padding: 10px 0 6px; cursor: grab; touch-action: none; }
            .rj-sh-handle i { display: block; width: 40px; height: 4px; margin: 0 auto; border-radius: 4px; background: #cbd5e1; }
            .rj-sh-head { flex-shrink: 0; display: flex; align-items: center; justify-content: space-between; padding: 4px 18px 10px; }
            .rj-sh-head b { font-size: 16px; font-weight: 700; color: #0f172a; }
            .rj-sh-x { display: grid; place-items: center; width: 30px; height: 30px; border: 0; border-radius: 50%; background: #f1f5f9; color: #64748b; }
            .rj-sh-x svg { width: 13px; height: 13px; }
            .rj-sh-body { flex: 1 1 auto; min-height: 0; overflow-y: auto; overscroll-behavior: contain; padding: 0 14px 16px; -webkit-overflow-scrolling: touch; }

            .rj-sh-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .rj-sh-tile {
                display: flex; align-items: center; gap: 10px; min-height: 52px; padding: 12px 14px;
                border: 1px solid #eef2f7; border-radius: 14px; background: #f8fafc;
                color: #334155; font-size: 13.5px; font-weight: 600; text-decoration: none;
                transition: background .15s, transform .15s, border-color .15s;
            }
            .rj-sh-tile:active { transform: scale(.97); }
            .rj-sh-tile.is-on { border-color: #ddd6fe; background: linear-gradient(135deg, rgba(139,92,246,.12), rgba(236,72,153,.06)); color: #6d28d9; }

            .rj-sh-user { display: flex; align-items: center; gap: 12px; padding: 12px; margin-bottom: 12px; border-radius: 16px; background: linear-gradient(135deg, rgba(139,92,246,.10), rgba(236,72,153,.06)); }
            .rj-sh-av { display: grid; place-items: center; flex: 0 0 44px; height: 44px; border-radius: 50%; background: linear-gradient(135deg, #8b5cf6, #ec4899); color: #fff; font-weight: 700; }
            .rj-sh-quick { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; margin-bottom: 14px; }
            .rj-sh-q {
                display: flex; flex-direction: column; align-items: center; gap: 6px; padding: 10px 4px;
                border: 0; border-radius: 14px; background: #f8fafc; color: #475569;
                font-family: inherit; font-size: 11px; font-weight: 600; text-decoration: none; cursor: pointer;
            }
            .rj-sh-q svg { width: 20px; height: 20px; color: #8b5cf6; }
            .rj-sh-q { position: relative; }
            .rj-sh-q .rj-dot { position: absolute; top: 6px; inset-inline-end: 18px; min-width: 16px; height: 16px; padding: 0 4px; border-radius: 8px; background: #ef4444; color: #fff; font-size: 10px; line-height: 16px; text-align: center; }

            .rj-sh-div { height: 1px; margin: 12px 4px 4px; background: #eef2f7; }
            .rj-sh-sec { margin: 14px 4px 6px; color: #94a3b8; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
            .rj-sh-row {
                display: flex; align-items: center; gap: 12px; width: 100%; padding: 11px 10px; border: 0; border-radius: 12px;
                background: transparent; color: #334155; font-family: inherit; font-size: 14px; font-weight: 600; text-align: start; text-decoration: none; cursor: pointer;
            }
            .rj-sh-row:active { background: #f1f5f9; }
            .rj-sh-row.is-on { background: linear-gradient(90deg, rgba(139,92,246,.11), rgba(236,72,153,.04)); color: #6d28d9; }
            .rj-sh-row > span:nth-child(2) { flex: 1; min-width: 0; }
            .rj-sh-chev { width: 16px; height: 16px; color: #94a3b8; transition: transform .2s; }
            .rj-sh-chev.is-open { transform: rotate(180deg); }
            .rj-sh-sub { margin: 2px 0 6px; padding-inline-start: 22px; border-inline-start: 2px solid #ede9fe; margin-inline-start: 20px; }
            .rj-sh-sub a { display: block; padding: 10px 12px; border-radius: 10px; color: #64748b; font-size: 13.5px; font-weight: 500; text-decoration: none; }
            .rj-sh-sub a:active { background: #f1f5f9; }
            .rj-sh-sub a.is-on { color: #7c3aed; font-weight: 700; background: #f5f3ff; }
            .rj-sh-out { margin-top: 14px; width: 100%; padding: 12px; border: 0; border-radius: 14px; background: #fef2f2; color: #dc2626; font-family: inherit; font-size: 14px; font-weight: 700; }
        }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-900 antialiased">
    @php
        $ic = fn (string $paths) => '<svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">' . $paths . '</svg>';
        $p = fn (string $d) => '<path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/>';

        $coreTop = [
            [
                'label' => __('Dashboard'),
                'icon' => $ic($p('M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10')),
                'url' => route('admin.dashboard'),
                'active' => request()->routeIs('admin.dashboard'),
                'children' => [],
            ],
            [
                'label' => __('Posts'),
                'icon' => $ic($p('M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v8a2 2 0 01-2 2z') . $p('M14 4v6h6M8 13h8M8 17h5')),
                'active' => request()->routeIs('admin.posts.*'),
                'children' => [
                    ['label' => __('All Posts'), 'url' => route('admin.posts.index'), 'route' => 'admin.posts.index'],
                    ['label' => __('Add New'), 'url' => route('admin.posts.create'), 'route' => 'admin.posts.create'],
                    ['label' => __('Categories'), 'url' => route('admin.posts.categories'), 'route' => 'admin.posts.categories'],
                    ['label' => __('Tags'), 'url' => route('admin.posts.tags'), 'route' => 'admin.posts.tags'],
                ],
            ],
            [
                'label' => __('Pages'),
                'icon' => $ic($p('M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z')),
                'active' => request()->routeIs('admin.pages.*'),
                'children' => [
                    ['label' => __('All Pages'), 'url' => route('admin.pages.index'), 'route' => 'admin.pages.index'],
                    ['label' => __('Add New'), 'url' => route('admin.pages.create'), 'route' => 'admin.pages.create'],
                ],
            ],
            [
                'label' => __('Media'),
                'icon' => $ic($p('M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2zm6-10a1 1 0 11-2 0 1 1 0 012 0z')),
                'active' => request()->routeIs('admin.media.*'),
                'children' => [
                    ['label' => __('Library'), 'url' => route('admin.media.index'), 'route' => 'admin.media.index'],
                    ['label' => __('Add New'), 'url' => route('admin.media.create'), 'route' => 'admin.media.create'],
                ],
            ],
            [
                'label' => __('Comments'),
                'icon' => $ic($p('M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z')),
                'active' => request()->routeIs('admin.comments.*'),
                'children' => [
                    ['label' => __('All'), 'url' => route('admin.comments.index'), 'route' => 'admin.comments.index'],
                    ['label' => __('Pending'), 'url' => route('admin.comments.pending'), 'route' => 'admin.comments.pending'],
                    ['label' => __('Approved'), 'url' => route('admin.comments.approved'), 'route' => 'admin.comments.approved'],
                    ['label' => __('Spam'), 'url' => route('admin.comments.spam'), 'route' => 'admin.comments.spam'],
                    ['label' => __('Trash'), 'url' => route('admin.comments.trash'), 'route' => 'admin.comments.trash'],
                ],
            ],
            [
                'label' => __('Appearance'),
                'icon' => $ic($p('M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01')),
                'active' => request()->routeIs('admin.appearance.*'),
                'children' => [
                    ['label' => __('Themes'), 'url' => route('admin.appearance.themes'), 'route' => 'admin.appearance.themes'],
                    ['label' => __('Customize'), 'url' => route('admin.appearance.customize'), 'route' => 'admin.appearance.customize'],
                    ['label' => __('Widgets'), 'url' => route('admin.appearance.widgets'), 'route' => 'admin.appearance.widgets'],
                    ['label' => __('Menus'), 'url' => route('admin.appearance.menus'), 'route' => 'admin.appearance.menus'],
                    ['label' => __('Theme Editor'), 'url' => route('admin.appearance.editor'), 'route' => 'admin.appearance.editor'],
                    ['label' => __('Colors'), 'url' => route('admin.appearance.colors'), 'route' => 'admin.appearance.colors'],
                    ['label' => __('Options'), 'url' => route('admin.appearance.options'), 'route' => 'admin.appearance.options'],
                ],
            ],
            [
                'label' => __('Plugins'),
                'icon' => $ic($p('M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z')),
                'active' => request()->routeIs('admin.plugins.*'),
                'children' => [
                    ['label' => __('Installed'), 'url' => route('admin.plugins.index'), 'route' => 'admin.plugins.index'],
                    ['label' => __('Add New'), 'url' => route('admin.plugins.create'), 'route' => 'admin.plugins.create'],
                    ['label' => __('Editor'), 'url' => route('admin.plugins.editor'), 'route' => 'admin.plugins.editor'],
                ],
            ],
            [
                'label' => __('AI Center'),
                'icon' => $ic($p('M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z')),
                'active' => request()->routeIs('admin.ai.*'),
                'children' => [
                    ['label' => __('Overview'), 'url' => route('admin.ai.index'), 'route' => 'admin.ai.index'],
                    ['label' => __('Models'), 'url' => route('admin.ai.models'), 'route' => 'admin.ai.models'],
                    ['label' => __('Prompts'), 'url' => route('admin.ai.prompts'), 'route' => 'admin.ai.prompts'],
                    ['label' => __('Usage'), 'url' => route('admin.ai.usage'), 'route' => 'admin.ai.usage'],
                    ['label' => __('Tools'), 'url' => route('admin.ai.tools'), 'route' => 'admin.ai.tools'],
                ],
            ],
            [
                'label' => __('RJBuilder'),
                'icon' => $ic($p('M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z')),
                'url' => route('admin.rjbuilder.index'),
                'active' => request()->routeIs('admin.rjbuilder.*'),
                'children' => [],
            ],
        ];

        $pluginMenuItems = rj_apply_filters('admin.menu', []) ?? [];
        if (!is_array($pluginMenuItems)) {
            $pluginMenuItems = [];
        }
        usort($pluginMenuItems, fn($a, $b) => ($a['position'] ?? 100) <=> ($b['position'] ?? 100));
        $pluginMenuRoots = array_filter($pluginMenuItems, fn($i) => empty($i['parent']));
        $pluginMenuChildren = array_filter($pluginMenuItems, fn($i) => !empty($i['parent']));

        $defaultPluginIcon = $ic($p('M4 6h16M4 12h16M4 18h7'));
        $resolveUrl = fn($i) => isset($i['route']) && Route::has($i['route']) ? route($i['route']) : ($i['url'] ?? '#');

        $groupLabels = [
            'theme'  => __('Themes'),
            'plugin' => __('Plugins'),
        ];
        $groupedNav = ['theme' => [], 'plugin' => []];

        foreach ($pluginMenuRoots as $item) {
            $group = $item['group'] ?? 'plugin';
            if (!isset($groupedNav[$group])) {
                $group = 'plugin';
            }

            $children = [];
            foreach (array_filter($pluginMenuChildren, fn($c) => ($c['parent'] ?? '') === ($item['id'] ?? '')) as $child) {
                $children[] = [
                    'label' => $child['title'] ?? '',
                    'url' => $resolveUrl($child),
                    'route' => $child['route'] ?? null,
                ];
            }

            $groupedNav[$group][] = [
                'label' => $item['title'] ?? '',
                'icon' => !empty($item['icon_svg']) ? $item['icon_svg'] : $defaultPluginIcon,
                'url' => $resolveUrl($item),
                'active' => isset($item['route']) && request()->routeIs($item['route'] . '*'),
                'children' => $children,
            ];
        }

        $themeNav = $groupedNav['theme'];
        $pluginNav = $groupedNav['plugin'];

        $coreBottom = [
            [
                'label' => __('Users'),
                'icon' => $ic($p('M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z')),
                'url' => route('admin.users.index'),
                'active' => request()->routeIs('admin.users.*'),
                'children' => [],
            ],
            [
                'label' => __('Newsletter'),
                'icon' => $ic($p('M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z')),
                'url' => route('admin.newsletter.index'),
                'active' => request()->routeIs('admin.newsletter.*'),
                'children' => [],
            ],
            [
                'label' => __('KYC Verification'),
                'icon' => $ic($p('M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z')),
                'url' => route('admin.kyc.index'),
                'active' => request()->routeIs('admin.kyc.*'),
                'children' => [],
            ],
            [
                'label' => __('Support'),
                'icon' => $ic($p('M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.656l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z')),
                'active' => request()->routeIs('admin.support.*'),
                'children' => [
                    ['label' => __('Tickets'), 'url' => route('admin.support.index'), 'route' => 'admin.support.index'],
                    ['label' => __('Live Chat'), 'url' => route('admin.support.chat'), 'route' => 'admin.support.chat'],
                    ['label' => __('FAQ'), 'url' => route('admin.support.faq'), 'route' => 'admin.support.faq'],
                    ['label' => __('Contact'), 'url' => route('admin.support.contact'), 'route' => 'admin.support.contact'],
                    ['label' => __('Documentation'), 'url' => route('admin.support.docs'), 'route' => 'admin.support.docs'],
                    ['label' => __('System Status'), 'url' => route('admin.support.status'), 'route' => 'admin.support.status'],
                ],
            ],
            [
                'label' => __('Tools'),
                'icon' => $ic($p('M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z') . $p('M15 12a3 3 0 11-6 0 3 3 0 016 0z')),
                'active' => request()->routeIs('admin.tools.*'),
                'children' => [
                    ['label' => __('Import'), 'url' => route('admin.tools.import'), 'route' => 'admin.tools.import'],
                    ['label' => __('Export'), 'url' => route('admin.tools.export'), 'route' => 'admin.tools.export'],
                    ['label' => __('Site Health'), 'url' => route('admin.tools.health'), 'route' => 'admin.tools.health'],
                    ['label' => __('Backup'), 'url' => route('admin.tools.backup'), 'route' => 'admin.tools.backup'],
                    ['label' => __('Logs'), 'url' => route('admin.tools.logs'), 'route' => 'admin.tools.logs'],
                    ['label' => __('AI Diagnostics'), 'url' => route('admin.tools.diagnostics'), 'route' => 'admin.tools.diagnostics'],
                ],
            ],
            [
                'label' => __('Updates'),
                'icon' => $ic($p('M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15')),
                'url' => route('admin.updates.index'),
                'active' => request()->routeIs('admin.updates.*'),
                'children' => [],
            ],
            [
                'label' => __('RJ Services'),
                'icon' => $ic($p('M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z')),
                'url' => route('admin.services.index'),
                'active' => request()->routeIs('admin.services.*'),
                'children' => [],
            ],
            [
                'label' => __('Settings'),
                'icon' => $ic($p('M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4')),
                'url' => route('admin.settings.index'),
                'active' => request()->routeIs('admin.settings.*'),
                'children' => [],
            ],
            [
                'label' => __('RJ Apps'),
                'icon' => $ic($p('M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z')),
                'url' => route('admin.apps.index'),
                'active' => request()->routeIs('admin.apps.*'),
                'children' => [],
            ],
            [
                'label' => __('RJ About'),
                'icon' => $ic($p('M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z')),
                'url' => route('admin.about.index'),
                'active' => request()->routeIs('admin.about.*'),
                'children' => [],
            ],
        ];

        $navSections = [
            ['title' => null, 'items' => $coreTop],
            ['title' => $groupLabels['theme'], 'items' => $themeNav],
            ['title' => $groupLabels['plugin'], 'items' => $pluginNav],
            ['title' => null, 'items' => $coreBottom],
        ];

        $rj_currentType = null;

        $rj_post = request()->route('post');
        if ($rj_post instanceof \App\Models\Post) {
            $rj_currentType = $rj_post->type;
        }

        if ($rj_currentType === null && request()->filled('type')) {
            $rj_currentType = (string) request('type');
        }

        if ($rj_currentType === null) {
            if (request()->routeIs('admin.pages.*')) {
                $rj_currentType = 'page';
            } elseif (request()->routeIs('admin.posts.*')) {
                $rj_currentType = 'post';
            }
        }

        $rj_isPage = $rj_currentType === 'page';
        $rj_isPost = $rj_currentType === 'post';

        foreach ($navSections as &$rj_section) {
            foreach ($rj_section['items'] as &$rj_item) {
                $rj_label = $rj_item['label'] ?? '';
                if ($rj_label === __('Posts')) {
                    $rj_item['active'] = $rj_isPost;
                } elseif ($rj_label === __('Pages')) {
                    $rj_item['active'] = $rj_isPage;
                }
            }
        }
        unset($rj_section, $rj_item);

        $mobMap = function (array $item) {
            return [
                'label'    => (string) ($item['label'] ?? ''),
                'icon'     => $item['icon'] ?? '',
                'url'      => $item['url'] ?? null,
                'active'   => (bool) ($item['active'] ?? false),
                'children' => array_map(fn ($c) => [
                    'label' => (string) ($c['label'] ?? ''),
                    'url'   => $c['url'] ?? '#',
                    'on'    => !empty($c['route']) && request()->routeIs($c['route']),
                ], $item['children'] ?? []),
            ];
        };

        $mobTabs = [];
        foreach ([0, 1, 3, 5] as $ix) { // Dashboard, Posts, Media, Appearance
            if (isset($navSections[0]['items'][$ix])) {
                $mobTabs[] = $mobMap($navSections[0]['items'][$ix]);
            }
        }

        $mobSections = [];
        foreach ($navSections as $sec) {
            $mobSections[] = [
                'title' => $sec['title'],
                'items' => array_map($mobMap, array_values($sec['items'])),
            ];
        }

        $searchIndex = [];
        foreach ($navSections as $section) {
            foreach ($section['items'] as $item) {
                $label = (string) ($item['label'] ?? '');
                $first = $item['url'] ?? ($item['children'][0]['url'] ?? null);
                if ($label !== '' && $first && $first !== '#') {
                    $searchIndex[] = ['title' => $label, 'path' => (string) ($section['title'] ?? ''), 'url' => $first];
                }
                foreach ($item['children'] as $child) {
                    if (!empty($child['label']) && !empty($child['url']) && $child['url'] !== '#') {
                        $searchIndex[] = ['title' => $child['label'], 'path' => $label, 'url' => $child['url']];
                    }
                }
            }
        }
        $searchIndex[] = ['title' => __('Profile'), 'path' => '', 'url' => route('admin.profile.edit')];
        $searchIndex[] = ['title' => __('Notifications'), 'path' => '', 'url' => route('admin.notifications.index')];

        $searchHints = [
            __('Search menus, settings, or ask AI...'),
            __('Try "Backup"'),
            __('Try "Users"'),
            __('Try "Site Health"'),
            __('Ask AI anything'),
        ];

        $searchTexts = [
            'recent'  => __('Recent'),
            'quick'   => __('Quick links'),
            'menu'    => __('Menu'),
            'results' => __('Results'),
            'ai'      => __('RJ AI Answer'),
        ];

        $logoMask = rj_logo_mask_url();

        $flagUrl = function (string $code) {
            $names = array_values(array_unique(array_filter([
                $code,
                strtolower($code),
                str_replace('_', '-', strtolower($code)),
                strtolower(preg_split('/[-_]/', $code)[0] ?? ''),
            ])));
            foreach ($names as $n) {
                foreach (['svg', 'webp', 'png', 'jpg', 'jpeg', 'gif', 'avif'] as $e) {
                    if (file_exists(public_path("images/flags/{$n}.{$e}"))) {
                        return asset("images/flags/{$n}.{$e}");
                    }
                }
            }
            return null;
        };

        $currentLocale = app()->getLocale();
        $langList = [];
        foreach (array_values((array) rj_available_locales()) as $loc) {
            $loc = (string) $loc;
            $name = class_exists('Locale') ? (string) \Locale::getDisplayName($loc, $loc) : '';
            if ($name === '' || $name === $loc) {
                $name = strtoupper($loc);
            } else {
                $name = \Illuminate\Support\Str::ucfirst($name);
            }
            $langList[] = [
                'code' => $loc,
                'name' => $name,
                'url' => route('admin.lang.switch', $loc),
                'flag' => $flagUrl($loc),
                'active' => $currentLocale === $loc,
            ];
        }
        $currentFlag = $flagUrl($currentLocale);

        $langTexts = [
            'search' => __('Search language...'),
            'none'   => __('No languages found'),
        ];
    @endphp

    <div class="rj-shell flex min-h-screen" x-data="rjAdminShell()" @keydown.window.prevent.cmd.k="openSearch()" @keydown.window.prevent.ctrl.k="openSearch()" @keydown.window="onKey($event)" @keydown.escape.window="searchOpen = false; notifMenu = false; langMenu = false; userMenu = false; sidebarOpen = false; sheet = null">

        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col min-w-0 max-w-full relative z-10">
            <header class="h-16 bg-white/90 backdrop-blur border-b border-gray-200 flex items-center justify-between gap-2 px-4 sm:px-6 sticky top-0 z-40">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" class="lg:hidden flex-shrink-0 p-2 -ms-2 text-gray-500 hover:text-gray-800 rounded-lg hover:bg-gray-100 transition" @click="sheet = '__more'" aria-label="{{ __('Menu') }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold text-gray-900 truncate">@yield('title', __('Dashboard'))</h1>
                </div>

                <div class="flex items-center gap-1 sm:gap-3 flex-shrink-0">

                    <button type="button" class="rj-sb" @click="openSearch()" aria-label="{{ __('Search') }}">
                        <span class="rj-sb-ic">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </span>
                        <span class="rj-sb-t" :class="hintShow ? 'is-on' : ''" x-text="hints[hintIdx]"></span>
                        <kbd x-text="isMac ? '⌘K' : 'Ctrl K'"></kbd>
                    </button>

                    <div class="rj-pw relative" @click.away="notifMenu = false">
                        <button @click="notifMenu = !notifMenu; if (notifMenu) { langMenu = false; userMenu = false; }" class="relative p-2 text-gray-400 hover:text-gray-600 transition rounded-full hover:bg-gray-100">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <span x-show="unreadCount > 0" x-cloak class="absolute top-1.5 right-1.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white" x-text="unreadCount"></span>
                        </button>

                        <div x-show="notifMenu" x-cloak x-transition class="rj-pop absolute end-0 mt-2 w-80 max-w-[calc(100vw-1.5rem)] bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden z-50">
                            <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100 bg-gradient-to-r from-violet-50 to-pink-50">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-sm font-bold text-gray-900">{{ __('Notifications') }}</h3>
                                    <span x-show="unreadCount > 0" x-cloak class="rounded-full bg-rj-purple px-2 py-0.5 text-[10px] font-bold text-white" x-text="unreadCount"></span>
                                </div>
                                <button type="button" @click="markAllRead()" class="text-xs font-medium text-rj-purple hover:underline">{{ __('Mark all read') }}</button>
                            </div>

                            <div class="rj-perm" x-show="notifPerm === 'default'" x-cloak>
                                <span class="flex-1">{{ __('Get alerts on your device even when this tab is in the background.') }}</span>
                                <button type="button" @click="askPerm()">{{ __('Enable') }}</button>
                            </div>

                            <div class="rj-notif-scroll max-h-80 overflow-y-auto">
                                <template x-if="notifications.length === 0">
                                    <div class="p-8 text-center text-sm text-gray-500">{{ __('No notifications yet.') }}</div>
                                </template>
                                <template x-for="n in notifications" :key="n.id">
                                    <a :href="n.action_url || '/admin/notifications'" class="rj-notif-item block px-4 py-3 border-b border-gray-50 hover:bg-gray-50" :class="!n.is_read ? 'is-unread bg-violet-50/40' : ''">
                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-full flex-shrink-0" :style="'background:' + (n.color || '#7c3aed') + '15; color:' + (n.color || '#7c3aed')">
                                                <span class="rj-ni" x-html="notifIcons[n.icon] || notifIcons['bell']"></span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 truncate" x-text="n.title"></p>
                                                <p class="text-xs text-gray-500 line-clamp-2 mt-0.5" x-text="n.message"></p>
                                                <p class="text-[10px] text-gray-400 mt-1" x-text="n.ago"></p>
                                            </div>
                                            <div x-show="!n.is_read" class="w-2 h-2 rounded-full bg-rj-purple flex-shrink-0 mt-1.5"></div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                            <a href="{{ route('admin.notifications.index') }}" class="block px-4 py-2.5 text-center text-xs font-medium text-gray-500 bg-gray-50 hover:text-rj-purple transition border-t border-gray-100">
                                {{ __('View All Notifications') }}
                            </a>
                        </div>
                    </div>

                    <div class="rj-pw relative" @click.away="langMenu = false">
                        <button @click="toggleLang()" class="flex items-center gap-2 px-2.5 py-2 rounded-lg hover:bg-gray-100 transition text-sm text-gray-600" :class="langMenu ? 'bg-gray-100' : ''" aria-haspopup="listbox" :aria-expanded="langMenu">
                            @if ($currentFlag)
                                <img src="{{ $currentFlag }}" alt="{{ strtoupper($currentLocale) }}" class="rj-flag rj-flag-sm">
                            @else
                                <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/></svg>
                            @endif
                            <span class="rj-lang-code uppercase text-xs font-semibold">{{ $currentLocale }}</span>
                            <svg class="rj-lang-chev w-3.5 h-3.5 opacity-60 transition-transform" :class="langMenu ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="langMenu" x-cloak x-transition class="rj-pop rj-lang-menu">
                            <div class="rj-lang-search">
                                <div class="relative">
                                    <svg class="w-4 h-4 text-gray-400 absolute top-1/2 -translate-y-1/2 start-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.3-4.3"/></svg>
                                    <input type="text"
                                           x-ref="langInput"
                                           x-model="langQuery"
                                           @keydown.enter.prevent="pickLang()"
                                           class="w-full ps-9 pe-8 py-2 text-sm bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-rj-purple/30 focus:border-rj-purple"
                                           placeholder="{{ $langTexts['search'] }}"
                                           autocomplete="off"
                                           spellcheck="false">
                                    <button type="button" x-show="langQuery.length > 0" x-cloak @click="langQuery = ''; $refs.langInput.focus()" class="absolute top-1/2 -translate-y-1/2 end-2 p-1 text-gray-400 hover:text-gray-600" aria-label="{{ __('Clear') }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
                                    </button>
                                </div>
                            </div>

                            <div class="rj-lang-list" role="listbox" @wheel.stop>
                                <template x-for="l in filteredLangs" :key="l.code">
                                    <a :href="l.url" class="rj-lang-it flex items-center gap-3 px-4 py-2 text-sm" :class="l.active ? 'is-on font-semibold text-gray-900' : 'text-gray-700'" role="option" :aria-selected="l.active">
                                        <template x-if="l.flag">
                                            <img :src="l.flag" :alt="l.code" class="rj-flag">
                                        </template>
                                        <template x-if="!l.flag">
                                            <span class="rj-flag"></span>
                                        </template>
                                        <span class="flex-1 truncate" x-text="l.name"></span>
                                        <span class="uppercase text-[11px] font-medium text-gray-400" x-text="l.code"></span>
                                        <svg x-show="l.active" class="w-4 h-4 text-rj-purple flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </a>
                                </template>
                                <div x-show="filteredLangs.length === 0" x-cloak class="px-4 py-6 text-center text-sm text-gray-500">{{ $langTexts['none'] }}</div>
                            </div>

                            <div class="rj-lang-foot" x-text="filteredLangs.length + ' / ' + langs.length"></div>
                        </div>
                    </div>

                    <div class="relative" @click.away="userMenu = false">
                        <button @click="userMenu = !userMenu; if (userMenu) { langMenu = false; notifMenu = false; }" class="flex items-center gap-3 px-2 py-1.5 rounded-lg hover:bg-gray-100 transition">
                            <div class="h-9 w-9 rounded-full bg-gradient-to-br from-rj-purple to-rj-pink flex items-center justify-center text-white text-sm font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="hidden sm:block text-start">
                                <div class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</div>
                            </div>
                            <svg class="w-3.5 h-3.5 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="userMenu" x-cloak x-transition class="rj-um absolute end-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-100 py-1 rj-fade-in z-20">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <div class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</div>
                                <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</div>
                            </div>

                            <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                {{ __('Profile') }}
                            </a>

                            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                {{ __('View Site') }}
                            </a>

                            <div class="border-t border-gray-100 mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        {{ __('Logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </header>

            <main class="rj-main p-4 sm:p-6 flex-1 min-w-0">
                @if ($errors->any())
                    <div class="rj-alert mb-4 bg-red-50 border-s-4 border-red-500 text-red-800 px-4 py-3 rounded-e-lg rj-fade-in">
                        <ul class="text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="rj-alert mb-4 bg-green-50 border-s-4 border-green-500 text-green-800 px-4 py-3 rounded-e-lg rj-fade-in">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rj-alert mb-4 bg-red-50 border-s-4 border-red-500 text-red-800 px-4 py-3 rounded-e-lg rj-fade-in">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <div class="rj-sm" x-show="searchOpen" x-cloak role="dialog" aria-modal="true" aria-label="{{ __('Search') }}">
            <div class="rj-sm-back"
                 @click="searchOpen = false"
                 x-show="searchOpen"
                 x-transition:enter="rj-o-e" x-transition:enter-start="rj-o-0" x-transition:enter-end="rj-o-1"
                 x-transition:leave="rj-o-l" x-transition:leave-start="rj-o-1" x-transition:leave-end="rj-o-0"></div>

            <div class="rj-sm-box"
                 x-show="searchOpen"
                 x-transition:enter="rj-b-e" x-transition:enter-start="rj-b-0" x-transition:enter-end="rj-b-1"
                 x-transition:leave="rj-b-l" x-transition:leave-start="rj-b-1" x-transition:leave-end="rj-b-0">
                <div class="rj-sm-in">
                    <div class="rj-sm-load" :class="searchLoading ? 'is-on' : ''"><i></i></div>

                    <div class="rj-sm-head">
                        <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                        <input type="text"
                               class="rj-sm-input"
                               x-ref="searchInput"
                               x-model="searchQuery"
                               @input.debounce.400ms="performSearch()"
                               @keydown.arrow-down.prevent="move(1)"
                               @keydown.arrow-up.prevent="move(-1)"
                               @keydown.enter.prevent="openActive()"
                               placeholder="{{ __('Search menus, settings, or ask AI...') }}"
                               autocomplete="off"
                               spellcheck="false">
                        <button type="button" class="rj-sm-x" x-show="searchQuery.length > 0" x-cloak @click="searchQuery = ''; $refs.searchInput.focus()" aria-label="{{ __('Clear') }}">
                            <svg fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                        </button>
                        <button type="button" class="rj-sm-esc" @click="searchOpen = false">ESC</button>
                        <button type="button" class="rj-sm-x rj-sm-esc-m" @click="searchOpen = false" aria-label="{{ __('Close') }}">
                            <svg fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                        </button>
                    </div>

                    <div class="rj-sm-list">
                        <template x-for="item in items" :key="item.kind + '|' + item.url">
                            <div>
                                <div class="rj-sm-gh" x-show="item.head" x-text="item.group"></div>
                                <a :href="item.url"
                                   class="rj-sm-it"
                                   :class="{ 'is-active': activeIndex === item.i, 'is-ai-answer': item.kind === 'ai-answer' }"
                                   :data-i="item.i"
                                   :style="'--i:' + item.i"
                                   @mouseenter="activeIndex = item.i"
                                   @click="item.kind === 'ai-answer' ? null : remember(item)">
                                    <span class="rj-sm-ic" x-html="icons[item.kind] || icons['ai']"></span>
                                    <span class="rj-sm-tx">
                                        <b x-html="item.kind === 'ai-answer' ? item.title : hl(item.title)"></b>
                                        <template x-if="item.kind === 'ai-answer'">
                                            <small class="ai-text" x-text="item.sub"></small>
                                        </template>
                                        <template x-if="item.kind !== 'ai-answer' && item.sub">
                                            <small class="truncate-txt" x-html="hl(item.sub)"></small>
                                        </template>
                                    </span>
                                    <span class="rj-sm-url" x-show="item.kind !== 'ai-answer' && item.kind !== 'ai'" x-text="short(item.url)"></span>
                                    <svg class="rj-sm-go" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9 10l-5 5 5 5M20 4v7a4 4 0 01-4 4H4"/></svg>
                                </a>
                            </div>
                        </template>

                        <div class="rj-sm-empty" x-show="searchQuery.trim().length > 0 && !searchLoading && !hasResults" x-cloak>
                            <svg fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3M8.5 11h5"/></svg>
                            {{ __('No results found for') }} "<strong x-text="searchQuery"></strong>"
                        </div>
                    </div>

                    <div class="rj-sm-foot">
                        <div class="rj-sm-keys">
                            <span><kbd>↑</kbd><kbd>↓</kbd> {{ __('Navigate') }}</span>
                            <span><kbd>↵</kbd> {{ __('Open') }}</span>
                            <span><kbd>Esc</kbd> {{ __('Close') }}</span>
                        </div>
                        <span class="rj-sm-pw">
                            <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            {{ __('Powered by RJ AI Engine') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Mobile bottom navigation ===== --}}
        <nav class="rj-bn" aria-label="{{ __('Menu') }}">
            <template x-for="t in mobTabs" :key="t.label">
                <button type="button" class="rj-bn-it" :class="(t.active || sheet === t.label) ? 'is-on' : ''" @click="tapTab(t)">
                    <span class="rj-bn-ic" x-html="t.icon"></span>
                    <span class="rj-bn-lb" x-text="t.label"></span>
                </button>
            </template>
            <button type="button" class="rj-bn-it" :class="(sheet === '__more' || !mobTabs.some(t => t.active)) ? 'is-on' : ''" @click="sheet = (sheet === '__more') ? null : '__more'">
                <span class="rj-bn-ic">
                    <svg fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                </span>
                <span class="rj-bn-lb">{{ __('Menu') }}</span>
            </button>
        </nav>

        <div class="rj-mob">
            <div class="rj-sh-back" x-show="sheet" x-cloak @click="sheet = null"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

            {{-- Sub-menu sheet (Appearance, Posts, Media...) --}}
            <div class="rj-sh" x-show="sheet && sheet !== '__more'" x-cloak
                 x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition ease-in duration-180" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
                <div class="rj-sh-handle" @touchstart.passive="touchY = $event.touches[0].clientY" @touchend="if ($event.changedTouches[0].clientY - touchY > 50) sheet = null"><i></i></div>
                <div class="rj-sh-head">
                    <b x-text="sheetTab ? sheetTab.label : ''"></b>
                    <button type="button" class="rj-sh-x" @click="sheet = null" aria-label="{{ __('Close') }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>
                <div class="rj-sh-body">
                    <div class="rj-sh-grid">
                        <template x-for="c in (sheetTab ? sheetTab.children : [])" :key="c.url">
                            <a :href="c.url" class="rj-sh-tile" :class="c.on ? 'is-on' : ''" x-text="c.label"></a>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Full menu sheet --}}
            <div class="rj-sh" x-show="sheet === '__more'" x-cloak
                 x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0"
                 x-transition:leave="transition ease-in duration-180" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full">
                <div class="rj-sh-handle" @touchstart.passive="touchY = $event.touches[0].clientY" @touchend="if ($event.changedTouches[0].clientY - touchY > 50) sheet = null"><i></i></div>
                <div class="rj-sh-body">
                    <div class="rj-sh-user">
                        <div class="rj-sh-av">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-gray-900 truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ ucfirst(auth()->user()->role) }} · {{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="rj-sh-quick">
                        <button type="button" class="rj-sh-q" @click="sheet = null; openSearch()">
                            <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.3-4.3"/></svg>
                            {{ __('Search') }}
                        </button>
                        <a href="{{ route('admin.notifications.index') }}" class="rj-sh-q">
                            <svg fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            <span class="rj-dot" x-show="unreadCount > 0" x-cloak x-text="unreadCount"></span>
                            {{ __('Notifications') }}
                        </a>
                        <button type="button" class="rj-sh-q" @click="sheet = null; $nextTick(() => { langMenu = true })">
                            <svg fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/></svg>
                            {{ strtoupper($currentLocale) }}
                        </button>
                        <a href="{{ route('home') }}" target="_blank" class="rj-sh-q">
                            <svg fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            {{ __('View Site') }}
                        </a>
                    </div>

                    <template x-for="(sec, si) in mobSections" :key="si">
                        <div x-show="sec.items.length > 0">
                            <div class="rj-sh-div" x-show="si > 0"></div>
                            <div class="rj-sh-sec" x-show="sec.title" x-text="sec.title"></div>
                            <template x-for="(it, ii) in sec.items" :key="si + '-' + ii">
                                <div>
                                    <template x-if="it.children.length === 0">
                                        <a :href="it.url || '#'" class="rj-sh-row" :class="it.active ? 'is-on' : ''">
                                            <span x-html="it.icon"></span>
                                            <span x-text="it.label"></span>
                                        </a>
                                    </template>
                                    <template x-if="it.children.length > 0">
                                        <div>
                                            <button type="button" class="rj-sh-row" :class="it.active ? 'is-on' : ''" @click="grp = (grp === si + '-' + ii) ? null : si + '-' + ii">
                                                <span x-html="it.icon"></span>
                                                <span x-text="it.label"></span>
                                                <svg class="rj-sh-chev" :class="(grp === si + '-' + ii) ? 'is-open' : ''" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                                            </button>
                                            <div class="rj-sh-sub" x-show="grp === si + '-' + ii || it.active && grp === null" x-cloak x-collapse>
                                                <template x-for="c in it.children" :key="c.url">
                                                    <a :href="c.url" :class="c.on ? 'is-on' : ''" x-text="c.label"></a>
                                                </template>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rj-sh-out">{{ __('Logout') }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="rj-toasts" aria-live="polite" role="region">
            <template x-for="t in toasts" :key="t.key">
                <div class="rj-toast" :class="t.leaving ? 'is-leaving' : ''" :style="'--c:' + t.color">
                    <a :href="t.url" class="rj-toast-body">
                        <span class="rj-toast-ic" x-html="notifIcons[t.icon] || notifIcons['bell']"></span>
                        <span class="rj-toast-tx">
                            <b x-text="t.title"></b>
                            <p x-text="t.message"></p>
                            <small x-text="t.ago"></small>
                        </span>
                    </a>
                    <button type="button" class="rj-toast-x" @click="closeToast(t)" aria-label="{{ __('Close') }}">
                        <svg fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                    <i class="rj-toast-bar" @animationend="closeToast(t)"></i>
                </div>
            </template>
        </div>

    </div>

    <script>
        function rjAdminShell() {
            const urls = {
                recent: @js(route('admin.notifications.recent')),
                markAll: @js(route('admin.notifications.mark-all-read')),
                search: @js(route('admin.search')),
                notifPage: @js(route('admin.notifications.index')),
                favicon: @js(asset('images/favicon.png')),
                csrf: @js(csrf_token())
            };
            const T = @js($searchTexts);
            const svg = function (d) {
                return '<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="' + d + '"/></svg>';
            };
            const icons = {
                menu: svg('M4 6h16M4 12h16M4 18h7'),
                quick: svg('M13 10V3L4 14h7v7l9-11h-7z'),
                recent: svg('M12 8v4l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z'),
                result: svg('M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'),
                ai: svg('M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z')
            };

            const notifIcons = {
                'bell': svg('M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9'),
                'check': svg('M5 13l4 4L19 7'),
                'success': svg('M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'),
                'user': svg('M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'),
                'alert-triangle': svg('M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'),
                'alert-circle': svg('M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'),
                'info': svg('M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'),
                'message': svg('M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'),
                'chat': svg('M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'),
                'inbox': svg('M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4'),
                'settings': svg('M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z')
            };
            let audioEl = null;
            let baseTitle = document.title;
            let baseFavicon = null;
            let favImg = null;
            let blinkTimer = null;
            const blinkText = '🔔 ' + @js(__('New notification'));

            const norm = function (s) {
                return String(s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            };
            const esc = function (s) {
                return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
            };

            return {
                sheet: null,
                grp: null,
                touchY: 0,
                mobTabs: @js($mobTabs),
                mobSections: @js($mobSections),

                userMenu: false,
                langMenu: false,
                notifMenu: false,
                sidebarOpen: false,
                notifications: [],
                unreadCount: 0,

                langs: @js($langList),
                langQuery: '',

                searchOpen: false,
                searchQuery: '',
                searchLoading: false,
                serverResults: [],
                searchAnswer: null,
                activeIndex: 0,
                reqId: 0,
                recent: [],

                hints: @js($searchHints),
                hintIdx: 0,
                hintShow: true,
                isMac: /Mac|iPhone|iPad/i.test(navigator.platform || navigator.userAgent),

                menuIndex: @js($searchIndex),
                icons: icons,
                notifIcons: notifIcons,
                toasts: [],
                toastSeq: 0,
                soundPending: false,
                notifSoundEnabled: @js(rj_get_option('notification_sound_enabled_' . auth()->id(), '1') === '1'),
                notifSoundVolume: @js(max(0, min(100, (int) rj_get_option('notification_sound_volume_' . auth()->id(), 50))) / 100),
                notifSoundFile: @js(asset('sounds/notifications/' . rj_get_option('notification_sound_' . auth()->id(), 'nexus1') . '.wav')),
                notifPerm: ('Notification' in window) ? Notification.permission : 'unsupported',

                init() {
                    document.addEventListener('visibilitychange', () => {
                        this.updateTabBadge();
                        if (!document.hidden) this.pushNew();
                    });

                    this.$watch('unreadCount', () => this.updateTabBadge());

                    const unlockSound = () => {
                        if (this.soundPending) { this.soundPending = false; this.playSound(); }
                    };
                    ['click', 'keydown', 'touchstart'].forEach(ev => document.addEventListener(ev, unlockSound, { passive: true }));

                    this.fetchNotifications();
                    setInterval(() => this.fetchNotifications(), 15000);

                    setInterval(() => {
                        this.hintShow = false;
                        setTimeout(() => {
                            this.hintIdx = (this.hintIdx + 1) % this.hints.length;
                            this.hintShow = true;
                        }, 260);
                    }, 3400);

                    this.$watch('searchQuery', () => {
                        this.activeIndex = 0;
                        if (this.searchQuery.trim().length < 2) {
                            this.serverResults = [];
                            this.searchAnswer = null;
                            this.searchLoading = false;
                        }
                    });

                    this.$watch('searchOpen', (v) => {
                        document.body.style.overflow = v ? 'hidden' : '';
                        if (!v) {
                            this.searchQuery = '';
                            this.serverResults = [];
                            this.searchAnswer = null;
                            this.searchLoading = false;
                        }
                    });

                    this.$watch('langMenu', (v) => {
                        if (v) {
                            this.langQuery = '';
                            this.$nextTick(() => {
                                if (this.$refs.langInput) this.$refs.langInput.focus();
                                const list = this.$root.querySelector('.rj-lang-list');
                                const el = this.$root.querySelector('.rj-lang-it.is-on');
                                if (list && el) list.scrollTop = Math.max(0, el.offsetTop - list.clientHeight / 2 + el.offsetHeight / 2);
                            });
                        }
                    });

                    this.$watch('sidebarOpen', (v) => {
                        if (window.innerWidth < 1024) document.body.style.overflow = v ? 'hidden' : '';
                    });

                    this.$watch('sheet', (v) => {
                        if (window.innerWidth < 1024) document.body.style.overflow = v ? 'hidden' : '';
                    });
                },

                get sheetTab() {
                    return this.mobTabs.find(t => t.label === this.sheet) || null;
                },

                tapTab(t) {
                    if (t.children && t.children.length) {
                        this.sheet = (this.sheet === t.label) ? null : t.label;
                    } else if (t.url) {
                        window.location.href = t.url;
                    }
                },

                toggleLang() {
                    this.langMenu = !this.langMenu;
                    if (this.langMenu) {
                        this.notifMenu = false;
                        this.userMenu = false;
                    }
                },

                get filteredLangs() {
                    const q = norm(this.langQuery).trim();
                    if (!q) return this.langs;
                    return this.langs.filter(l => norm(l.name).indexOf(q) > -1 || norm(l.code).indexOf(q) > -1);
                },

                pickLang() {
                    const first = this.filteredLangs[0];
                    if (first) window.location.href = first.url;
                },

                fetchNotifications() {
                    fetch(urls.recent, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        this.unreadCount = data.unread;
                        this.notifications = data.notifications;
                        this.pushNew();
                    })
                    .catch((e) => { console.error('Bildiriş fetch xətası:', e); });
                },

                getSeen() {
                    try {
                        const raw = JSON.parse(localStorage.getItem('rj-notif-seen') || '[]');
                        return Array.isArray(raw) ? raw.map(String) : [];
                    } catch (e) { return []; }
                },

                markSeen(id) {
                    const list = this.getSeen();
                    if (list.indexOf(String(id)) === -1) list.push(String(id));
                    try { localStorage.setItem('rj-notif-seen', JSON.stringify(list.slice(-200))); } catch (e) {}
                },

                canDevice() {
                    return this.notifPerm === 'granted';
                },

                askPerm() {
                    if (!('Notification' in window)) return;
                    Notification.requestPermission().then(p => { this.notifPerm = p; });
                },

                pushNew() {
                    const seen = this.getSeen();
                    const fresh = this.notifications
                        .filter(n => !n.is_read && seen.indexOf(String(n.id)) === -1)
                        .slice(0, 3);

                    let shown = false;

                    fresh.forEach((n) => {
                        if (this.canDevice() && document.hidden) {
                            this.markSeen(n.id);
                            this.deviceNotify(n);
                            shown = true;
                        } else if (!document.hidden) {
                            this.markSeen(n.id);
                            this.showToast(n);
                            shown = true;
                        }
                    });

                    if (shown) this.playSound();
                },

                tabTitle() {
                    const n = this.unreadCount || 0;
                    return n > 0 ? '(' + (n > 99 ? '99+' : n) + ') ' + baseTitle : baseTitle;
                },

                updateTabBadge() {
                    const n = this.unreadCount || 0;
                    this.drawFavicon(n);
                    this.toggleBlink(n > 0 && document.hidden);
                },

                toggleBlink(on) {
                    if (!on) {
                        if (blinkTimer) { clearInterval(blinkTimer); blinkTimer = null; }
                        document.title = this.tabTitle();
                        return;
                    }
                    if (blinkTimer) return;
                    let flip = false;
                    blinkTimer = setInterval(() => {
                        flip = !flip;
                        document.title = flip ? blinkText : this.tabTitle();
                    }, 1200);
                },

                drawFavicon(n) {
                    const link = document.querySelector('link[rel~="icon"]');
                    if (!link) return;
                    if (!baseFavicon) baseFavicon = link.href;
                    if (n <= 0) { link.href = baseFavicon; return; }

                    if (!favImg) {
                        favImg = new Image();
                        favImg.onload = () => this.drawFavicon(this.unreadCount || 0);
                        favImg.src = baseFavicon;
                        return;
                    }
                    if (!favImg.complete || !favImg.naturalWidth) return;

                    try {
                        const c = document.createElement('canvas');
                        c.width = c.height = 64;
                        const x = c.getContext('2d');
                        x.drawImage(favImg, 0, 0, 64, 64);
                        x.beginPath();
                        x.arc(46, 18, 17, 0, Math.PI * 2);
                        x.fillStyle = '#ef4444';
                        x.fill();
                        x.lineWidth = 3;
                        x.strokeStyle = '#ffffff';
                        x.stroke();
                        x.fillStyle = '#ffffff';
                        x.font = 'bold 22px sans-serif';
                        x.textAlign = 'center';
                        x.textBaseline = 'middle';
                        x.fillText(n > 9 ? '9+' : String(n), 46, 19);
                        link.type = 'image/png';
                        link.href = c.toDataURL('image/png');
                    } catch (e) {}
                },

                playSound() {
                    if (!this.notifSoundEnabled) return;
                    try {
                        if (!audioEl) audioEl = new Audio(this.notifSoundFile);
                        audioEl.volume = this.notifSoundVolume;
                        audioEl.currentTime = 0;
                        const p = audioEl.play();
                        if (p && p.catch) p.catch(() => { this.soundPending = true; });
                    } catch (e) {
                        console.error('Audio xətası:', e);
                    }
                },

                deviceNotify(n) {
                    try {
                        const note = new Notification(n.title || 'Notification', {
                            body: n.message || '',
                            tag: 'rj-' + n.id,
                            icon: urls.favicon,
                            silent: true
                        });
                        note.onclick = () => {
                            window.focus();
                            window.location.href = n.action_url || urls.notifPage;
                            note.close();
                        };
                    } catch (e) {
                        this.showToast(n);
                    }
                },

                showToast(n) {
                    this.toasts.push({
                        key: 't' + (++this.toastSeq),
                        title: n.title || '',
                        message: n.message || '',
                        url: n.action_url || urls.notifPage,
                        color: n.color || '#7c3aed',
                        icon: n.icon || 'bell',
                        ago: n.ago || '',
                        leaving: false
                    });
                    if (this.toasts.length > 4) this.toasts.shift();
                },

                closeToast(t) {
                    if (t.leaving) return;
                    t.leaving = true;
                    setTimeout(() => { this.toasts = this.toasts.filter(x => x.key !== t.key); }, 230);
                },

                markAllRead() {
                    fetch(urls.markAll, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': urls.csrf
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            this.unreadCount = 0;
                            this.notifications.forEach(n => n.is_read = true);
                        }
                    })
                    .catch(() => {});
                },

                loadRecent() {
                    try {
                        const raw = JSON.parse(localStorage.getItem('rj-admin-recent') || '[]');
                        this.recent = Array.isArray(raw) ? raw.slice(0, 5) : [];
                    } catch (e) {
                        this.recent = [];
                    }
                },

                remember(item) {
                    if (!item || item.kind === 'ai-answer' || item.kind === 'ai' || !item.url || item.url === '#') return;
                    const entry = { title: item.title, path: item.path || '', url: item.url };
                    const list = this.recent.filter(r => r.url !== entry.url);
                    list.unshift(entry);
                    this.recent = list.slice(0, 5);
                    try { localStorage.setItem('rj-admin-recent', JSON.stringify(this.recent)); } catch (e) {}
                },

                openSearch() {
                    this.loadRecent();
                    this.activeIndex = 0;
                    this.notifMenu = false;
                    this.langMenu = false;
                    this.userMenu = false;
                    this.sidebarOpen = false;
                    this.sheet = null;
                    this.searchOpen = true;
                    this.$nextTick(() => { if (this.$refs.searchInput) this.$refs.searchInput.focus(); });
                },

                onKey(e) {
                    if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey || this.searchOpen) return;
                    const el = document.activeElement;
                    const tag = el ? el.tagName : '';
                    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || (el && el.isContentEditable)) return;
                    e.preventDefault();
                    this.openSearch();
                },

                performSearch() {
                    const q = this.searchQuery.trim();
                    if (q.length < 2) {
                        this.serverResults = [];
                        this.searchAnswer = null;
                        this.searchLoading = false;
                        return;
                    }
                    const id = ++this.reqId;
                    this.searchLoading = true;
                    fetch(urls.search + '?q=' + encodeURIComponent(q), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (id !== this.reqId) return;

                        this.searchAnswer = data.answer || null;
                        this.serverResults = (data.menus || []).map(r => ({
                            title: r.title || '',
                            sub: r.desc || '',
                            url: r.url || '#'
                        }));
                        this.searchLoading = false;
                    })
                    .catch(() => {
                        if (id === this.reqId) this.searchLoading = false;
                    });
                },

                localMatches(q) {
                    const tokens = norm(q).split(/\s+/).filter(Boolean);
                    if (!tokens.length) return [];
                    const scored = [];
                    this.menuIndex.forEach((m) => {
                        const title = norm(m.title);
                        const hay = title + ' ' + norm(m.path);
                        if (!tokens.every(t => hay.indexOf(t) > -1)) return;
                        let score = 0;
                        tokens.forEach((t) => {
                            if (title.indexOf(t) === 0) score += 3;
                            else if (title.indexOf(t) > -1) score += 2;
                            else score += 1;
                        });
                        scored.push({ m: m, score: score });
                    });
                    scored.sort((a, b) => b.score - a.score);
                    return scored.slice(0, 8).map(s => s.m);
                },

                get items() {
                    const q = this.searchQuery.trim();
                    let out = [];

                    if (!q) {
                        this.recent.forEach((r) => {
                            out.push({ kind: 'recent', group: T.recent, title: r.title, path: r.path, sub: r.path, url: r.url });
                        });
                        this.menuIndex.filter(m => !m.path).slice(0, 7).forEach((m) => {
                            out.push({ kind: 'quick', group: T.quick, title: m.title, path: '', sub: '', url: m.url });
                        });
                    } else {
                        const seen = {};

                        if (this.searchAnswer) {
                            out.push({
                                kind: 'ai-answer',
                                group: T.ai,
                                title: 'RJ AI Assistant',
                                path: '',
                                sub: this.searchAnswer,
                                url: '#'
                            });
                        }

                        this.localMatches(q).forEach((m) => {
                            seen[m.url] = true;
                            out.push({ kind: 'menu', group: T.menu, title: m.title, path: m.path, sub: m.path, url: m.url });
                        });

                        this.serverResults.forEach((r) => {
                            if (seen[r.url]) return;
                            seen[r.url] = true;
                            out.push({ kind: 'result', group: T.results, title: r.title, path: '', sub: r.sub, url: r.url });
                        });
                    }

                    let last = null;
                    out.forEach((it, i) => {
                        it.head = it.group !== last;
                        last = it.group;
                        it.i = i;
                    });
                    return out;
                },

                get hasResults() {
                    return this.items.some(i => i.kind !== 'ai-answer');
                },

                move(d) {
                    const n = this.items.length;
                    if (!n) return;
                    this.activeIndex = (this.activeIndex + d + n) % n;
                    this.$nextTick(() => {
                        const el = this.$root.querySelector('[data-i="' + this.activeIndex + '"]');
                        if (el) el.scrollIntoView({ block: 'nearest' });
                    });
                },

                openActive() {
                    const it = this.items[this.activeIndex];
                    if (!it) return;
                    if (it.kind === 'ai-answer') return;
                    this.remember(it);
                    window.location.href = it.url;
                },

                short(u) {
                    try {
                        const x = new URL(u, window.location.origin);
                        return x.pathname + x.search;
                    } catch (e) {
                        return u;
                    }
                },

                hl(text) {
                    const s = String(text || '');
                    const toks = this.searchQuery.trim().split(/\s+/).filter(Boolean);
                    if (!toks.length) return esc(s);
                    const re = new RegExp('(' + toks.map(x => x.replace(/[.*+?^$()|[\]\\{}]/g, '\\$&')).join('|') + ')', 'gi');
                    return s.split(re).map((part, i) => i % 2 ? '<mark>' + esc(part) + '</mark>' : esc(part)).join('');
                }
            };
        }
    </script>

    @include('admin.partials.media-picker')

</body>
</html>
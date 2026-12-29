@extends('xxx-verse::layout')

@section('title', (isset($post) ? $post->title : __('Post')) . ' — ' . rj_get_option('site_name', config('app.name')))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@300;400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
.rj-frontend-main{
    --xv-ink:#F5F5F5;
    --xv-soft:#8A8A8A;
    --xv-neon:#FF2E63;
    --xv-neon-2:#00F0FF;
    --xv-bg:#151515;
    --xv-surface:#1E1E1E;
    --xv-line:rgba(255,255,255,.08);
    --xv-display:'Bebas Neue','Anton',sans-serif;
    --xv-label:'Space Grotesk','Inter',sans-serif;
    --xv-body:'Inter',system-ui,sans-serif;
    background:var(--xv-bg);
    color:var(--xv-ink);
    font:400 16px/1.75 var(--xv-body);
    overflow:clip;
    scroll-behavior:smooth;
    position:relative;
    isolation:isolate;
}
.rj-frontend-main::before{
    content:"";
    position:absolute;
    inset:0;
    background:
        radial-gradient(ellipse 60% 40% at 50% 0%, rgba(255,46,99,.10), transparent 70%),
        radial-gradient(ellipse 40% 30% at 90% 30%, rgba(0,240,255,.06), transparent 70%);
    pointer-events:none;
    z-index:-1;
}
.rj-single-container{max-width:980px;margin:0 auto;padding:32px 20px 64px;position:relative;z-index:1}
.rj-single-header{position:relative;isolation:isolate;max-width:940px;text-align:left;padding-top:24px;margin-bottom:48px}
.rj-script{
    position:absolute;
    z-index:-1;
    left:-8px;
    top:-8px;
    font:400 clamp(100px,16vw,200px)/1 var(--xv-display);
    color:transparent;
    -webkit-text-stroke:1.5px rgba(255,46,99,.35);
    letter-spacing:.02em;
    text-transform:uppercase;
    white-space:nowrap;
    animation:rj-write 2.4s cubic-bezier(.6,0,.3,1) both;
    text-shadow:0 0 60px rgba(255,46,99,.15);
}
.rj-single-breadcrumb{display:flex;flex-wrap:wrap;justify-content:flex-start;align-items:center;gap:8px 14px;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--xv-soft);margin-bottom:56px;font-family:var(--xv-label)}
.rj-single-breadcrumb a{color:inherit;text-decoration:none;transition:color .2s}
.rj-single-breadcrumb a:hover{color:var(--xv-neon)}
.rj-intro{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
.rj-single-title{
    font:700 clamp(38px,5vw,64px)/.95 var(--xv-display);
    letter-spacing:.02em;
    text-transform:uppercase;
    margin:0;
    color:var(--xv-ink);
    animation:rj-up .9s .3s both;
}
.rj-single-excerpt{
    font:400 15px/1.7 var(--xv-body);
    color:var(--xv-soft);
    margin:0 0 24px;
    animation:rj-up .9s .5s both;
}
.rj-intro-foot{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;animation:rj-up .9s .7s both}
.rj-single-meta{display:flex;flex-wrap:wrap;justify-content:flex-start;gap:6px 16px;color:var(--xv-neon);font-family:var(--xv-label);font-weight:600;font-size:12px;letter-spacing:.08em;text-transform:uppercase}
.rj-single-meta a{color:inherit;text-decoration:none}
.rj-single-meta a:hover{color:var(--xv-neon-2)}
.rj-single-meta-item{display:inline-flex;align-items:center;gap:8px}
.rj-single-meta svg{width:14px;height:14px;stroke-width:1.6}
.rj-pill{
    background:var(--xv-neon);
    color:var(--xv-bg);
    text-decoration:none;
    border-radius:999px;
    padding:12px 28px;
    font-family:var(--xv-label);
    font-size:12px;
    font-weight:700;
    letter-spacing:.1em;
    text-transform:uppercase;
    transition:transform .3s,box-shadow .3s;
}
.rj-pill:hover{
    color:var(--xv-bg);
    transform:translateY(-2px);
    box-shadow:0 0 32px rgba(255,46,99,.55);
}
.rj-single-grid{display:block}
.rj-single-card{max-width:720px;margin:0 auto;scroll-margin-top:96px;background:none;border:0;box-shadow:none;padding:0;overflow:visible}
.rj-single-hero{
    margin:0 0 36px;
    border-radius:10px;
    overflow:hidden;
    border:1px solid var(--xv-line);
    animation:rj-open 1.3s .6s cubic-bezier(.7,0,.2,1) both;
}
.rj-single-hero img{display:block;width:100%;height:clamp(220px,34vw,400px);object-fit:cover;transition:transform 1.2s}
.rj-single-hero:hover img{transform:scale(1.04)}
.rj-single-content{font-size:16px;line-height:1.75;color:var(--xv-ink)}
.rj-single-content>*{margin:0 0 18px}
.rj-single-content h2,.rj-single-content h3,.rj-single-content h4{
    font-family:var(--xv-display);
    font-weight:700;
    letter-spacing:.02em;
    text-transform:uppercase;
    line-height:.95;
    color:var(--xv-ink);
    margin:36px 0 16px;
}
.rj-single-content h2{font-size:clamp(32px,4vw,44px)}
.rj-single-content h3{font-size:clamp(24px,3vw,32px)}
.rj-single-content h4{font-size:20px}
.rj-single-content p{margin:0 0 18px}
.rj-single-content a{
    color:var(--xv-neon);
    text-decoration:underline;
    text-decoration-color:rgba(255,46,99,.4);
    text-underline-offset:4px;
    text-decoration-thickness:1px;
    transition:color .2s,text-decoration-color .2s;
}
.rj-single-content a:hover{color:var(--xv-neon-2);text-decoration-color:var(--xv-neon-2)}
.rj-single-content strong{color:var(--xv-neon-2)}
.rj-single-content blockquote{
    margin:32px 0;
    padding:20px 28px;
    border-left:3px solid var(--xv-neon);
    background:var(--xv-surface);
    font:400 18px/1.6 var(--xv-body);
    color:var(--xv-ink);
}
.rj-single-content ul,.rj-single-content ol{margin:0 0 24px;padding-left:24px}
.rj-single-content li{margin-bottom:8px}
.rj-single-content li::marker{color:var(--xv-neon)}
.rj-single-content code{
    padding:2px 8px;
    background:var(--xv-surface);
    border:1px solid var(--xv-line);
    border-radius:4px;
    font-size:.9em;
    color:var(--xv-neon-2);
}
.rj-single-content pre{
    padding:20px;
    background:var(--xv-surface);
    border:1px solid var(--xv-line);
    border-radius:8px;
    overflow-x:auto;
    font-size:14px;
    line-height:1.6;
}
.rj-single-content pre code{padding:0;border:0;background:transparent;color:var(--xv-ink)}
.rj-single-content img{max-width:100%;height:auto;max-height:420px;object-fit:contain;border-radius:8px}
.rj-single-content hr{border:0;height:1px;background:var(--xv-line);margin:40px 0}
.rj-single-tags{display:flex;flex-wrap:wrap;gap:10px;margin-top:48px;font-size:12px;font-family:var(--xv-label);letter-spacing:.06em;text-transform:uppercase}
.rj-single-tag{
    display:inline-flex;
    align-items:center;
    border:1px solid var(--xv-line);
    border-radius:999px;
    padding:6px 16px;
    color:var(--xv-ink);
    text-decoration:none;
    transition:border-color .3s,color .3s,background .3s;
}
.rj-single-tag:hover{border-color:var(--xv-neon);color:var(--xv-neon);background:rgba(255,46,99,.06)}
.rj-single-nav{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:32px;
    margin-top:48px;
    border-block:1px solid var(--xv-line);
    padding:24px 0;
}
.rj-single-nav-item{display:flex;flex-direction:column;color:var(--xv-ink);text-decoration:none;transition:transform .3s,color .3s}
.rj-single-nav-item:hover{transform:translateX(4px);color:var(--xv-neon)}
.rj-next{text-align:right}
.rj-next:hover{transform:translateX(-4px)}
.rj-single-nav-label{font-family:var(--xv-label);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--xv-soft)}
.rj-single-nav-title{font:700 20px/1.2 var(--xv-display);letter-spacing:.02em;text-transform:uppercase;margin-top:6px;transition:color .3s}
.rj-comments-wrap{margin-top:48px}
.rj-comments-heading,.rj-comment-form-box h3,.rj-widget-title{
    font:700 24px/1 var(--xv-display)!important;
    letter-spacing:.02em;
    text-transform:uppercase;
    margin:0 0 20px!important;
    color:var(--xv-ink);
}
.rj-comments-count{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:28px;
    height:24px;
    padding:0 8px;
    margin-left:10px;
    background:var(--xv-neon);
    color:var(--xv-bg);
    border-radius:999px;
    font:700 13px var(--xv-label);
    letter-spacing:0;
    vertical-align:middle;
}
.rj-comment-item{display:flex;gap:18px;padding:24px 0;border-bottom:1px solid var(--xv-line)}
.rj-comment-avatar img{width:44px;height:44px;border-radius:50%;object-fit:cover;border:1px solid var(--xv-line)}
.rj-comment-body{flex:1;min-width:0;padding:0}
.rj-comment-author{font-weight:600;margin-right:12px;color:var(--xv-ink);font-family:var(--xv-label);letter-spacing:.02em}
.rj-comment-date{font-size:11px;color:var(--xv-soft);font-family:var(--xv-label);letter-spacing:.06em;text-transform:uppercase}
.rj-comment-children{margin-left:48px}
.rj-reply-toggle{cursor:pointer;color:var(--xv-neon);font-size:13px;font-family:var(--xv-label);letter-spacing:.06em;text-transform:uppercase;margin-top:8px;display:inline-block}
.rj-reply-toggle:hover{color:var(--xv-neon-2)}
.rj-comment-form-box{margin-top:48px}
.rj-form-row{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.rj-form-group{margin-bottom:20px}
.rj-form-label{display:block;font-family:var(--xv-label);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--xv-soft);margin-bottom:6px}
.rj-form-input,.rj-form-textarea,.rj-search-input{
    width:100%;
    box-sizing:border-box;
    background:var(--xv-surface);
    border:1px solid var(--xv-line);
    border-radius:6px;
    padding:12px 14px;
    font:inherit;
    font-size:14px;
    color:var(--xv-ink);
    outline:0;
    transition:border-color .3s,box-shadow .3s;
}
.rj-form-input:focus,.rj-form-textarea:focus,.rj-search-input:focus{
    border-color:var(--xv-neon);
    box-shadow:0 0 0 3px rgba(255,46,99,.15);
}
.rj-form-textarea{min-height:110px;resize:vertical}
.rj-submit-btn{
    background:var(--xv-neon);
    color:var(--xv-bg);
    border:0;
    border-radius:999px;
    padding:12px 32px;
    font-family:var(--xv-label);
    font-size:12px;
    font-weight:700;
    letter-spacing:.1em;
    text-transform:uppercase;
    cursor:pointer;
    transition:transform .25s,box-shadow .25s;
}
.rj-submit-btn:hover{transform:translateY(-2px);box-shadow:0 0 28px rgba(255,46,99,.5)}
.rj-alert{padding:14px 18px;background:var(--xv-surface);border:1px solid var(--xv-line);border-left:3px solid var(--xv-neon);border-radius:6px;margin-bottom:24px;font-size:14px;color:var(--xv-ink)}
.rj-sidebar{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:36px;margin-top:48px;padding-top:32px;border-top:1px solid var(--xv-line)}
.rj-widget{min-width:0;background:none;border:0;padding:0}
.rj-search-form{display:flex;align-items:center;gap:8px}
.rj-search-form .rj-search-input{flex:1}
.rj-search-btn{
    background:var(--xv-neon);
    border:0;
    color:var(--xv-bg);
    cursor:pointer;
    width:44px;
    height:44px;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
    font-size:18px;
    transition:transform .25s,box-shadow .25s;
}
.rj-search-btn:hover{transform:scale(1.06);box-shadow:0 0 24px rgba(255,46,99,.5)}
.rj-cat-list,.rj-recent-list{list-style:none;margin:0;padding:0}
.rj-cat-list a{display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--xv-line);color:var(--xv-ink);text-decoration:none;font-family:var(--xv-label);font-size:14px;letter-spacing:.02em;transition:transform .3s,color .3s}
.rj-cat-list a:hover{transform:translateX(4px);color:var(--xv-neon)}
.rj-cat-arrow{width:14px}
.rj-recent-item{display:flex;gap:14px;align-items:center;margin-bottom:18px}
.rj-recent-thumb{width:52px;height:60px;flex-shrink:0;object-fit:cover;border-radius:6px;background:var(--xv-surface);border:1px solid var(--xv-line)}
.rj-recent-date{display:block;font-family:var(--xv-label);font-size:10px;letter-spacing:.08em;text-transform:uppercase;color:var(--xv-soft);margin-bottom:4px}
.rj-recent-title{font:600 14px/1.3 var(--xv-body);color:var(--xv-ink);text-decoration:none;transition:color .3s}
.rj-recent-title:hover{color:var(--xv-neon)}
.rj-related{margin-top:48px;text-align:center}
.rj-related-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:24px;text-align:left;margin-top:20px}
.rj-progress{position:fixed;z-index:999;top:0;left:0;height:2px;width:100%;background:var(--xv-neon);box-shadow:0 0 12px var(--xv-neon);transform:scaleX(0);transform-origin:left}
.rj-reveal{opacity:0;translate:0 22px;transition:opacity .8s,translate .8s}
.rj-reveal.is-in{opacity:1;translate:0 0}
@keyframes rj-write{from{clip-path:inset(-20% 100% -20% 0)}to{clip-path:inset(-20% -5% -20% 0)}}
@keyframes rj-up{from{opacity:0;translate:0 18px}}
@keyframes rj-open{from{clip-path:inset(0 100% 0 0)}to{clip-path:inset(0)}}
@media(max-width:900px){.rj-single-hero img{height:420px}}
@media(max-width:700px){.rj-intro{grid-template-columns:1fr;gap:16px}.rj-single-breadcrumb{margin-bottom:36px}}
@media(max-width:600px){
    .rj-form-row,.rj-single-nav{grid-template-columns:1fr}
    .rj-next{text-align:left}
    .rj-comment-children{margin-left:16px}
    .rj-single-hero img{height:340px}
}
@media(prefers-reduced-motion:reduce){
    .rj-frontend-main *{animation:none!important;transition:none!important}
    .rj-reveal{opacity:1;translate:0 0}
}
</style>
@endpush

@php
    $locale = app()->getLocale();
    $blogUrl = route('frontend.posts.index', ['locale' => $locale]);
    $showImage = filter_var(rj_theme_mod('show_featured_image', true, 'blog_single'), FILTER_VALIDATE_BOOLEAN);
    $showRelated = filter_var(rj_theme_mod('show_related_posts', true, 'blog_single'), FILTER_VALIDATE_BOOLEAN);

    $watermarkText = rj_theme_mod('watermark_text', '', 'blog_single');
    if (trim((string) $watermarkText) === '') {
        $watermarkText = __('The Verse');
    }

    $readStoryText = rj_theme_mod('read_story_text', '', 'blog_single');
    if (trim((string) $readStoryText) === '') {
        $readStoryText = __('Read the story');
    }

    try {
        $sidebarCategories = \App\Models\Category::take(10)->get();
        $sidebarRecent = \App\Models\Post::where('type', 'post')->where('status', 'published')->where('id', '!=', $post->id)->orderByDesc('published_at')->take(3)->get();
    } catch (\Throwable $e) {
        $sidebarCategories = collect();
        $sidebarRecent = collect();
    }

    $termUrl = function ($term, $type) use ($locale, $blogUrl) {
        $slug = $term->slug ?? '';
        return $slug === '' ? $blogUrl : route('frontend.posts.index', ['locale' => $locale, 'term' => $slug, 'taxonomy' => $type]);
    };

    $prevUrl = isset($previousPost) && $previousPost ? ($previousPost->public_url ?? null) : null;
    $nextUrl = isset($nextPost) && $nextPost ? ($nextPost->public_url ?? null) : null;
    $commentAction = url()->current() . '/comment';
@endphp

@section('header')
    @if(isset($header) && $header)
        {!! rj_render_template($header) !!}
    @else
        @include('xxx-verse::partials.header')
    @endif
@endsection

@section('content')
<main class="rj-frontend-main">
    <i class="rj-progress" aria-hidden="true"></i>
    <div class="rj-single-container">
        <header class="rj-single-header">
            <span class="rj-script" aria-hidden="true">{{ $watermarkText }}</span>
            <nav class="rj-single-breadcrumb">
                <a href="{{ url('/' . $locale) }}">{{ __('Home') }}</a><span>/</span>
                <a href="{{ $blogUrl }}">{{ __('Blog') }}</a>
            </nav>
            <div class="rj-intro">
                <h1 class="rj-single-title">{{ $post->title ?? '' }}</h1>
                <div>
                    @if($post->excerpt)
                        <p class="rj-single-excerpt">{{ $post->excerpt }}</p>
                    @endif
                    <div class="rj-intro-foot">
                        <div class="rj-single-meta">
                            <span>{{ optional($post->author)->name ?? __('Unknown') }}</span>
                            @if($post->published_at)
                                <time datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('M d, Y') }}</time>
                            @endif
                            @if($post->categories && $post->categories->isNotEmpty())
                                <a href="{{ $termUrl($post->categories->first(), 'category') }}">{{ $post->categories->first()->name }}</a>
                            @endif
                        </div>
                        <a class="rj-pill" href="#rj-story">{{ $readStoryText }}</a>
                    </div>
                </div>
            </div>
        </header>

        <div class="rj-single-grid">
            <article class="rj-single-card" id="rj-story">
                @if($showImage && $post->featured_image)
                    <figure class="rj-single-hero"><img src="{{ $post->featured_image }}" alt="{{ $post->title ?? '' }}"></figure>
                @endif

                <div class="rj-single-content">
                    @if($post->isBuilderMode() && $post->hasBlocks())
                        {!! rj_render_blocks($post->blocks['blocks'] ?? []) !!}
                    @else
                        {!! $post->content ?? '' !!}
                    @endif
                </div>

                @if($post->tags && $post->tags->isNotEmpty())
                    <div class="rj-single-tags">
                        @foreach($post->tags as $tag)
                            <a class="rj-single-tag" href="{{ $termUrl($tag, 'tag') }}">#{{ $tag->name ?? '' }}</a>
                        @endforeach
                    </div>
                @endif

                @if($prevUrl || $nextUrl)
                    <nav class="rj-single-nav">
                        @if($prevUrl)
                            <a href="{{ $prevUrl }}" class="rj-single-nav-item">
                                <span class="rj-single-nav-label">← {{ __('Previous') }}</span>
                                <span class="rj-single-nav-title">{{ $previousPost->title ?? '' }}</span>
                            </a>
                        @else
                            <span></span>
                        @endif
                        @if($nextUrl)
                            <a href="{{ $nextUrl }}" class="rj-single-nav-item rj-next">
                                <span class="rj-single-nav-label">{{ __('Next') }} →</span>
                                <span class="rj-single-nav-title">{{ $nextPost->title ?? '' }}</span>
                            </a>
                        @endif
                    </nav>
                @endif

                @if(rj_get_option('comments_enabled', true) && $post->allow_comments)
                    @php
                        $comments = $post->comments()->where('status', 'approved')->whereNull('parent_id')->with(['children' => function ($q) { $q->where('status', 'approved')->orderBy('created_at'); }])->orderBy('created_at')->get();
                    @endphp
                    <div class="rj-comments-wrap">
                        <h3 class="rj-comments-heading">{{ __('Comments') }} <span class="rj-comments-count">{{ $post->comments()->where('status', 'approved')->count() }}</span></h3>

                        @if(session('success'))
                            <div class="rj-alert">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="rj-alert">
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        @forelse($comments as $comment)
                            <div class="rj-comment-item">
                                <div class="rj-comment-avatar"><img src="{{ $comment->avatar_url }}" alt="{{ $comment->author_name }}"></div>
                                <div class="rj-comment-body">
                                    <span class="rj-comment-author">{{ $comment->author_name }}</span>
                                    <span class="rj-comment-date">{{ $comment->created_at->diffForHumans() }}</span>
                                    <p>{{ $comment->content }}</p>
                                    <details>
                                        <summary class="rj-reply-toggle">{{ __('Reply') }}</summary>
                                        <form action="{{ $commentAction }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            <div class="rj-form-group"><textarea name="content" class="rj-form-textarea" rows="2" placeholder="{{ __('Write a reply...') }}" required></textarea></div>
                                            <div class="rj-form-row rj-form-group">
                                                <input type="text" name="author_name" class="rj-form-input" placeholder="{{ __('Name') }}" required value="{{ old('author_name') }}">
                                                <input type="email" name="author_email" class="rj-form-input" placeholder="{{ __('Email') }}" required value="{{ old('author_email') }}">
                                            </div>
                                            <button type="submit" class="rj-submit-btn">{{ __('Submit Reply') }}</button>
                                        </form>
                                    </details>
                                </div>
                            </div>

                            @if($comment->children->isNotEmpty())
                                <div class="rj-comment-children">
                                    @foreach($comment->children as $child)
                                        <div class="rj-comment-item">
                                            <div class="rj-comment-avatar"><img src="{{ $child->avatar_url }}" alt="{{ $child->author_name }}"></div>
                                            <div class="rj-comment-body">
                                                <span class="rj-comment-author">{{ $child->author_name }}</span>
                                                <span class="rj-comment-date">{{ $child->created_at->diffForHumans() }}</span>
                                                <p>{{ $child->content }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @empty
                            <p>{{ __('No comments yet. Be the first to share your thoughts!') }}</p>
                        @endforelse

                        <div class="rj-comment-form-box">
                            <h3>{{ __('Leave a comment') }}</h3>
                            <form action="{{ $commentAction }}" method="POST">
                                @csrf
                                <div class="rj-form-row">
                                    <div class="rj-form-group">
                                        <label class="rj-form-label">{{ __('Name') }} *</label>
                                        <input type="text" name="author_name" class="rj-form-input" required value="{{ old('author_name', auth()->user()->name ?? '') }}">
                                    </div>
                                    <div class="rj-form-group">
                                        <label class="rj-form-label">{{ __('Email') }} *</label>
                                        <input type="email" name="author_email" class="rj-form-input" required value="{{ old('author_email', auth()->user()->email ?? '') }}">
                                    </div>
                                </div>
                                <div class="rj-form-group">
                                    <label class="rj-form-label">{{ __('Website (Optional)') }}</label>
                                    <input type="url" name="author_url" class="rj-form-input" value="{{ old('author_url') }}">
                                </div>
                                <div class="rj-form-group">
                                    <label class="rj-form-label">{{ __('Comment') }} *</label>
                                    <textarea name="content" class="rj-form-textarea" required placeholder="{{ __('Share your thoughts...') }}">{{ old('content') }}</textarea>
                                </div>
                                <button type="submit" class="rj-submit-btn">{{ __('Post Comment') }}</button>
                            </form>
                        </div>
                    </div>
                @endif
            </article>

            <aside class="rj-sidebar">
                <div class="rj-widget">
                    <h3 class="rj-widget-title">{{ __('Search') }}</h3>
                    <form method="GET" action="{{ $blogUrl }}" class="rj-search-form">
                        <input type="text" name="s" class="rj-search-input" placeholder="{{ __('Search posts...') }}" value="{{ request('s') }}">
                        <button type="submit" class="rj-search-btn" aria-label="{{ __('Search') }}">→</button>
                    </form>
                </div>

                @if($sidebarCategories->isNotEmpty())
                    <div class="rj-widget">
                        <h3 class="rj-widget-title">{{ __('Categories') }}</h3>
                        <ul class="rj-cat-list">
                            @foreach($sidebarCategories as $cat)
                                <li><a href="{{ $termUrl($cat, 'category') }}"><span>{{ $cat->name }}</span><span>↗</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($sidebarRecent->isNotEmpty())
                    <div class="rj-widget">
                        <h3 class="rj-widget-title">{{ __('Recent posts') }}</h3>
                        <ul class="rj-recent-list">
                            @foreach($sidebarRecent as $rPost)
                                <li class="rj-recent-item">
                                    @if($rPost->featured_image)
                                        <img src="{{ $rPost->featured_image }}" alt="{{ $rPost->title }}" class="rj-recent-thumb">
                                    @else
                                        <div class="rj-recent-thumb"></div>
                                    @endif
                                    <div>
                                        @if($rPost->published_at)
                                            <span class="rj-recent-date">{{ $rPost->published_at->format('M d, Y') }}</span>
                                        @endif
                                        <a href="{{ $rPost->public_url }}" class="rj-recent-title">{{ $rPost->title }}</a>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>

        @if($showRelated && isset($related) && $related->isNotEmpty())
            <div class="rj-related">
                <h3 class="rj-widget-title">{{ __('Related Posts') }}</h3>
                <div class="rj-related-grid">
                    @foreach($related as $rPost)
                        @include('xxx-verse::partials.loop-card', ['post' => $rPost, 'showExcerpt' => false])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</main>
<script>
(function () {
    var bar = document.querySelector('.rj-progress');
    var card = document.getElementById('rj-story');
    if (!card) return;
    addEventListener('scroll', function () {
        var r = card.getBoundingClientRect();
        var total = r.height - innerHeight;
        var p = total > 0 ? Math.min(1, Math.max(0, -r.top / total)) : 0;
        bar.style.transform = 'scaleX(' + p + ')';
    }, { passive: true });
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var io = new IntersectionObserver(function (list) {
        list.forEach(function (e) {
            if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
        });
    });
    document.querySelectorAll('.rj-single-content > *, .rj-single-nav, .rj-comments-wrap, .rj-widget, .rj-related').forEach(function (el) {
        el.classList.add('rj-reveal');
        io.observe(el);
    });
})();
</script>
@endsection

@section('footer')
    @if(isset($footer) && $footer)
        {!! rj_render_template($footer) !!}
    @else
        @include('xxx-verse::partials.footer')
    @endif
@endsection
@extends('le-bistro::layout')

@section('title', (isset($post) ? $post->title : __('Post')) . ' — ' . rj_get_option('site_name', config('app.name')))

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Allura&family=Barlow:wght@300;400;600&family=Barlow+Condensed:ital,wght@1,700&display=swap" rel="stylesheet">
<style>
.rj-frontend-main{--ink:#2a2522;--soft:#85776d;--coral:#d9626d;--line:rgba(42,37,34,.14);--serif:'Cormorant Garamond',Georgia,serif;background:linear-gradient(180deg,#f4e8dc 0,#fbf7f3 520px);color:var(--ink);font:300 16px/1.8 'Inter',system-ui,sans-serif}
.rj-single-container{max-width:980px;margin:0 auto;padding:32px 20px 64px}
.rj-single-header{text-align:center;max-width:720px;margin:0 auto 24px}
.rj-single-breadcrumb,.rj-single-meta{display:flex;flex-wrap:wrap;justify-content:center;align-items:center;gap:8px 14px;font-size:12px;letter-spacing:.08em;color:var(--soft)}
.rj-single-breadcrumb a{color:inherit;text-decoration:none}
.rj-single-title{font:400 clamp(28px,3.2vw,38px)/1.2 var(--serif);margin:12px 0;text-wrap:balance}
.rj-single-header .rj-single-title::after{display:none}
.rj-single-meta{gap:12px 32px}
.rj-single-meta-item{display:inline-flex;align-items:center;gap:8px}
.rj-single-meta svg{width:14px;height:14px;stroke-width:1.2}
.rj-single-meta-cat,.rj-single-tag{border:1px solid var(--line);border-radius:999px;padding:3px 16px;color:var(--ink);text-decoration:none;transition:.3s}
.rj-single-meta-cat:hover,.rj-single-tag:hover{border-color:var(--coral);color:var(--coral)}
.rj-single-grid{display:block}
.rj-single-card{max-width:720px;margin:0 auto}
.rj-single-hero{margin:0 0 28px}
.rj-single-hero img{display:block;width:100%;height:clamp(200px,32vw,360px);object-fit:cover;border-radius:6px}
.rj-single-excerpt{font:italic 400 20px/1.5 var(--serif);margin:0 0 24px}
.rj-single-content{font-size:16px;line-height:1.75}
.rj-single-content>*{margin:0 0 18px}
.rj-single-content h2,.rj-single-content h3,.rj-single-content h4{font-family:var(--serif);font-weight:400;line-height:1.2;margin:56px 0 20px}
.rj-single-content h2{font-size:26px}.rj-single-content h3{font-size:29px}
.rj-single-content a{color:var(--coral);text-underline-offset:4px;text-decoration-thickness:1px}
.rj-single-content blockquote{margin:28px 0;padding:16px 0;border-block:1px solid var(--line);font:italic 400 21px/1.45 var(--serif)}
.rj-single-content img{max-width:100%;height:auto}
.rj-single-content pre{overflow-x:auto}
.rj-single-tags{display:flex;flex-wrap:wrap;gap:10px;margin-top:64px;font-size:13px}
.rj-single-nav{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:64px;border-block:1px solid var(--line);padding:28px 0}
.rj-single-nav-item{display:flex;flex-direction:column;color:var(--ink);text-decoration:none}
.rj-next{text-align:right}
.rj-single-nav-label{font-size:12px;color:var(--soft)}
.rj-single-nav-title{font:400 23px/1.3 var(--serif);transition:color .3s}
.rj-single-nav-item:hover .rj-single-nav-title{color:var(--coral)}
.rj-comments-wrap{margin-top:80px}
.rj-comments-heading,.rj-comment-form-box h3,.rj-widget-title,h3[style]{font:300 34px/1.2 var(--serif)!important;margin:0 0 28px!important}
.rj-comments-count{font-size:18px;color:var(--coral);margin-left:8px}
.rj-comment-item{display:flex;gap:18px;padding:24px 0;border-bottom:1px solid var(--line)}
.rj-comment-avatar img{width:44px;height:44px;border-radius:50%;object-fit:cover}
.rj-comment-body{flex:1;min-width:0}
.rj-comment-author{font-weight:500;margin-right:12px}
.rj-comment-date{font-size:12px;color:var(--soft)}
.rj-comment-children{margin-left:48px}
.rj-reply-toggle{cursor:pointer;color:var(--coral);font-size:13px}
.rj-comment-form-box{margin-top:64px}
.rj-form-row{display:grid;grid-template-columns:1fr 1fr;gap:28px}
.rj-form-group{margin-bottom:24px}
.rj-form-label{font-size:12px;color:var(--soft)}
.rj-form-input,.rj-form-textarea,.rj-search-input{width:100%;box-sizing:border-box;background:transparent;border:0;border-bottom:1px solid var(--line);border-radius:0;padding:12px 0;font:inherit;color:var(--ink);outline:0;transition:border-color .3s}
.rj-form-input:focus,.rj-form-textarea:focus,.rj-search-input:focus{border-color:var(--coral)}
.rj-form-textarea{min-height:110px;resize:vertical}
.rj-submit-btn{background:transparent;color:var(--ink);border:1px solid var(--ink);border-radius:999px;padding:12px 36px;font:400 13px 'Inter',sans-serif;cursor:pointer;transition:.3s}
.rj-submit-btn:hover{background:var(--ink);color:#fbf7f3}
.rj-alert{padding:12px 0;border-block:1px solid var(--line);margin-bottom:24px}
.rj-sidebar{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:48px;margin-top:96px;padding-top:56px;border-top:1px solid var(--line)}
.rj-widget-title{font-size:27px!important}
.rj-search-form{display:flex;align-items:center}
.rj-search-btn{background:none;border:0;color:var(--coral);cursor:pointer}
.rj-cat-list,.rj-recent-list{list-style:none;margin:0;padding:0}
.rj-cat-list a{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--line);color:var(--ink);text-decoration:none}
.rj-cat-arrow{width:14px}
.rj-recent-item{display:flex;gap:16px;align-items:center;margin-bottom:20px}
.rj-recent-thumb{width:64px;height:80px;flex-shrink:0;object-fit:cover;border-radius:40px 40px 0 0;background:#eaded2}
.rj-recent-date{display:block;font-size:11px;color:var(--soft)}
.rj-recent-date svg{display:none}
.rj-recent-title{font:400 19px/1.25 var(--serif);color:var(--ink);text-decoration:none}
@media(max-width:900px){.rj-single-hero{margin-inline:0}.rj-single-hero img{height:420px}}
@media(max-width:600px){.rj-form-row,.rj-single-nav{grid-template-columns:1fr}.rj-next{text-align:left}.rj-comment-children{margin-left:16px}.rj-single-hero img{height:340px}}
.rj-single-card,.rj-widget{background:none;border:0;border-radius:0;box-shadow:none;padding:0;overflow:visible}
.rj-single-nav-item,.rj-comment-body,.rj-comment-form-box,.rj-cat-list a{background:none;border-width:0;border-radius:0;padding-inline:0}
.rj-cat-list a{border-bottom:1px solid var(--line)}
.rj-comment-body,.rj-comment-form-box{padding:0}
.rj-single-excerpt{border:0;padding:0}
.rj-widget-title::after{display:none}
.rj-sidebar .rj-widget{min-width:0}
.rj-related{margin-top:96px;text-align:center}
.rj-related-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:32px;text-align:left}
.rj-single-content h2,.rj-single-content h3,.rj-single-content h4{margin:32px 0 12px}
.rj-single-content h3{font-size:22px}
.rj-single-content img{max-height:420px;object-fit:contain}
.rj-single-tags,.rj-single-nav,.rj-comments-wrap,.rj-comment-form-box{margin-top:36px}
.rj-single-nav{padding:16px 0}
.rj-single-nav-title{font-size:18px}
.rj-comments-heading,.rj-comment-form-box h3,.rj-widget-title{font-size:22px!important;margin:0 0 16px!important}
.rj-sidebar{margin-top:48px;padding-top:32px;gap:32px}
.rj-recent-thumb{width:48px;height:56px}
.rj-recent-title{font-size:17px}
.rj-related{margin-top:48px}
.rj-frontend-main{--ink:#2b1a12;--coral:#c1653d;--serif:'Barlow Condensed',sans-serif;background:#fff9f7;font-family:'Barlow',sans-serif;overflow:clip;scroll-behavior:smooth}
.rj-single-header{position:relative;isolation:isolate;max-width:940px;text-align:left;padding-top:24px;margin-bottom:32px}
.rj-script{position:absolute;z-index:-1;left:-8px;top:-8px;font:400 clamp(90px,15vw,180px)/1 'Allura',cursive;color:#f1dccd;white-space:nowrap;animation:rj-write 2.4s cubic-bezier(.6,0,.3,1) both}
.rj-single-breadcrumb{justify-content:flex-start;margin-bottom:56px}
.rj-intro{display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start}
.rj-single-title{font:italic 700 clamp(30px,3.6vw,44px)/1.05 var(--serif);margin:0;animation:rj-up .9s .3s both}
.rj-single-excerpt{font:300 17px/1.7 'Barlow',sans-serif;margin:0 0 20px;animation:rj-up .9s .5s both}
.rj-intro-foot{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;animation:rj-up .9s .7s both}
.rj-single-meta{justify-content:flex-start;gap:6px 16px;color:var(--coral);font-weight:600;letter-spacing:0}
.rj-single-meta a{color:inherit}
.rj-pill{background:var(--coral);color:#fff;text-decoration:none;border-radius:99px;padding:10px 26px;font-size:13px;font-weight:600;transition:transform .35s,box-shadow .35s}
.rj-pill:hover{color:#fff;transform:translateY(-2px);box-shadow:0 8px 20px rgba(193,101,61,.28)}
.rj-single-card{scroll-margin-top:96px}
.rj-single-hero{border-radius:14px;overflow:hidden;animation:rj-open 1.3s .6s cubic-bezier(.7,0,.2,1) both}
.rj-single-hero img{border-radius:0;transition:transform 1.2s}
.rj-single-hero:hover img{transform:scale(1.04)}
.rj-single-nav-item,.rj-cat-list a{transition:transform .3s,color .3s}
.rj-single-nav-item:hover,.rj-cat-list a:hover{transform:translateX(4px);color:var(--coral)}
.rj-progress{position:fixed;z-index:999;top:0;left:0;height:2px;width:100%;background:var(--coral);transform:scaleX(0);transform-origin:left}
.rj-reveal{opacity:0;translate:0 22px;transition:opacity .8s,translate .8s}
.rj-reveal.is-in{opacity:1;translate:0 0}
@keyframes rj-write{from{clip-path:inset(-20% 100% -20% 0)}to{clip-path:inset(-20% -5% -20% 0)}}
@keyframes rj-up{from{opacity:0;translate:0 18px}}
@keyframes rj-open{from{clip-path:inset(0 100% 0 0)}to{clip-path:inset(0)}}
@media(max-width:700px){.rj-intro{grid-template-columns:1fr;gap:16px}.rj-single-breadcrumb{margin-bottom:36px}}
@media(prefers-reduced-motion:reduce){.rj-frontend-main *{animation:none!important;transition:none!important}}
</style>
@endpush

@php
    $locale = app()->getLocale();
    $blogUrl = route('frontend.posts.index', ['locale' => $locale]);
    $showImage = filter_var(rj_theme_mod('show_featured_image', true, 'blog_single'), FILTER_VALIDATE_BOOLEAN);
    $showRelated = filter_var(rj_theme_mod('show_related_posts', true, 'blog_single'), FILTER_VALIDATE_BOOLEAN);

    $watermarkText = rj_theme_mod('watermark_text', '', 'blog_single');
    if (trim((string) $watermarkText) === '') {
        $watermarkText = __('Our Stories');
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
        @include('le-bistro::partials.header')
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
                        @include('le-bistro::partials.loop-card', ['post' => $rPost, 'showExcerpt' => false])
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
        @include('le-bistro::partials.footer')
    @endif
@endsection
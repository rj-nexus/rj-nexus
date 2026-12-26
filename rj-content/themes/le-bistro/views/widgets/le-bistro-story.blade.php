@php
    $uid = 'lbstory_' . substr(md5(uniqid('', true)), 0, 8);

    $resolveMedia = function (string $media): string {
        $media = trim($media);
        if ($media === '' || preg_match('#^\s*(javascript|data|vbscript):#i', $media)) return '';
        if (preg_match('#^(https?:)?//#i', $media)) return $media;

        $path = ltrim($media, '/');

        if (\Illuminate\Support\Str::startsWith($path, ['media/', 'storage/', 'uploads/', 'assets/', 'rj-content/', 'images/'])) {
            return asset($path);
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    };

    $bg = trim((string) ($settings['bg_color'] ?? '')) ?: '#f0c988';
    $color = trim((string) ($settings['text_color'] ?? '')) ?: '#3d2418';

    $locationText = trim((string) ($settings['location_text'] ?? '[ PRINSENGRACHT 158 · JORDAAN ]'));
    $quoteOpen = $settings['quote_open'] ?? '“';
    $quoteClose = $settings['quote_close'] ?? '”';
    $attribution = trim((string) ($settings['attribution'] ?? 'THE OWNER, CAFÉ TROEBEL'));

    $fallbacks = [
        1 => '',
        2 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819808/story1.webp',
        3 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819810/story2.webp',
        4 => '',
        5 => 'https://res.cloudinary.com/mgwzqwew/image/upload/v1797819812/story3.webp',
        6 => '',
    ];

    $phrases = [];
    for ($i = 1; $i <= 6; $i++) {
        $text = trim((string) ($settings["phrase_{$i}_text"] ?? ''));
        if ($text !== '') {
            $mediaUrl = $resolveMedia((string) ($settings["phrase_{$i}_image"] ?? ''));
            $url = $mediaUrl !== '' ? $mediaUrl : ($fallbacks[$i] ?? '');
            $phrases[] = [
                'text'  => $text,
                'image' => $url,
                'alt'   => trim((string) ($settings["phrase_{$i}_image_alt"] ?? '')),
                'after' => trim((string) ($settings["phrase_{$i}_after"] ?? '')),
            ];
        }
    }

    if (empty($phrases)) {
        $base = 'https://res.cloudinary.com/mgwzqwew/image/upload/';
        $phrases = [
            ['text' => 'We wanted a room that hums with life', 'image' => $base . 'v1797819808/story1.webp', 'alt' => 'Guests sharing a table', 'after' => ','],
            ['text' => 'where strangers end up sharing a table', 'image' => $base . 'v1797819810/story2.webp', 'alt' => 'Friends laughing together', 'after' => ','],
            ['text' => 'and every night ends with a toast', 'image' => $base . 'v1797819812/story3.webp', 'alt' => 'A golden toast', 'after' => ''],
            ['text' => 'to whoever’s still here.', 'image' => '', 'alt' => '', 'after' => ''],
        ];
    }
    $last = count($phrases) - 1;
@endphp

<section class="rj-lb-story" id="{{ $uid }}" style="--bg: {{ $bg }}; --ink: {{ $color }};">
    <div class="lbs-stage">
        @if($locationText)<div class="lbs-small">{{ $locationText }}</div>@endif

        <p class="lbs-quote">
            @foreach($phrases as $idx => $phrase)
                @foreach(preg_split('/\s+/u', $phrase['text']) as $w => $word)
                    <span class="lbs-token lbs-word">{{ $idx === 0 && $w === 0 ? $quoteOpen : '' }}{{ $word }}{{ $idx === $last && $loop->last ? $quoteClose : '' }}</span>
                @endforeach
                @if($phrase['image'])
                    <span class="lbs-pic"><img class="lbs-token" src="{{ $phrase['image'] }}" alt="{{ $phrase['alt'] ?: $phrase['text'] }}">{{ $phrase['after'] }}</span>
                @endif
            @endforeach
        </p>

        @if($attribution)<div class="lbs-small">{{ $attribution }}</div>@endif
    </div>
</section>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Instrument+Serif&display=swap');

    #{{ $uid }} { position: relative; height: 280vh; background: var(--bg); color: var(--ink); }
    #{{ $uid }} .lbs-stage { position: sticky; top: 0; height: 100vh; height: 100svh; box-sizing: border-box; padding: var(--lbs-top, 80px) 24px 32px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4vh; text-align: center; }
    #{{ $uid }} .lbs-small { font-size: 12px; font-weight: 600; letter-spacing: .12em; opacity: .7; }
    #{{ $uid }} .lbs-quote { margin: 0; max-width: 1600px; font-family: 'Instrument Serif', 'Playfair Display', serif; font-size: clamp(34px, min(6.4vw, 11vh), 116px); line-height: 1.05; letter-spacing: -.01em; }
    #{{ $uid }} .lbs-word { opacity: .14; transition: opacity .35s; }
    #{{ $uid }} .lbs-word.is-on { opacity: 1; }
    #{{ $uid }} .lbs-pic { white-space: nowrap; }
    #{{ $uid }} .lbs-pic img { display: inline-block; width: 2.3em; height: .9em; border-radius: 999px; object-fit: cover; vertical-align: -.08em; opacity: 0; transform: scale(.4); clip-path: inset(0 50% round 999px); transition: opacity .4s, transform .6s cubic-bezier(.2,1.4,.4,1), clip-path .6s; }
    #{{ $uid }} .lbs-pic img.is-on { opacity: 1; transform: none; clip-path: inset(0 0 round 999px); }

    @media (prefers-reduced-motion: reduce) {
        #{{ $uid }} { height: auto; }
        #{{ $uid }} .lbs-stage { position: relative; height: auto; }
        #{{ $uid }} .lbs-token { opacity: 1 !important; transform: none !important; clip-path: none !important; transition: none !important; }
    }
</style>

<script>
(() => {
    const root = document.getElementById(@js($uid));
    if (!root) return;
    const tokens = root.querySelectorAll('.lbs-token');
    let ticking = false;

    const update = () => {
        ticking = false;
        const box = root.getBoundingClientRect();
        const p = Math.min(1, Math.max(0, -box.top / Math.max(1, box.height - window.innerHeight)));
        const shown = Math.round(Math.min(1, p / .88) * tokens.length);
        tokens.forEach((t, i) => t.classList.toggle('is-on', i < shown));
    };

    const request = () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } };
    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request);
    update();
})();
</script>
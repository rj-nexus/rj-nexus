<?php

namespace App\Services;

class MarkdownConverter
{
    public function toHtml(string $text): string
    {
        $text = trim($text);

        if ($text === '') {
            return '';
        }

        $text = $this->sanitize($text);

        $codeBlocks = [];
        $inlineCode = [];

        $text = preg_replace_callback(
            '/```([a-zA-Z0-9_+-]*)[ \t]*\n(.*?)```/s',
            function ($m) use (&$codeBlocks) {
                $lang = $m[1] !== '' ? ' class="language-' . $m[1] . '"' : '';
                $idx = count($codeBlocks);
                $codeBlocks[$idx] = '<pre><code' . $lang . '>' . htmlspecialchars(rtrim($m[2]), ENT_QUOTES) . '</code></pre>';
                return "%%RJC{$idx}%%";
            },
            $text
        );

        $text = preg_replace_callback(
            '/`([^`\n]+)`/',
            function ($m) use (&$inlineCode) {
                $idx = count($inlineCode);
                $inlineCode[$idx] = '<code>' . htmlspecialchars($m[1], ENT_QUOTES) . '</code>';
                return "%%RJI{$idx}%%";
            },
            $text
        );

        $text = preg_replace('/^######[ \t]+(.+)$/m', '<h6>$1</h6>', $text);
        $text = preg_replace('/^#####[ \t]+(.+)$/m', '<h5>$1</h5>', $text);
        $text = preg_replace('/^####[ \t]+(.+)$/m', '<h4>$1</h4>', $text);
        $text = preg_replace('/^###[ \t]+(.+)$/m', '<h3>$1</h3>', $text);
        $text = preg_replace('/^##[ \t]+(.+)$/m', '<h2>$1</h2>', $text);
        $text = preg_replace('/^#[ \t]+(.+)$/m', '<h1>$1</h1>', $text);

        $text = preg_replace('/^[-*_]{3,}[ \t]*$/m', '<hr>', $text);

        $text = preg_replace('/\*\*\*(.+?)\*\*\*/s', '<strong><em>$1</em></strong>', $text);
        $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $text);
        $text = preg_replace('/__(.+?)__/s', '<strong>$1</strong>', $text);

        $text = preg_replace('/(?<![*\w])\*(?!\*)([^\s*](?:[^*\n]*[^\s*])?)\*(?![*\w])/', '<em>$1</em>', $text);
        $text = preg_replace('/(?<![_\w])_(?!_)([^\s_](?:[^_\n]*[^\s_])?)_(?![_\w])/', '<em>$1</em>', $text);

        $text = preg_replace('/~~(.+?)~~/s', '<del>$1</del>', $text);

        $text = preg_replace('/!\[([^\]]*)\]\(([^)]+)\)/', '<img src="$2" alt="$1" class="rounded">', $text);
        $text = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>', $text);

        $text = preg_replace('/^>[ \t]?(.+)$/m', '<blockquote>$1</blockquote>', $text);

        $text = preg_replace_callback(
            '/(?:^[ \t]*[-*+][ \t]+[^\n]+(?:\n|$))+/m',
            function ($m) {
                $lines = preg_split('/\n/', trim($m[0]));
                $items = [];
                foreach ($lines as $line) {
                    if (preg_match('/^[ \t]*[-*+][ \t]+(.+)$/', $line, $lm)) {
                        $items[] = '<li>' . trim($lm[1]) . '</li>';
                    }
                }
                return '<ul>' . implode('', $items) . '</ul>';
            },
            $text
        );

        $text = preg_replace_callback(
            '/(?:^[ \t]*\d+\.[ \t]+[^\n]+(?:\n|$))+/m',
            function ($m) {
                $lines = preg_split('/\n/', trim($m[0]));
                $items = [];
                foreach ($lines as $line) {
                    if (preg_match('/^[ \t]*\d+\.[ \t]+(.+)$/', $line, $lm)) {
                        $items[] = '<li>' . trim($lm[1]) . '</li>';
                    }
                }
                return '<ol>' . implode('', $items) . '</ol>';
            },
            $text
        );

        foreach ($codeBlocks as $idx => $html) {
            $text = str_replace("%%RJC{$idx}%%", $html, $text);
        }

        foreach ($inlineCode as $idx => $html) {
            $text = str_replace("%%RJI{$idx}%%", $html, $text);
        }

        $hasBlockTags = preg_match('/<(p|div|ul|ol|li|h[1-6]|pre|blockquote|hr)\b/i', $text);

        if (!$hasBlockTags) {
            $text = preg_replace('/\n{2,}/', "</p>\n<p>", $text);
            $text = preg_replace('/(?<!>)\n(?!<)/', '<br>', $text);
            $text = '<p>' . $text . '</p>';
            $text = str_replace(['<p></p>', '<p><br></p>', "<p>\n</p>"], '', $text);
        }

        return trim($text);
    }

    public function toPlain(string $text): string
    {
        return trim(html_entity_decode(strip_tags($this->toHtml($text)), ENT_QUOTES));
    }

    protected function sanitize(string $text): string
    {
        $text = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $text);
        $text = preg_replace('/<iframe\b[^>]*>.*?<\/iframe>/is', '', $text);
        $text = preg_replace('/\son\w+\s*=\s*"[^"]*"/i', '', $text);
        $text = preg_replace("/\son\w+\s*=\s*'[^']*'/i", '', $text);
        $text = preg_replace('/javascript\s*:/i', '', $text);

        return $text;
    }
}
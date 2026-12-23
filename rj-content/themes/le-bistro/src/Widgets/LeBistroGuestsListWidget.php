    public function fullDefaults(): array
    {
        return [
            'display_count' => 6,
            'sort_by' => 'sort_order',
            'display_language' => 'auto',
            'bg_color' => '#faf6f0',
            'text_color' => '#2d2418',
            'accent_color' => '#b05c3a',
            'card_bg' => '#ffffff',
        ];
    }

    public function schema(): array
    {
        return [
            ['name' => 'display_count', 'type' => 'range', 'label' => __('Number of Guests to Display'), 'default' => 6, 'min' => 1, 'max' => 24, 'step' => 1],
            ['name' => 'sort_by', 'type' => 'select', 'label' => __('Sort By'), 'default' => 'sort_order', 'options' => ['sort_order' => 'Sort Order', 'created_at' => 'Newest First', 'random' => 'Random']],
            ['name' => 'display_language', 'type' => 'select', 'label' => __('Display Language'), 'default' => 'auto', 'options' => [
                'auto' => __('Auto (Current Language)'),
                'az' => 'Azərbaycan',
                'en' => 'English',
                'fr' => 'Français',
                'ru' => 'Русский',
                'ja' => '日本語',
                'zh' => '中文',
                'he' => 'עברית',
                'es' => 'Español',
            ]],
            ['name' => 'bg_color', 'type' => 'text', 'label' => __('Background Color'), 'default' => '#faf6f0'],
            ['name' => 'text_color', 'type' => 'text', 'label' => __('Text Color'), 'default' => '#2d2418'],
            ['name' => 'accent_color', 'type' => 'text', 'label' => __('Accent Color'), 'default' => '#b05c3a'],
            ['name' => 'card_bg', 'type' => 'text', 'label' => __('Card Background'), 'default' => '#ffffff'],
        ];
    }

    public function render(array $settings): string
    {
        $count = max(1, min(24, (int) ($settings['display_count'] ?? 6)));
        $sortBy = $settings['sort_by'] ?? 'sort_order';
        $displayLang = $settings['display_language'] ?? 'auto';

        $query = LeBistroGuest::with(['translations', 'country'])
            ->where('is_active', true);

        if ($sortBy === 'random') {
            $query->inRandomOrder();
        } elseif ($sortBy === 'created_at') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('sort_order', 'asc');
        }

        $guests = $query->limit($count)->get();

        // Dil seçimi
        if ($displayLang !== 'auto') {
            $guests->each(function ($guest) use ($displayLang) {
                $guest->setDisplayLocale($displayLang);
            });
        }

        return view('le-bistro::widgets.le-bistro-guests-list', compact('guests', 'settings'))->render();
    }
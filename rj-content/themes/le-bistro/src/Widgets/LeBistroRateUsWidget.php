<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroRateUsWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-rate-us';
    }

    public function name(): string
    {
        return __('Le Bistro Rate Us');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A statement hero header with a script title over an architectural sketch background, followed by a grid of review platform cards (Google, Facebook, TripAdvisor, Yandex, Baidu, and regional platforms for Iran and Africa) with "Rate Us" buttons.');
    }

    public function schema(): array
    {
        $platforms = [
            'google' => ['label' => 'Google Maps', 'default_url' => 'https://g.page/r/your-google-id/review', 'icon' => 'google'],
            'facebook' => ['label' => 'Facebook', 'default_url' => 'https://www.facebook.com/your-page/reviews', 'icon' => 'facebook'],
            'tripadvisor' => ['label' => 'TripAdvisor', 'default_url' => 'https://www.tripadvisor.com/your-restaurant', 'icon' => 'tripadvisor'],
            'yelp' => ['label' => 'Yelp', 'default_url' => 'https://www.yelp.com/biz/your-business', 'icon' => 'yelp'],
            'trustpilot' => ['label' => 'Trustpilot', 'default_url' => 'https://www.trustpilot.com/review/your-domain.com', 'icon' => 'trustpilot'],
            'opentable' => ['label' => 'OpenTable', 'default_url' => 'https://www.opentable.com/r/your-restaurant', 'icon' => 'opentable'],
            'yandex' => ['label' => 'Yandex Maps', 'default_url' => 'https://yandex.com/maps/org/your-id/reviews/', 'icon' => 'yandex'],
            'baidu' => ['label' => 'Baidu Maps', 'default_url' => 'https://map.baidu.com/poi/your-id', 'icon' => 'baidu'],
            'dianping' => ['label' => 'Dianping', 'default_url' => 'https://www.dianping.com/shop/your-id', 'icon' => 'dianping'],
            'behtarino' => ['label' => 'Behtarino (Iran)', 'default_url' => 'https://behtarino.com/your-business', 'icon' => 'star'],
            'nazarato' => ['label' => 'Nazarato (Iran)', 'default_url' => 'https://nazarato.ir/business/your-id', 'icon' => 'star'],
            'tajrobe' => ['label' => 'Tajrobe Wiki (Iran)', 'default_url' => 'https://tajrobe.wiki/business/your-id', 'icon' => 'star'],
            'brabys' => ['label' => 'Brabys (Africa)', 'default_url' => 'https://www.brabys.com/business/your-id', 'icon' => 'star'],
            'afefehub' => ['label' => 'Afefehub (Africa)', 'default_url' => 'https://afefehub.com/business/your-id', 'icon' => 'star'],
            'hellopeter' => ['label' => 'HelloPeter (Africa)', 'default_url' => 'https://www.hellopeter.com/your-business', 'icon' => 'star'],
        ];

        $schema = [
            [
                'name' => 'show_hero',
                'type' => 'toggle',
                'label' => __('Show Hero Header'),
                'default' => true,
            ],
            [
                'name' => 'script_title',
                'type' => 'text',
                'label' => __('Script Heading'),
                'default' => 'Travel to australia',
            ],
            [
                'name' => 'left_heading',
                'type' => 'textarea',
                'label' => __('Left Heading (bold italic)'),
                'default' => "Brunch every day from 9am to\n2pm at the door of Annecy's Old\nTown",
                'help' => __('Each line renders on its own row.'),
            ],
            [
                'name' => 'right_intro',
                'type' => 'textarea',
                'label' => __('Right Paragraph'),
                'default' => "Come in, put down your luggage: we'll take care of the rest. At Haven, brunch is a delightful interlude in the heart of old Annecy. But first, ladies and gentlemen, to enjoy the best possible brunch experience, we recommend making a reservation...",
            ],
            [
                'name' => 'sketch_color',
                'type' => 'text',
                'label' => __('Background Sketch Color'),
                'default' => '#e8d5c4',
            ],

            [
                'name' => 'title',
                'type' => 'text',
                'label' => __('Rate Us Title'),
                'default' => 'Rate Us',
            ],
            [
                'name' => 'subtitle',
                'type' => 'textarea',
                'label' => __('Rate Us Subtitle'),
                'default' => 'Your feedback helps us grow. Choose your favorite platform and leave a review.',
            ],
            [
                'name' => 'columns',
                'type' => 'select',
                'label' => __('Grid Columns'),
                'default' => '3',
                'options' => ['2' => '2', '3' => '3', '4' => '4'],
            ],
            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Text Color'),
                'default' => '#2d2418',
            ],
            [
                'name' => 'accent_color',
                'type' => 'text',
                'label' => __('Accent Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'card_bg',
                'type' => 'text',
                'label' => __('Card Background'),
                'default' => '#fffdf7',
            ],
            [
                'name' => 'card_border',
                'type' => 'text',
                'label' => __('Card Border'),
                'default' => '#e8dcc4',
            ],
        ];

        foreach ($platforms as $key => $data) {
            $schema[] = [
                'name' => "{$key}_enabled",
                'type' => 'toggle',
                'label' => sprintf(__('Show %s'), $data['label']),
                'default' => in_array($key, ['google', 'facebook', 'tripadvisor'], true),
            ];
            $schema[] = [
                'name' => "{$key}_url",
                'type' => 'text',
                'label' => sprintf(__('%s Review URL'), $data['label']),
                'default' => $data['default_url'],
            ];
        }

        return $schema;
    }

    public function render(array $settings): string
    {
        $platforms = [
            'google' => ['label' => 'Google Maps', 'icon' => 'google'],
            'facebook' => ['label' => 'Facebook', 'icon' => 'facebook'],
            'tripadvisor' => ['label' => 'TripAdvisor', 'icon' => 'tripadvisor'],
            'yelp' => ['label' => 'Yelp', 'icon' => 'yelp'],
            'trustpilot' => ['label' => 'Trustpilot', 'icon' => 'trustpilot'],
            'opentable' => ['label' => 'OpenTable', 'icon' => 'opentable'],
            'yandex' => ['label' => 'Yandex Maps', 'icon' => 'yandex'],
            'baidu' => ['label' => 'Baidu Maps', 'icon' => 'baidu'],
            'dianping' => ['label' => 'Dianping', 'icon' => 'dianping'],
            'behtarino' => ['label' => 'Behtarino', 'icon' => 'star'],
            'nazarato' => ['label' => 'Nazarato', 'icon' => 'star'],
            'tajrobe' => ['label' => 'Tajrobe Wiki', 'icon' => 'star'],
            'brabys' => ['label' => 'Brabys', 'icon' => 'star'],
            'afefehub' => ['label' => 'Afefehub', 'icon' => 'star'],
            'hellopeter' => ['label' => 'HelloPeter', 'icon' => 'star'],
        ];

        $activePlatforms = [];
        foreach ($platforms as $key => $data) {
            if (filter_var($settings["{$key}_enabled"] ?? false, FILTER_VALIDATE_BOOLEAN) && !empty($settings["{$key}_url"])) {
                $activePlatforms[] = [
                    'label' => $data['label'],
                    'url' => $settings["{$key}_url"],
                    'icon' => $data['icon'],
                ];
            }
        }

        return view('le-bistro::widgets.le-bistro-rate-us', compact('settings', 'activePlatforms'))->render();
    }
}
<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroOldTownStoryWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-old-town-story';
    }

    public function name(): string
    {
        return __('Le Bistro Old Town Story');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 11h.01M15 11h.01M12 11h.01"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A continuous two-part story section in Old City sketch style: a light culinary journey header on top and a terracotta ambience card below.');
    }

    public function schema(): array
    {
        return [
            [
                'name' => 'top_script',
                'type' => 'text',
                'label' => __('Top Script Title'),
                'default' => 'Icherisheher',
            ],
            [
                'name' => 'top_label',
                'type' => 'text',
                'label' => __('Top Label / Eyebrow'),
                'default' => 'THE CULINARY JOURNEY',
            ],
            [
                'name' => 'top_heading',
                'type' => 'textarea',
                'label' => __('Top Left Heading'),
                'default' => "As a bridge\nbetween two worlds",
                'help' => __('Each line renders on its own row.'),
            ],
            [
                'name' => 'top_body',
                'type' => 'textarea',
                'label' => __('Top Right Body'),
                'default' => "As a bridge between two worlds, we are one of the most welcoming places to eat near the city's heart, catering with equal passion to those who travel the globe and those who call Baku home.\n\nFor our international guests, we unveil the deep, authentic culinary heritage of Azerbaijan through our legendary, steaming Shakh Plov and delicate dushbara, subtly reimagined with a light, modern touch. For our beloved locals, we offer an elegant escape from the everyday, serving premium European dishes, artisan breakfasts, and French-inspired pastries crafted to perfection.\n\nMerci Baku\nis more than just a restaurant. It is where centuries of Azerbaijani hospitality meet a decade of worldwide gratitude. We invite you to become a part of our living story.",
                'help' => __('Separate paragraphs with a blank line.'),
            ],

            [
                'name' => 'bottom_label',
                'type' => 'text',
                'label' => __('Bottom Label'),
                'default' => 'THE AMBIENCE',
            ],
            [
                'name' => 'bottom_body',
                'type' => 'textarea',
                'label' => __('Bottom Body'),
                'default' => "Step off the historic cobblestones of Asaf Zeynalli Street into a sunlit sanctuary where the rugged past meets a blooming present.\n\nFramed by soft tufted velvet, warm lighting, and a sea of pink roses, our panoramic glass facade looks out onto the iconic stone domes.\n\nIt is the ultimate destination for dining with a\nIcherisheher view\n— an oasis designed for connection, reflection, and inspiration.",
                'help' => __('Separate paragraphs with a blank line.'),
            ],

            [
                'name' => 'bg_color',
                'type' => 'text',
                'label' => __('Light Background Color'),
                'default' => '#faf6f0',
            ],
            [
                'name' => 'box_color',
                'type' => 'text',
                'label' => __('Ambience Box Color'),
                'default' => '#b85c38',
            ],
            [
                'name' => 'text_color',
                'type' => 'text',
                'label' => __('Dark Text Color'),
                'default' => '#2d2418',
            ],
            [
                'name' => 'script_color',
                'type' => 'text',
                'label' => __('Script Title Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'sketch_color',
                'type' => 'text',
                'label' => __('Background Sketch Color'),
                'default' => '#e8d5c4',
            ],
        ];
    }

    public function render(array $settings): string
    {
        return view('le-bistro::widgets.le-bistro-old-town-story', compact('settings'))->render();
    }
}
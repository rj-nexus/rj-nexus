<?php

namespace LeBistro\Widgets;

use App\Widgets\BaseWidget;

class LeBistroContactFormWidget extends BaseWidget
{
    public function id(): string
    {
        return 'le-bistro-contact-form';
    }

    public function name(): string
    {
        return __('Le Bistro Contact Form');
    }

    public function icon(): string
    {
        return '<svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>';
    }

    public function category(): string
    {
        return 'le-bistro';
    }

    public function description(): string
    {
        return __('A contact form section with a title and subtitle, an illustrated woman holding a phone on the left, and a dynamic RJ Form on the right. Requires the Form Builder plugin.');
    }

    public function schema(): array
    {
        $formOptions = ['' => __('— Select Form —')];
        $locale = app()->getLocale();

        if (class_exists('\RjPlugins\FormBuilder\Models\Form')) {
            try {
                $forms = \RjPlugins\FormBuilder\Models\Form::active()->get();

                foreach ($forms as $form) {
                    $formOptions[$form->id] = $form->translatedName($locale);
                }
            } catch (\Throwable $e) {
                $formOptions = ['' => __('— Form Builder error —')];
            }
        } else {
            $formOptions = ['' => __('— Form Builder plugin not installed —')];
        }

        return [
            [
                'name' => 'title',
                'type' => 'text',
                'label' => __('Title'),
                'default' => 'Write to Us',
            ],
            [
                'name' => 'subtitle',
                'type' => 'textarea',
                'label' => __('Subtitle'),
                'default' => 'Have a question, a special request, or want to plan your next visit? Drop us a line — we usually reply within a few hours.',
            ],
            [
                'name' => 'form_id',
                'type' => 'select',
                'label' => __('Select RJ Form'),
                'default' => '',
                'options' => $formOptions,
                'help' => __('Requires the Form Builder plugin to be installed and active. If no forms are listed, install/activate the plugin first.'),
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
                'name' => 'sketch_color',
                'type' => 'text',
                'label' => __('Illustration Line Color'),
                'default' => '#b05c3a',
            ],
            [
                'name' => 'card_bg',
                'type' => 'text',
                'label' => __('Form Card Background'),
                'default' => '#fffdf7',
            ],
            [
                'name' => 'card_border',
                'type' => 'text',
                'label' => __('Form Card Border'),
                'default' => '#e8dcc4',
            ],
        ];
    }

    public function render(array $settings): string
    {
        $formId = $settings['form_id'] ?? null;
        $form = null;

        if ($formId && class_exists('\RjPlugins\FormBuilder\Models\Form')) {
            try {
                $form = \RjPlugins\FormBuilder\Models\Form::with('fields')->find($formId);
            } catch (\Throwable $e) {
                $form = null;
            }
        }

        return view('le-bistro::widgets.le-bistro-contact-form', compact('settings', 'form'))->render();
    }
}
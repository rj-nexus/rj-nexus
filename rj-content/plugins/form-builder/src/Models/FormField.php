<?php

namespace RjPlugins\FormBuilder\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    protected $table = 'rj_form_fields';

    protected $fillable = [
        'form_id',
        'type',
        'name',
        'label',
        'placeholder',
        'help_text',
        'is_required',
        'options',
        'sort_order',
        'settings',
        'translations',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'options' => 'array',
        'settings' => 'array',
        'sort_order' => 'integer',
        'translations' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class, 'form_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function translated(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        $translations = is_array($this->translations) ? $this->translations : [];

        $value = $translations[$locale][$field] ?? null;

        if ($value !== null && $value !== '') {
            return (string) $value;
        }

        $base = $this->attributes[$field] ?? null;

        return $base !== null ? (string) $base : null;
    }

    public function translatedLabel(?string $locale = null): string
    {
        return (string) ($this->translated('label', $locale) ?? '');
    }

    public function translatedPlaceholder(?string $locale = null): ?string
    {
        return $this->translated('placeholder', $locale);
    }

    public function translatedHelpText(?string $locale = null): ?string
    {
        return $this->translated('help_text', $locale);
    }

    public function optionList(?string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();
        $base = $this->normalizeOptions($this->options);
        $translations = is_array($this->translations) ? $this->translations : [];
        $map = $translations[$locale]['options'] ?? null;

        if (is_array($map)) {
            $result = [];
            foreach ($base as $item) {
                $value = (string) ($item['value'] ?? '');
                $label = $map[$value] ?? null;
                $result[] = [
                    'value' => $value,
                    'label' => ($label !== null && $label !== '') ? (string) $label : (string) ($item['label'] ?? $value),
                ];
            }
            return $result;
        }

        return $base;
    }

    public function optionLabel(string $value, ?string $locale = null): string
    {
        foreach ($this->optionList($locale) as $item) {
            if ((string) $item['value'] === $value) {
                return (string) $item['label'];
            }
        }

        return $value;
    }

    protected function normalizeOptions($raw): array
    {
        if (!is_array($raw)) {
            return [];
        }

        $out = [];

        foreach ($raw as $item) {
            if (is_array($item)) {
                $value = trim((string) ($item['value'] ?? ''));
                $label = trim((string) ($item['label'] ?? $value));

                if ($value === '') {
                    continue;
                }

                $out[] = ['value' => $value, 'label' => $label !== '' ? $label : $value];
                continue;
            }

            if (is_scalar($item)) {
                $text = trim((string) $item);

                if ($text === '') {
                    continue;
                }

                $value = \Illuminate\Support\Str::slug($text, '_');
                $out[] = ['value' => $value !== '' ? $value : $text, 'label' => $text];
            }
        }

        return $out;
    }
}
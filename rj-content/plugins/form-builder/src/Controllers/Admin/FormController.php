<?php

namespace RjPlugins\FormBuilder\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RjPlugins\FormBuilder\Models\Form;
use RjPlugins\FormBuilder\Models\FormField;

class FormController extends Controller
{
    private const ALLOWED_FIELD_TYPES = ['text', 'email', 'tel', 'url', 'number', 'date', 'time', 'textarea', 'select', 'checkbox', 'file'];

    public function index()
    {
        $forms = Form::withCount('submissions')->orderByDesc('created_at')->get();

        return view('plugin-form-builder::admin.index', compact('forms'));
    }

    public function create()
    {
        $locales = $this->locales();

        return view('plugin-form-builder::admin.create', compact('locales'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
            'fields' => 'nullable|string',
            'translations' => 'nullable|array',
        ]);

        $slug = Form::uniqueSlug($validated['slug'] ?: $validated['name']);
        $status = $validated['status'] ?? 'active';

        $form = new Form([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'translations' => $this->cleanFormTranslations($validated['translations'] ?? []),
        ]);

        $form->status = $status;
        $form->save();

        $this->syncFields($form, $validated['fields'] ?? null);

        return redirect()
            ->route('admin.plugin.forms.edit', $form)
            ->with('success', __('Form created.'));
    }

    public function edit(Form $form)
    {
        $form->load('fields');
        $locales = $this->locales();

        return view('plugin-form-builder::admin.edit', compact('form', 'locales'));
    }

    public function update(Request $request, Form $form)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
            'fields' => 'nullable|string',
            'translations' => 'nullable|array',
        ]);

        $slug = Form::uniqueSlug($validated['slug'] ?: $validated['name'], $form->id);

        $form->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'translations' => $this->cleanFormTranslations($validated['translations'] ?? []),
        ]);

        $form->status = $validated['status'] ?? 'active';
        $form->save();

        if (array_key_exists('fields', $validated)) {
            $this->syncFields($form, $validated['fields']);
        }

        return back()->with('success', __('Form saved.'));
    }

    public function destroy(Form $form)
    {
        $form->delete();

        return redirect()
            ->route('admin.plugin.forms.index')
            ->with('success', __('Form deleted.'));
    }

    private function locales(): array
    {
        if (function_exists('rj_frontend_locales')) {
            $locales = rj_frontend_locales();
            if (is_array($locales) && !empty($locales)) {
                return $locales;
            }
        }

        return [config('app.locale', 'en')];
    }

    private function baseLocale(): string
    {
        return (string) config('app.base_locale', config('app.locale', 'en'));
    }

    private function cleanFormTranslations(array $raw): array
    {
        $base = $this->baseLocale();
        $allowed = ['name', 'description', 'submit_text', 'success_message', 'error_message'];
        $out = [];

        foreach ($raw as $locale => $fields) {
            if (!is_string($locale) || !is_array($fields)) {
                continue;
            }

            if ($locale === $base) {
                continue;
            }

            $entry = [];

            foreach ($allowed as $key) {
                if (!array_key_exists($key, $fields)) {
                    continue;
                }

                $value = $fields[$key];

                if (is_string($value)) {
                    $value = trim($value);
                }

                if ($value !== null && $value !== '') {
                    $entry[$key] = $value;
                }
            }

            if (!empty($entry)) {
                $out[$locale] = $entry;
            }
        }

        return $out;
    }

    private function syncFields(Form $form, ?string $fieldsJson): void
    {
        if ($fieldsJson === null) {
            return;
        }

        $fieldsData = json_decode($fieldsJson, true);

        if (!is_array($fieldsData)) {
            return;
        }

        $base = $this->baseLocale();

        $form->fields()->delete();

        foreach ($fieldsData as $index => $field) {
            if (!is_array($field)) {
                continue;
            }

            $fieldName = !empty($field['name']) ? Str::slug($field['name'], '_') : 'field_' . Str::random(5);
            $fieldLabel = !empty($field['label']) ? $field['label'] : ucfirst(str_replace('_', ' ', $fieldName));

            $type = in_array($field['type'] ?? 'text', self::ALLOWED_FIELD_TYPES, true)
                ? $field['type']
                : 'text';

            $options = null;
            $optionValues = [];

            if (in_array($type, ['select', 'checkbox'], true)) {
                $raw = $field['options'] ?? [];

                if (is_array($raw)) {
                    $clean = [];

                    foreach ($raw as $o) {
                        if (is_array($o)) {
                            $val = trim((string) ($o['value'] ?? ''));
                            $lbl = trim((string) ($o['label'] ?? $val));

                            if ($val === '' && $lbl === '') {
                                continue;
                            }

                            $value = $val !== '' ? $val : Str::slug($lbl, '_');
                            $label = $lbl !== '' ? $lbl : $value;

                            $clean[] = ['value' => $value, 'label' => $label];
                            $optionValues[] = $value;
                        } elseif (is_string($o)) {
                            $o = trim($o);

                            if ($o !== '') {
                                $value = Str::slug($o, '_');
                                $clean[] = ['value' => $value !== '' ? $value : $o, 'label' => $o];
                                $optionValues[] = $value !== '' ? $value : $o;
                            }
                        } elseif (is_scalar($o) && (string) $o !== '') {
                            $text = (string) $o;
                            $value = Str::slug($text, '_');
                            $clean[] = ['value' => $value !== '' ? $value : $text, 'label' => $text];
                            $optionValues[] = $value !== '' ? $value : $text;
                        }
                    }

                    $options = $clean ?: null;
                }
            }

            $translations = $this->cleanFieldTranslations(
                $field['translations'] ?? [],
                $base,
                $optionValues
            );

            FormField::create([
                'form_id' => $form->id,
                'type' => $type,
                'name' => $fieldName,
                'label' => $fieldLabel,
                'placeholder' => !empty($field['placeholder']) ? $field['placeholder'] : null,
                'help_text' => !empty($field['help_text']) ? $field['help_text'] : null,
                'is_required' => filter_var($field['is_required'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'sort_order' => $index,
                'options' => $options,
                'settings' => null,
                'translations' => $translations,
            ]);
        }
    }

    private function cleanFieldTranslations(array $raw, string $base, array $optionValues): array
    {
        $allowed = ['label', 'placeholder', 'help_text'];
        $out = [];

        foreach ($raw as $locale => $fields) {
            if (!is_string($locale) || !is_array($fields)) {
                continue;
            }

            if ($locale === $base) {
                continue;
            }

            $entry = [];

            foreach ($allowed as $key) {
                if (!array_key_exists($key, $fields)) {
                    continue;
                }

                $value = $fields[$key];

                if (is_string($value)) {
                    $value = trim($value);
                }

                if ($value !== null && $value !== '') {
                    $entry[$key] = $value;
                }
            }

            if (!empty($fields['options']) && is_array($fields['options']) && !empty($optionValues)) {
                $optionMap = [];

                foreach ($fields['options'] as $value => $label) {
                    if (!in_array((string) $value, $optionValues, true)) {
                        continue;
                    }

                    $label = is_string($label) ? trim($label) : (string) $label;

                    if ($label !== '') {
                        $optionMap[(string) $value] = $label;
                    }
                }

                if (!empty($optionMap)) {
                    $entry['options'] = $optionMap;
                }
            }

            if (!empty($entry)) {
                $out[$locale] = $entry;
            }
        }

        return $out;
    }
}
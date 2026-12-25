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
        return view('plugin-form-builder::admin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
            'fields' => 'nullable|string',
        ]);

        $slug = Form::uniqueSlug($validated['slug'] ?: $validated['name']);
        $status = $validated['status'] ?? 'active';

        $form = new Form([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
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

        return view('plugin-form-builder::admin.edit', compact('form'));
    }

    public function update(Request $request, Form $form)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
            'fields' => 'nullable|string',
        ]);

        $slug = Form::uniqueSlug($validated['slug'] ?: $validated['name'], $form->id);

        $form->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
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

    private function syncFields(Form $form, ?string $fieldsJson): void
    {
        if ($fieldsJson === null) {
            return;
        }

        $fieldsData = json_decode($fieldsJson, true);

        if (!is_array($fieldsData)) {
            return;
        }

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
            if (in_array($type, ['select', 'checkbox'], true)) {
                $raw = $field['options'] ?? [];
                if (is_array($raw)) {
                    $clean = [];
                    foreach ($raw as $o) {
                        if (is_string($o)) {
                            $o = trim($o);
                            if ($o !== '') {
                                $clean[] = $o;
                            }
                        } elseif (is_scalar($o) && (string) $o !== '') {
                            $clean[] = (string) $o;
                        }
                    }
                    $options = $clean ?: null;
                }
            }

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
            ]);
        }
    }
}
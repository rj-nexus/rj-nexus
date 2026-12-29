<?php

namespace RjPlugins\FormBuilder\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use RjPlugins\FormBuilder\Models\Form;
use RjPlugins\FormBuilder\Models\FormSubmission;

class FormSubmitController extends Controller
{
    private const ALLOWED_FILE_MIMES = 'jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,zip,mp3,mp4,wav';

    public function submit(Request $request, string $slug)
    {
        $form = Form::where('slug', $slug)->where('status', 'active')->firstOrFail();
        $fields = $form->fields;
        $locale = app()->getLocale();

        $rules = [];
        foreach ($fields as $field) {
            $rule = [];
            if ($field->is_required) {
                $rule[] = 'required';
            } else {
                $rule[] = 'nullable';
            }

            switch ($field->type) {
                case 'email':
                    $rule[] = 'email';
                    break;
                case 'url':
                    $rule[] = 'url';
                    break;
                case 'number':
                    $rule[] = 'numeric';
                    break;
                case 'date':
                    $rule[] = 'date';
                    break;
                case 'time':
                    $rule[] = 'date_format:H:i';
                    break;
                case 'file':
                    $rule[] = 'file';
                    $rule[] = 'max:10240';
                    $rule[] = 'mimes:' . self::ALLOWED_FILE_MIMES;
                    break;
            }

            $rules[$field->name] = implode('|', $rule);
        }

        $validated = $request->validate($rules);
        $data = $validated;

        foreach ($fields as $field) {
            if ($field->type !== 'file' || empty($validated[$field->name])) {
                continue;
            }

            $file = $validated[$field->name];
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $ext = $file->guessExtension() ?: strtolower($file->getClientOriginalExtension());
            $dir = 'uploads/forms/' . $form->id;
            $absDir = public_path($dir);

            if (!is_dir($absDir)) {
                @mkdir($absDir, 0755, true);
            }

            $name = date('YmdHis') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $file->move($absDir, $name);

            $data[$field->name] = $dir . '/' . $name;
        }

        $submission = new FormSubmission([
            'form_id' => $form->id,
            'data' => $data,
            'locale' => $locale,
        ]);

        $submission->ip_address = $request->ip();
        $submission->user_agent = (string) $request->userAgent();
        $submission->status = 'new';
        $submission->save();

        $successMessage = $this->translatedMessage($form, 'success_message', $locale)
            ?: __('Thank you! Your message has been sent.');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);
        }

        return back()->with('success', $successMessage);
    }

    protected function translatedMessage(Form $form, string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        $translations = is_array($form->translations) ? $form->translations : [];

        $value = $translations[$locale][$field] ?? null;

        if ($value !== null && $value !== '') {
            return (string) $value;
        }

        $settings = is_array($form->settings) ? $form->settings : [];
        $fallback = $settings[$field] ?? null;

        return ($fallback !== null && $fallback !== '') ? (string) $fallback : null;
    }
}
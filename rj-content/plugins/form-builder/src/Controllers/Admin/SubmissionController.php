<?php

namespace RjPlugins\FormBuilder\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RjPlugins\FormBuilder\Models\Form;
use RjPlugins\FormBuilder\Models\FormSubmission;

class SubmissionController extends Controller
{
    public function all(Request $request)
    {
        $status = $request->query('status');
        $formId = $request->query('form_id');

        $submissions = FormSubmission::query()
            ->with('form')
            ->when($status && in_array($status, ['new', 'read', 'archived'], true), fn($q) => $q->where('status', $status))
            ->when($formId, fn($q) => $q->where('form_id', (int) $formId))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $forms = Form::orderBy('name')->get(['id', 'name', 'slug']);

        $counts = [
            'all' => FormSubmission::count(),
            'new' => FormSubmission::where('status', 'new')->count(),
            'read' => FormSubmission::where('status', 'read')->count(),
            'archived' => FormSubmission::where('status', 'archived')->count(),
        ];

        return view('plugin-form-builder::admin.submissions.all', compact('submissions', 'forms', 'status', 'formId', 'counts'));
    }

    public function index(Form $form)
    {
        $submissions = $form->submissions()->orderByDesc('created_at')->paginate(20);

        return view('plugin-form-builder::admin.submissions.index', compact('form', 'submissions'));
    }

    public function show(Form $form, FormSubmission $submission)
    {
        if ($submission->form_id !== $form->id) {
            abort(404);
        }

        $submission->load('form');
        $form->load('fields');

        if ($submission->status === 'new') {
            $submission->status = 'read';
            $submission->save();
        }

        return view('plugin-form-builder::admin.submissions.show', compact('form', 'submission'));
    }

    public function destroy(Form $form, FormSubmission $submission)
    {
        if ($submission->form_id !== $form->id) {
            abort(404);
        }

        $submission->delete();

        return back()->with('success', __('Submission deleted.'));
    }
}
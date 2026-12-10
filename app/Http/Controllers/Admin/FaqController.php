<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faqs.index', ['faqs' => Faq::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq(['is_active' => true]), 'groups' => $this->groups()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['sort_order'] = (int) Faq::max('sort_order') + 1;
        $faq = Faq::create($data);
        Activity::log('faq.created', 'Created FAQ “'.Str::limit($faq->question, 60).'”', $faq);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', ['faq' => $faq, 'groups' => $this->groups()]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->validated($request));
        Activity::log('faq.updated', 'Updated FAQ “'.Str::limit($faq->question, 60).'”', $faq);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ saved.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();
        Activity::log('faq.deleted', 'Deleted FAQ “'.Str::limit($faq->question, 60).'”');

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer']])['ids'];
        foreach (array_values($ids) as $i => $id) {
            Faq::whereKey($id)->update(['sort_order' => $i + 1]);
        }
        Activity::log('faq.reordered', 'Reordered FAQs');

        return response()->json(['ok' => true]);
    }

    protected function groups(): array
    {
        return Faq::whereNotNull('group')->distinct()->orderBy('group')->pluck('group')->all();
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:10000'],
            'group' => ['nullable', 'string', 'max:80'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

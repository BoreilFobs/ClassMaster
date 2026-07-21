<?php

namespace App\Http\Controllers;

use App\Models\FeeCategory;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeCategoryController extends Controller
{
    public function index(): View
    {
        $categories = FeeCategory::with('schoolClass')->latest()->paginate(12);
        $classes = SchoolClass::orderBy('name')->get();

        return view('fees.categories.index', compact('categories', 'classes'));
    }

    public function create(): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('fees.categories.create', compact('classes'));
    }

    public function store(Request $request): RedirectResponse
    {
        FeeCategory::create($this->validateCategory($request));

        return redirect()->route('fee-categories.index')->with('success', 'Fee category created successfully.');
    }

    public function edit(FeeCategory $feeCategory): View
    {
        $classes = SchoolClass::orderBy('name')->get();

        return view('fees.categories.edit', compact('feeCategory', 'classes'));
    }

    public function update(Request $request, FeeCategory $feeCategory): RedirectResponse
    {
        $feeCategory->update($this->validateCategory($request));

        return redirect()->route('fee-categories.index')->with('success', 'Fee category updated successfully.');
    }

    public function destroy(FeeCategory $feeCategory): RedirectResponse
    {
        $feeCategory->delete();

        return redirect()->route('fee-categories.index')->with('success', 'Fee category deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validateCategory(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'min:0'],
            'academic_year' => ['required', 'string', 'max:20'],
            'class_id' => ['nullable', 'exists:school_classes,id'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
    }
}

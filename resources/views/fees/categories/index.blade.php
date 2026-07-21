@extends('layouts.app')

@section('title', 'Fee Categories')
@section('header', 'Fee Categories')

@section('content')
    <x-page-header title="Fee Categories" subtitle="Define the fees students are expected to pay.">
        <x-slot:actions>
            <a href="{{ route('fee-categories.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ New Category</a>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Academic Year</th>
                        <th class="px-4 py-3">Applies To</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $category->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $category->academic_year }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $category->schoolClass?->name ?? 'All classes' }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-700">{{ number_format($category->amount, 2) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2 text-xs font-medium">
                                    <a href="{{ route('fee-categories.edit', $category) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('fee-categories.destroy', $category) }}" onsubmit="return confirm('Delete this fee category?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No fee categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $categories->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Exams')
@section('header', 'Exams')

@section('content')
    <x-page-header title="Examinations" subtitle="Define exams and terms.">
        <x-slot:actions>
            <a href="{{ route('exams.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ New Exam</a>
        </x-slot:actions>
    </x-page-header>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Term</th>
                        <th class="px-4 py-3">Academic Year</th>
                        <th class="px-4 py-3">Dates</th>
                        <th class="px-4 py-3">Marks</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($exams as $exam)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $exam->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $exam->term ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $exam->academic_year }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                {{ $exam->start_date?->format('d M Y') ?? '—' }} – {{ $exam->end_date?->format('d M Y') ?? '—' }}
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $exam->marks_count }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $exam->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">{{ ucfirst($exam->status) }}</span></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2 text-xs font-medium">
                                    <a href="{{ route('exams.edit', $exam) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('exams.destroy', $exam) }}" onsubmit="return confirm('Delete this exam?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400">No exams found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $exams->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', $class->name)
@section('header', 'Manage Class')

@section('content')
    <x-page-header title="{{ $class->name }}" subtitle="{{ $class->academic_year }} · {{ $class->classTeacher?->full_name ?? 'No class teacher' }}">
        <x-slot:actions>
            <a href="{{ route('classes.edit', $class) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Edit Class</a>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-sm font-semibold text-slate-700">Subjects Assigned ({{ $class->classSubjects->count() }})</h3>

            <form method="POST" action="{{ route('classes.subjects.assign', $class) }}" class="mb-4 grid grid-cols-1 gap-3 rounded-lg bg-slate-50 p-4 sm:grid-cols-3">
                @csrf
                <select name="subject_id" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Subject…</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
                <select name="teacher_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Teacher (optional)…</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                    @endforeach
                </select>
                <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Assign</button>
            </form>

            <table class="w-full text-sm">
                <thead><tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                    <th class="pb-2">Subject</th><th class="pb-2">Teacher</th><th class="pb-2 text-right">Action</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($class->classSubjects as $cs)
                        <tr>
                            <td class="py-2 font-medium text-slate-700">{{ $cs->subject?->name }}</td>
                            <td class="py-2 text-slate-500">{{ $cs->teacher?->full_name ?? '—' }}</td>
                            <td class="py-2 text-right">
                                <form method="POST" action="{{ route('classes.subjects.remove', [$class, $cs->subject_id]) }}" onsubmit="return confirm('Remove subject?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs font-medium text-rose-600 hover:underline">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-center text-slate-400">No subjects assigned.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 class="mb-4 text-sm font-semibold text-slate-700">Students in Class ({{ $class->students->count() }})</h3>
            <table class="w-full text-sm">
                <thead><tr class="border-b border-slate-100 text-left text-xs uppercase text-slate-400">
                    <th class="pb-2">Admission #</th><th class="pb-2">Name</th><th class="pb-2">Status</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($class->students as $student)
                        <tr>
                            <td class="py-2 font-mono text-xs text-slate-500">{{ $student->admission_number }}</td>
                            <td class="py-2 text-slate-700"><a href="{{ route('students.show', $student) }}" class="hover:text-indigo-600">{{ $student->full_name }}</a></td>
                            <td class="py-2 capitalize text-slate-500">{{ $student->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-4 text-center text-slate-400">No students in this class.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

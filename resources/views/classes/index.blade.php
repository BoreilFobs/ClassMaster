@extends('layouts.app')

@section('title', 'Classes')
@section('header', 'Classes')

@section('content')
    <x-page-header title="Classes" subtitle="Manage school classes and their teachers.">
        <x-slot:actions>
            <a href="{{ route('classes.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ New Class</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search class name…" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Search</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Level</th>
                        <th class="px-4 py-3">Academic Year</th>
                        <th class="px-4 py-3">Class Teacher</th>
                        <th class="px-4 py-3">Students</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($classes as $class)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $class->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $class->level ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $class->academic_year }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $class->classTeacher?->full_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $class->students_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2 text-xs font-medium">
                                    <a href="{{ route('classes.show', $class) }}" class="text-slate-600 hover:text-indigo-600">Manage</a>
                                    <a href="{{ route('classes.edit', $class) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('classes.destroy', $class) }}" onsubmit="return confirm('Delete this class?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No classes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $classes->links() }}</div>
@endsection

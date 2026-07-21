@extends('layouts.app')

@section('title', 'Students')
@section('header', 'Students')

@section('content')
    <x-page-header title="Students" subtitle="Manage student records and admissions.">
        <x-slot:actions>
            <a href="{{ route('students.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ New Student</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-4 grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, admission #, parent…"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm sm:col-span-2">
        <select name="class_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">All Classes</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Filter</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Admission #</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Gender</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $student->admission_number }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $student->full_name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $student->schoolClass?->name ?? '—' }}</td>
                            <td class="px-4 py-3 capitalize text-slate-500">{{ $student->gender }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $student->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">{{ ucfirst($student->status) }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2 text-xs font-medium">
                                    <a href="{{ route('students.show', $student) }}" class="text-slate-600 hover:text-indigo-600">View</a>
                                    <a href="{{ route('students.edit', $student) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete this student?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $students->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Accountants')
@section('header', 'Accountants')

@section('content')
    <x-page-header title="Accountants" subtitle="Manage finance staff.">
        <x-slot:actions>
            <a href="{{ route('accountants.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">+ New Accountant</a>
        </x-slot:actions>
    </x-page-header>

    <form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, employee #…"
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700">Search</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Employee #</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($accountants as $accountant)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $accountant->employee_number }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $accountant->full_name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $accountant->phone ?? '—' }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $accountant->status === 'active' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-500' }}">{{ ucfirst($accountant->status) }}</span></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2 text-xs font-medium">
                                    <a href="{{ route('accountants.show', $accountant) }}" class="text-slate-600 hover:text-indigo-600">View</a>
                                    <a href="{{ route('accountants.edit', $accountant) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('accountants.destroy', $accountant) }}" onsubmit="return confirm('Delete this accountant?')">
                                        @csrf @method('DELETE')
                                        <button class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">No accountants found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">{{ $accountants->links() }}</div>
@endsection

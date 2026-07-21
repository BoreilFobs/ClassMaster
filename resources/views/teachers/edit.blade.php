@extends('layouts.app')

@section('title', 'Edit Teacher')
@section('header', 'Edit Teacher')

@section('content')
    <x-page-header title="Edit Teacher" subtitle="Update {{ $teacher->full_name }}'s record." />

    <form method="POST" action="{{ route('teachers.update', $teacher) }}" class="max-w-4xl">
        @csrf @method('PUT')
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('teachers._form')
        </div>
        <div class="mt-5 flex items-center gap-3">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Update Teacher</button>
            <a href="{{ route('teachers.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection

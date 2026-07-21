@extends('layouts.app')

@section('title', 'Edit Exam')
@section('header', 'Edit Exam')

@section('content')
    <x-page-header title="Edit Exam" subtitle="Update {{ $exam->name }}." />

    <form method="POST" action="{{ route('exams.update', $exam) }}" class="max-w-2xl">
        @csrf @method('PUT')
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('exams._form')
        </div>
        <div class="mt-5 flex items-center gap-3">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Update Exam</button>
            <a href="{{ route('exams.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection

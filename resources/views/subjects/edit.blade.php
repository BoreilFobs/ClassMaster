@extends('layouts.app')

@section('title', 'Edit Subject')
@section('header', 'Edit Subject')

@section('content')
    <x-page-header title="Edit Subject" subtitle="Update {{ $subject->name }}." />

    <form method="POST" action="{{ route('subjects.update', $subject) }}" class="max-w-2xl">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2">
            <x-form.input label="Subject Name" name="name" :value="$subject->name" required />
            <x-form.input label="Code" name="code" :value="$subject->code" />
            <x-form.input label="Coefficient" name="coefficient" type="number" :value="$subject->coefficient" required />
            <div class="sm:col-span-2"><x-form.textarea label="Description" name="description" :value="$subject->description" /></div>
        </div>
        <div class="mt-5 flex items-center gap-3">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Update Subject</button>
            <a href="{{ route('subjects.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection

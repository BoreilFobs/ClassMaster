@extends('layouts.app')

@section('title', 'New Fee Category')
@section('header', 'Create Fee Category')

@section('content')
    <x-page-header title="Create Fee Category" />

    <form method="POST" action="{{ route('fee-categories.store') }}" class="max-w-2xl">
        @csrf
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('fees.categories._form')
        </div>
        <div class="mt-5 flex items-center gap-3">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Save Category</button>
            <a href="{{ route('fee-categories.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection

@extends('layouts.app')

@section('title', 'New Accountant')
@section('header', 'Add Accountant')

@section('content')
    <x-page-header title="Add New Accountant" subtitle="Register a member of finance staff." />

    <form method="POST" action="{{ route('accountants.store') }}" class="max-w-4xl">
        @csrf
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @include('accountants._form')
        </div>

        <div x-data="{ create: false }" class="mt-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="create_account" value="1" x-model="create" class="rounded border-slate-300 text-indigo-600">
                Create a login account for this accountant
            </label>
            <div x-show="create" x-cloak class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-form.input label="Login Email" name="email" type="email" />
                <x-form.input label="Password" name="account_password" type="password" />
            </div>
        </div>

        <div class="mt-5 flex items-center gap-3">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Save Accountant</button>
            <a href="{{ route('accountants.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection

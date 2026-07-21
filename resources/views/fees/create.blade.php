@extends('layouts.app')

@section('title', 'Record Payment')
@section('header', 'Record Payment')

@section('content')
    <x-page-header title="Record Fee Payment" subtitle="A receipt number is generated automatically." />

    <form method="POST" action="{{ route('fees.store') }}" class="max-w-2xl">
        @csrf
        <div class="grid grid-cols-1 gap-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-form.select label="Student" name="student_id" required>
                    <option value="">— Select student —</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" @selected(old('student_id', $selectedStudent?->id) == $student->id)>
                            {{ $student->full_name }} ({{ $student->admission_number }}){{ $student->schoolClass ? ' · '.$student->schoolClass->name : '' }}
                        </option>
                    @endforeach
                </x-form.select>
            </div>

            <x-form.select label="Fee Category" name="fee_category_id">
                <option value="">General payment</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('fee_category_id') == $category->id)>{{ $category->name }} ({{ number_format($category->amount, 2) }})</option>
                @endforeach
            </x-form.select>
            <x-form.input label="Amount Paid" name="amount_paid" type="number" step="0.01" required />

            <x-form.select label="Payment Method" name="payment_method" required>
                @foreach (['cash', 'mobile_money', 'bank_transfer', 'other'] as $m)
                    <option value="{{ $m }}" @selected(old('payment_method') === $m)>{{ ucwords(str_replace('_', ' ', $m)) }}</option>
                @endforeach
            </x-form.select>
            <x-form.input label="Payment Date" name="payment_date" type="date" :value="now()->toDateString()" required />

            <x-form.input label="Transaction Reference" name="transaction_reference" />
            <x-form.input label="Remarks" name="remarks" />
        </div>
        <div class="mt-5 flex items-center gap-3">
            <button class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">Save & Generate Receipt</button>
            <a href="{{ route('fees.index') }}" class="rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
        </div>
    </form>
@endsection

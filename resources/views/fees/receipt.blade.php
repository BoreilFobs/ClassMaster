<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $payment->receipt_number }}</title>
    @vite(['resources/css/app.css'])
    <style>@media print { .no-print { display: none !important; } body { background: #fff; } }</style>
</head>
<body class="bg-slate-100 p-6 text-slate-800">
    <div class="mx-auto max-w-lg">
        <div class="no-print mb-4 flex items-center justify-between">
            @php $back = session('success') ? url()->previous() : route('fees.index'); @endphp
            <a href="{{ route('fees.index') }}" class="text-sm text-slate-500 hover:underline">← Back to payments</a>
            <button onclick="window.print()" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Print Receipt</button>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-600 font-bold text-white">C</div>
                    <div>
                        <h1 class="text-lg font-bold text-slate-800">ClassMaster School</h1>
                        <p class="text-xs text-slate-500">Official Payment Receipt</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-mono text-sm font-semibold text-slate-700">{{ $payment->receipt_number }}</p>
                    <p class="text-xs text-slate-400">{{ $payment->payment_date->format('d M Y') }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 py-5 text-sm">
                <div>
                    <p class="text-xs uppercase text-slate-400">Received From</p>
                    <p class="font-medium text-slate-700">{{ $payment->student?->full_name }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase text-slate-400">Admission #</p>
                    <p class="font-medium text-slate-700">{{ $payment->student?->admission_number }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase text-slate-400">Class</p>
                    <p class="font-medium text-slate-700">{{ $payment->student?->schoolClass?->name ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase text-slate-400">Payment Method</p>
                    <p class="font-medium capitalize text-slate-700">{{ str_replace('_', ' ', $payment->payment_method) }}</p>
                </div>
            </div>

            <table class="w-full border-t border-slate-200 text-sm">
                <tbody>
                    <tr class="border-b border-slate-100">
                        <td class="py-3 text-slate-500">{{ $payment->feeCategory?->name ?? 'General Fee Payment' }}</td>
                        <td class="py-3 text-right font-semibold text-slate-700">{{ number_format($payment->amount_paid, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-semibold text-slate-700">Total Paid</td>
                        <td class="py-3 text-right text-lg font-bold text-emerald-600">{{ number_format($payment->amount_paid, 2) }}</td>
                    </tr>
                </tbody>
            </table>

            @if ($payment->transaction_reference)
                <p class="mt-2 text-xs text-slate-400">Ref: {{ $payment->transaction_reference }}</p>
            @endif

            @php $balance = $payment->student?->feeBalance() ?? 0; @endphp
            <div class="mt-4 rounded-lg bg-slate-50 px-4 py-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Outstanding balance</span><span class="font-semibold {{ $balance > 0 ? 'text-rose-600' : 'text-emerald-600' }}">{{ number_format($balance, 2) }}</span></div>
            </div>

            <div class="mt-6 flex items-end justify-between border-t border-slate-200 pt-4 text-xs text-slate-400">
                <span>Received by: {{ $payment->receiver?->name ?? 'System' }}</span>
                <span>Generated {{ now()->format('d M Y H:i') }}</span>
            </div>
        </div>
    </div>
</body>
</html>

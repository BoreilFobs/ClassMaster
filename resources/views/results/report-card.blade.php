<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card · {{ $student->full_name }}</title>
    @vite(['resources/css/app.css'])
    <style>@media print { .no-print { display: none !important; } body { background: #fff; } }</style>
</head>
<body class="bg-slate-100 p-6 text-slate-800">
    <div class="mx-auto max-w-3xl">
        <div class="no-print mb-4 flex items-center justify-between">
            <a href="{{ url()->previous() }}" class="text-sm text-slate-500 hover:underline">← Back</a>
            <button onclick="window.print()" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Print Report Card</button>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="flex items-center justify-between border-b-2 border-slate-800 pb-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-600 text-xl font-bold text-white">C</div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">ClassMaster School</h1>
                        <p class="text-sm text-slate-500">Student Report Card</p>
                    </div>
                </div>
                <div class="text-right text-sm">
                    <p class="font-semibold text-slate-700">{{ $exam->name }}</p>
                    <p class="text-slate-400">{{ $exam->term }} · {{ $exam->academic_year }}</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 py-5 text-sm sm:grid-cols-4">
                <div><p class="text-xs uppercase text-slate-400">Name</p><p class="font-medium text-slate-700">{{ $student->full_name }}</p></div>
                <div><p class="text-xs uppercase text-slate-400">Admission #</p><p class="font-medium text-slate-700">{{ $student->admission_number }}</p></div>
                <div><p class="text-xs uppercase text-slate-400">Class</p><p class="font-medium text-slate-700">{{ $student->schoolClass?->name ?? '—' }}</p></div>
                <div><p class="text-xs uppercase text-slate-400">Gender</p><p class="font-medium capitalize text-slate-700">{{ $student->gender }}</p></div>
            </div>

            <table class="w-full border border-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="border border-slate-200 px-3 py-2">Subject</th>
                        <th class="border border-slate-200 px-3 py-2 text-right">Marks</th>
                        <th class="border border-slate-200 px-3 py-2 text-right">Total</th>
                        <th class="border border-slate-200 px-3 py-2 text-right">%</th>
                        <th class="border border-slate-200 px-3 py-2 text-center">Grade</th>
                        <th class="border border-slate-200 px-3 py-2">Remark</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($marks as $mark)
                        <tr>
                            <td class="border border-slate-200 px-3 py-2 font-medium text-slate-700">{{ $mark->subject?->name }}</td>
                            <td class="border border-slate-200 px-3 py-2 text-right">{{ rtrim(rtrim(number_format($mark->marks_obtained, 2), '0'), '.') }}</td>
                            <td class="border border-slate-200 px-3 py-2 text-right">{{ rtrim(rtrim(number_format($mark->total_marks, 2), '0'), '.') }}</td>
                            <td class="border border-slate-200 px-3 py-2 text-right">{{ number_format($mark->percentage(), 1) }}</td>
                            <td class="border border-slate-200 px-3 py-2 text-center font-semibold">{{ $mark->grade }}</td>
                            <td class="border border-slate-200 px-3 py-2 text-slate-500">{{ $mark->remark }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="border border-slate-200 px-3 py-6 text-center text-slate-400">No marks recorded for this exam.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-5 flex items-center justify-between rounded-lg bg-slate-50 px-5 py-4">
                <div class="text-sm">
                    <p class="text-slate-500">Overall Average</p>
                    <p class="text-2xl font-bold text-slate-800">{{ number_format($average, 2) }}%</p>
                </div>
                <div class="text-right text-sm">
                    <p class="text-slate-500">Final Decision</p>
                    <p class="text-2xl font-bold {{ $decision === 'PASS' ? 'text-emerald-600' : 'text-rose-600' }}">{{ $decision }}</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-8 text-xs text-slate-400">
                <div class="border-t border-slate-300 pt-2 text-center">Class Teacher's Signature</div>
                <div class="border-t border-slate-300 pt-2 text-center">Principal's Signature</div>
            </div>
        </div>
    </div>
</body>
</html>

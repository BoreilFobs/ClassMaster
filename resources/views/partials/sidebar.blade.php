@php
    $role = auth()->user()->role;

    $nav = match ($role) {
        'admin' => [
            ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
            ['route' => 'students.index', 'label' => 'Students', 'active' => 'students.*', 'icon' => 'students'],
            ['route' => 'teachers.index', 'label' => 'Teachers', 'active' => 'teachers.*', 'icon' => 'teacher'],
            ['route' => 'accountants.index', 'label' => 'Accountants', 'active' => 'accountants.*', 'icon' => 'briefcase'],
            ['route' => 'classes.index', 'label' => 'Classes', 'active' => 'classes.*', 'icon' => 'building'],
            ['route' => 'subjects.index', 'label' => 'Subjects', 'active' => 'subjects.*', 'icon' => 'book'],
            ['route' => 'exams.index', 'label' => 'Exams', 'active' => 'exams.*', 'icon' => 'clipboard'],
            ['route' => 'results.index', 'label' => 'Results', 'active' => 'results.*', 'icon' => 'chart'],
            ['route' => 'report-cards.index', 'label' => 'Report Cards', 'active' => 'report-cards.*', 'icon' => 'document'],
            ['route' => 'attendance.index', 'label' => 'Attendance', 'active' => 'attendance.*', 'icon' => 'calendar'],
            ['route' => 'fee-categories.index', 'label' => 'Fee Categories', 'active' => 'fee-categories.*', 'icon' => 'tag'],
            ['route' => 'fees.index', 'label' => 'Payments', 'active' => 'fees.*', 'icon' => 'card'],
        ],
        'teacher' => [
            ['route' => 'teacher.dashboard', 'label' => 'Dashboard', 'active' => 'teacher.dashboard', 'icon' => 'dashboard'],
            ['route' => 'results.create', 'label' => 'Enter Marks', 'active' => 'results.create', 'icon' => 'pencil'],
            ['route' => 'results.index', 'label' => 'Results', 'active' => 'results.index', 'icon' => 'chart'],
            ['route' => 'results.summary', 'label' => 'Class Summary', 'active' => 'results.summary', 'icon' => 'summary'],
            ['route' => 'report-cards.index', 'label' => 'Report Cards', 'active' => 'report-cards.*', 'icon' => 'document'],
            ['route' => 'attendance.index', 'label' => 'Attendance', 'active' => 'attendance.*', 'icon' => 'calendar'],
        ],
        'accountant' => [
            ['route' => 'accountant.dashboard', 'label' => 'Dashboard', 'active' => 'accountant.dashboard', 'icon' => 'dashboard'],
            ['route' => 'fees.create', 'label' => 'Record Payment', 'active' => 'fees.create', 'icon' => 'wallet'],
            ['route' => 'fees.index', 'label' => 'Payments', 'active' => 'fees.index', 'icon' => 'card'],
            ['route' => 'fees.report', 'label' => 'Financial Report', 'active' => 'fees.report', 'icon' => 'chart'],
        ],
        default => [
            ['route' => 'student.dashboard', 'label' => 'Dashboard', 'active' => 'student.dashboard', 'icon' => 'dashboard'],
            ['route' => 'portal.profile', 'label' => 'My Profile', 'active' => 'portal.profile', 'icon' => 'profile'],
            ['route' => 'portal.attendance', 'label' => 'Attendance', 'active' => 'portal.attendance', 'icon' => 'calendar'],
            ['route' => 'portal.fees', 'label' => 'Fees', 'active' => 'portal.fees', 'icon' => 'wallet'],
            ['route' => 'portal.results', 'label' => 'Results', 'active' => 'portal.results', 'icon' => 'chart'],
        ],
    };

    $icons = [
        'dashboard' => ['M3.75 3.75h6.5v6.5h-6.5V3.75Zm10 0h6.5v6.5h-6.5V3.75Zm-10 10h6.5v6.5h-6.5v-6.5Zm10 0h6.5v6.5h-6.5v-6.5Z'],
        'students' => ['M16.5 7.5a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM3.75 20.25a8.25 8.25 0 0 1 16.5 0'],
        'teacher' => ['M12 3 1.5 8.25 12 13.5l10.5-5.25L12 3Z', 'M6.75 11.625v3.75c0 1.864 2.35 3.375 5.25 3.375s5.25-1.511 5.25-3.375v-3.75'],
        'briefcase' => ['M9.75 6.75V5.25A2.25 2.25 0 0 1 12 3h0a2.25 2.25 0 0 1 2.25 2.25v1.5', 'M3.75 7.5h16.5v10.125A2.625 2.625 0 0 1 17.625 20.25H6.375a2.625 2.625 0 0 1-2.625-2.625V7.5Z', 'M3.75 12h16.5'],
        'building' => ['M4.5 20.25V5.25A1.5 1.5 0 0 1 6 3.75h12a1.5 1.5 0 0 1 1.5 1.5v15', 'M8.25 8.25h.008M12 8.25h.008M15.75 8.25h.008M8.25 12h.008M12 12h.008M15.75 12h.008M9.75 20.25v-4.5h4.5v4.5'],
        'book' => ['M4.5 5.25A2.25 2.25 0 0 1 6.75 3h12.75v15.75H6.75A2.25 2.25 0 0 0 4.5 21V5.25Z', 'M4.5 5.25v13.5A2.25 2.25 0 0 0 6.75 21h12.75'],
        'clipboard' => ['M9.75 3.75h4.5l.75 1.5h2.25A2.25 2.25 0 0 1 19.5 7.5v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V7.5a2.25 2.25 0 0 1 2.25-2.25H9l.75-1.5Z', 'M9 12l2.25 2.25L15.75 9.75'],
        'chart' => ['M4.5 19.5V4.5', 'M4.5 19.5h15', 'M8.25 15.75v-4.5M12 15.75v-7.5M15.75 15.75v-10.5'],
        'document' => ['M7.5 3.75h6l4.5 4.5v12H7.5a1.5 1.5 0 0 1-1.5-1.5V5.25a1.5 1.5 0 0 1 1.5-1.5Z', 'M13.5 3.75V8.25H18', 'M9 12h6M9 15h6M9 18h3'],
        'calendar' => ['M7.5 3.75v3M16.5 3.75v3M4.5 8.25h15', 'M6.75 5.25h10.5A2.25 2.25 0 0 1 19.5 7.5v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V7.5a2.25 2.25 0 0 1 2.25-2.25Z'],
        'tag' => ['M4.5 10.5V5.25A.75.75 0 0 1 5.25 4.5h5.25L19.5 13.5l-6 6-9-9Z', 'M8.25 8.25h.008'],
        'card' => ['M4.5 6.75h15A1.5 1.5 0 0 1 21 8.25v7.5a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 15.75v-7.5a1.5 1.5 0 0 1 1.5-1.5Z', 'M3 10.5h18M6.75 14.25h3'],
        'pencil' => ['M4.5 19.5l4.125-1.125L18.75 8.25a2.121 2.121 0 0 0-3-3L5.625 15.375 4.5 19.5Z', 'M13.5 7.5l3 3'],
        'summary' => ['M4.5 19.5V4.5h15v15h-15Z', 'M8.25 15.75h7.5M8.25 12h7.5M8.25 8.25h3'],
        'wallet' => ['M4.5 7.5h13.875A2.625 2.625 0 0 1 21 10.125v6.75a2.625 2.625 0 0 1-2.625 2.625H5.625A2.625 2.625 0 0 1 3 16.875V8.25A3.75 3.75 0 0 1 6.75 4.5h9', 'M16.5 12.75h4.5v3h-4.5a1.5 1.5 0 0 1 0-3Z'],
        'profile' => ['M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Z', 'M3.75 20.25a8.25 8.25 0 0 1 16.5 0'],
    ];
@endphp

<aside
    class="dashboard-sidebar fixed inset-y-0 left-0 z-40 flex w-72 transform flex-col border-r border-white/10 bg-slate-950 transition-transform duration-300 lg:translate-x-0"
    :class="open ? 'translate-x-0' : '-translate-x-full'"
>
    <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-cyan-400 to-blue-700 text-sm font-black text-white shadow-lg shadow-cyan-950/40">CM</div>
        <div>
            <span class="block text-base font-bold text-white">ClassMaster</span>
            <span class="block text-xs font-medium capitalize text-slate-400">{{ $role }} workspace</span>
        </div>
        <button @click="open = false" class="ml-auto rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden" aria-label="Close navigation">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <nav class="dashboard-nav-scroll flex flex-1 flex-col gap-1 overflow-y-auto px-3 py-4">
        <p class="px-3 pb-2 text-xs font-bold uppercase tracking-[0.22em] text-slate-500">{{ ucfirst($role) }} Menu</p>
        @foreach ($nav as $item)
            @php($isActive = request()->routeIs($item['active']))
            <a href="{{ route($item['route']) }}"
               class="group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold transition
                      {{ $isActive ? 'bg-white/[0.12] text-white shadow-lg shadow-slate-950/30' : 'text-slate-300 hover:bg-white/[0.08] hover:text-white' }}">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border transition
                    {{ $isActive ? 'border-cyan-300/30 bg-cyan-300/[0.15] text-cyan-100 shadow-[0_0_18px_rgba(103,232,249,0.18)]' : 'border-white/10 bg-white/[0.05] text-slate-400 group-hover:border-cyan-200/30 group-hover:text-cyan-100' }}">
                    <svg class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        @foreach ($icons[$item['icon']] ?? $icons['dashboard'] as $path)
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                        @endforeach
                    </svg>
                </span>
                {{ $item['label'] }}
                @if ($isActive)
                    <span class="ml-auto h-6 w-1 rounded-full bg-cyan-300"></span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="m-3 rounded-lg border border-white/10 bg-white/[0.08] p-4 shadow-2xl shadow-slate-950/20">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-200">Today</p>
        <p class="mt-2 text-sm font-medium text-white">Keep records current and your dashboard stays beautifully useful.</p>
    </div>
</aside>

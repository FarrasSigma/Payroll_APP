@extends('layouts.app')

@section('content')

<div class="space-y-6">

    @php
        use Carbon\Carbon;

        $totalEmployee = \App\Models\User::count();

        $present = \App\Models\Attendance::whereDate('date', today())
                    ->where('status', 'Present')
                    ->count();

        $sick = \App\Models\Attendance::whereDate('date', today())
                    ->where('status', 'Sick')
                    ->count();

        $absent = \App\Models\Attendance::whereDate('date', today())
                    ->where('status', 'Absent')
                    ->count();

        $attendances = \App\Models\Attendance::with('user')
                        ->latest()
                        ->get();
    @endphp

    {{-- HEADER --}}
    <div class="flex items-center justify-between flex-wrap gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Attendance Monitor
            </h1>

            <p class="text-slate-400 mt-1 text-sm">
                Monitor kehadiran seluruh employee secara realtime
            </p>
        </div>

        <div class="flex items-center gap-3 flex-wrap">

            <input type="date"
                class="h-12 px-5 rounded-2xl border border-slate-200 text-sm outline-none focus:border-slate-900 transition">

            <button class="h-12 px-6 rounded-2xl bg-slate-900 text-white text-sm hover:scale-[1.03] transition">
                Export Report
            </button>

        </div>

    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

        {{-- TOTAL EMPLOYEE --}}
        <div class="bg-white border border-slate-200 rounded-[28px] p-6 shadow-sm">

            <div class="flex items-center justify-between mb-8">

                <div>
                    <p class="text-slate-400 text-sm">
                        Total Employee
                    </p>

                    <h2 class="text-5xl font-bold text-slate-900 mt-3 mono">
                        {{ $totalEmployee }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center text-xl">
                    👥
                </div>

            </div>

        </div>

        {{-- PRESENT --}}
        <div class="bg-white border border-slate-200 rounded-[28px] p-6 shadow-sm">

            <div class="flex items-center justify-between mb-8">

                <div>
                    <p class="text-slate-400 text-sm">
                        Present
                    </p>

                    <h2 class="text-5xl font-bold text-emerald-600 mt-3 mono">
                        {{ $present }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center text-xl">
                    ✅
                </div>

            </div>

        </div>

        {{-- SICK --}}
        <div class="bg-white border border-slate-200 rounded-[28px] p-6 shadow-sm">

            <div class="flex items-center justify-between mb-8">

                <div>
                    <p class="text-slate-400 text-sm">
                        Sick
                    </p>

                    <h2 class="text-5xl font-bold text-yellow-500 mt-3 mono">
                        {{ $sick }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-yellow-100 flex items-center justify-center text-xl">
                    🤒
                </div>

            </div>

        </div>

        {{-- ABSENT --}}
        <div class="bg-white border border-slate-200 rounded-[28px] p-6 shadow-sm">

            <div class="flex items-center justify-between mb-8">

                <div>
                    <p class="text-slate-400 text-sm">
                        Absent
                    </p>

                    <h2 class="text-5xl font-bold text-red-500 mt-3 mono">
                        {{ $absent }}
                    </h2>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-xl">
                    ❌
                </div>

            </div>

        </div>

    </div>

    {{-- TABLE --}}
    <div class="bg-white border border-slate-200 rounded-[32px] overflow-hidden shadow-sm">

        <div class="p-6 border-b border-slate-100">

            <h2 class="text-xl font-bold text-slate-900">
                Employee Attendance
            </h2>

            <p class="text-sm text-slate-400 mt-1">
                Daily attendance activity
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-8 py-5 text-left text-xs text-slate-400 font-semibold uppercase">
                            Employee
                        </th>

                        <th class="px-8 py-5 text-left text-xs text-slate-400 font-semibold uppercase">
                            Date
                        </th>

                        <th class="px-8 py-5 text-left text-xs text-slate-400 font-semibold uppercase">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($attendances as $attendance)

                    <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                        <td class="px-8 py-6">

                            <div class="flex items-center gap-4">

                                {{-- FOTO PROFIL STAFF (bukan UI Avatar default) --}}
                                @php
                                    // Sesuaikan dengan field foto profile di tabel users Anda
                                    // Misal: photo, avatar, profile_photo, dll
                                    $photoUrl = $attendance->user->photo_url ?? null;
                                    $photoUrl = $photoUrl ?? $attendance->user->avatar ?? null;
                                    $photoUrl = $photoUrl ?? $attendance->user->profile_photo ?? null;
                                    
                                    // Default fallback ke UI Avatars dengan warna netral
                                    $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($attendance->user->name) . '&background=64748b&color=fff&size=48&bold=true';
                                @endphp

                                @if($photoUrl && Str::startsWith($photoUrl, 'http'))
                                    {{-- URL eksternal --}}
                                    <img src="{{ $photoUrl }}"
                                         class="w-12 h-12 rounded-2xl border border-slate-200 object-cover"
                                         onerror="this.src='{{ $defaultAvatar }}'">
                                @elseif($photoUrl && file_exists(public_path('storage/' . $photoUrl)))
                                    {{-- File lokal di storage --}}
                                    <img src="{{ asset('storage/' . $photoUrl) }}"
                                         class="w-12 h-12 rounded-2xl border border-slate-200 object-cover"
                                         onerror="this.src='{{ $defaultAvatar }}'">
                                @else
                                    {{-- Fallback ke UI Avatars --}}
                                    <img src="{{ $defaultAvatar }}"
                                         class="w-12 h-12 rounded-2xl border border-slate-200">
                                @endif

                                <div>

                                    <h3 class="font-semibold text-slate-800">
                                        {{ $attendance->user->name }}
                                    </h3>

                                    <p class="text-sm text-slate-400">
                                        {{ $attendance->user->email }}
                                    </p>

                                </div>

                            </div>

                        </td>

                        <td class="px-8 py-6 text-slate-500 text-sm">
                            {{ Carbon::parse($attendance->date)->format('d M Y') }}
                        </td>

                        {{-- STATUS DENGAN WARNA LENGKAP (TIDAK DIHILANGKAN) --}}
                        <td class="px-8 py-6">

                            @if($attendance->status == 'Present')
                                <span class="px-4 py-2 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-200">
                                    {{ $attendance->status }}
                                </span>
                            @elseif($attendance->status == 'Sick')
                                <span class="px-4 py-2 rounded-full bg-yellow-50 text-yellow-700 text-xs font-semibold border border-yellow-200">
                                    {{ $attendance->status }}
                                </span>
                            @elseif($attendance->status == 'Absent')
                                <span class="px-4 py-2 rounded-full bg-red-50 text-red-700 text-xs font-semibold border border-red-200">
                                    {{ $attendance->status }}
                                </span>
                            @else
                                <span class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 text-xs font-semibold border border-slate-200">
                                    {{ $attendance->status }}
                                </span>
                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="3" class="text-center py-10 text-slate-400">
                            Attendance data not found
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
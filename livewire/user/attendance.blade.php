<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">

<style>
    .att-card {
        background: #fff;
        border: 0.5px solid #e8e8e4;
        border-radius: 12px;
    }
    .field-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 6px;
    }
    .field-input {
        width: 100%;
        box-sizing: border-box;
        background: #f9f9f7;
        border: 0.5px solid #e0e0dc;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13px;
        font-family: 'DM Sans', sans-serif;
        color: #111;
        outline: none; 
        transition: border-color 0.15s, box-shadow 0.15s;
    }
    .field-input:focus {
        border-color: #6358DB;
        box-shadow: 0 0 0 3px rgba(99,88,219,0.1);
    }
    .btn-save {
        width: 100%;
        background: #6358DB;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px;
        font-size: 13px;
        font-weight: 500;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 4px;
        transition: background 0.15s;
    }
    .btn-save:hover { background: #5044cc; }
    .tbl-th {
        padding: 10px 14px;
        text-align: left;
        font-size: 11px;
        font-weight: 600;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #fafaf8;
        border-bottom: 0.5px solid #e8e8e4;
        white-space: nowrap;
    }
    .tbl-td {
        padding: 10px 14px;
        font-size: 13px;
        color: #222;
        border-bottom: 0.5px solid #f0f0ec;
        vertical-align: middle;
        white-space: nowrap;
    }
    tr:last-child .tbl-td { border-bottom: none; }
    tr:hover td { background: #fafaf8; }
    .av {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #EEEDFE;
        color: #534AB7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 600;
        margin-right: 10px;
        vertical-align: middle;
        flex-shrink: 0;
    }
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 500;
        padding: 3px 10px;
        border-radius: 20px;
    }
    .badge-present { background: #EAF3DE; color: #27500A; }
    .badge-absent  { background: #FCEBEB; color: #A32D2D; }
    .badge-sick    { background: #FAEEDA; color: #854F0B; }
    .badge-permit  { background: #E8F0FE; color: #1A4DB0; }
    .dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
    .dot-present { background: #3B6D11; }
    .dot-absent  { background: #A32D2D; }
    .dot-sick    { background: #854F0B; }
    .dot-permit  { background: #1A4DB0; }
    .date-mono { font-family: monospace; font-size: 12px; color: #666; }
    .stat-mini {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .stat-mini-item {
        background: #fff;
        border: 0.5px solid #e8e8e4;
        border-radius: 10px;
        padding: 10px 16px;
        font-size: 12px;
        color: #888;
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        min-width: 110px;
    }
    .stat-mini-val {
        font-family: 'Syne', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #111;
        display: block;
        line-height: 1;
    }
</style>

<div style="font-family: 'DM Sans', sans-serif;">

    {{-- Page header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h2 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;color:#111;margin:0 0 2px;">Kehadiran</h2>
            <p style="font-size:12px;color:#888;margin:0;">Rekap dan kelola data kehadiran karyawan</p>
        </div>
    </div>

    {{-- Session message --}}
    @if (session('message'))
        <div style="display:flex;align-items:center;gap:8px;background:#EAF3DE;border:0.5px solid #97C459;border-radius:8px;padding:10px 14px;font-size:13px;color:#27500A;margin-bottom:16px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Mini stats --}}
    <div class="stat-mini">
        <div class="stat-mini-item">
            <div>
                <span class="stat-mini-val">{{ $attendances->where('status','present')->count() }}</span>
                <span style="margin-top:2px;display:block;">Hadir</span>
            </div>
            <div class="dot dot-present" style="width:8px;height:8px;border-radius:50%;margin-left:auto;"></div>
        </div>
        <div class="stat-mini-item">
            <div>
                <span class="stat-mini-val">{{ $attendances->where('status','absent')->count() }}</span>
                <span style="margin-top:2px;display:block;">Tidak Hadir</span>
            </div>
            <div class="dot dot-absent" style="width:8px;height:8px;border-radius:50%;margin-left:auto;"></div>
        </div>
        <div class="stat-mini-item">
            <div>
                <span class="stat-mini-val">{{ $attendances->where('status','sick')->count() }}</span>
                <span style="margin-top:2px;display:block;">Sakit</span>
            </div>
            <div class="dot dot-sick" style="width:8px;height:8px;border-radius:50%;margin-left:auto;"></div>
        </div>
        <div class="stat-mini-item">
            <div>
                <span class="stat-mini-val">{{ $attendances->where('status','permit')->count() }}</span>
                <span style="margin-top:2px;display:block;">Izin</span>
            </div>
            <div class="dot dot-permit" style="width:8px;height:8px;border-radius:50%;margin-left:auto;"></div>
        </div>
    </div>

    {{-- Two-column layout --}}
    <div style="display:grid;grid-template-columns:260px 1fr;gap:20px;align-items:start;">

        {{-- Form card --}}
        <div class="att-card" style="padding:20px;">
            <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:#111;margin-bottom:16px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6358DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
                Catat Kehadiran
            </div>

            <div style="margin-bottom:14px;">
                <label class="field-label">Status Kehadiran</label>
                <select wire:model.defer="status" class="field-input">
                    <option value="">--- Pilih Status ---</option>
                    <option value="present">✅ Hadir</option>
                    <option value="absent">❌ Tidak Hadir</option>
                    <option value="sick">🤒 Sakit</option>
                    <option value="permit">📋 Izin</option>
                </select>
                @error('status')
                    <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                @enderror
            </div>

            <button type="button" wire:click='save' class="btn-save">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Simpan Kehadiran
            </button>

            {{-- Info box --}}
            <div style="margin-top:16px;background:#f9f9f7;border:0.5px solid #e8e8e4;border-radius:8px;padding:12px;font-size:12px;color:#888;line-height:1.6;">
                <p style="margin:0 0 4px;font-weight:600;color:#555;">Hari ini</p>
                <p style="margin:0;">{{ now()->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>

        {{-- Table card --}}
        <div class="att-card">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:0.5px solid #e8e8e4;flex-wrap:wrap;gap:10px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <span style="font-size:13px;font-weight:600;color:#111;">Rekap Kehadiran</span>
                    <span style="font-size:11px;color:#888;background:#f4f4f0;border-radius:20px;padding:2px 10px;">
                        {{ $attendances->count() }} data
                    </span>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th class="tbl-th" style="width:44px;">#</th>
                            <th class="tbl-th">Nama</th>
                            <th class="tbl-th">Tanggal</th>
                            <th class="tbl-th">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $item)
                            <tr>
                                <td class="tbl-td" style="color:#aaa;font-size:12px;">{{ $loop->iteration }}</td>
                                <td class="tbl-td">
                                    <div style="display:flex;align-items:center;">
                                        <span class="av">{{ strtoupper(substr($item->employee->user->name ?? $item->name ?? 'NA', 0, 2)) }}</span>
                                        {{ $item->employee->user->name ?? $item->name }}
                                    </div>
                                </td>
                                <td class="tbl-td">
                                    <span class="date-mono">{{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }}</span>
                                </td>
                                <td class="tbl-td">
                                    @php
                                        $statusMap = [
                                            'present' => ['label' => 'Hadir',       'class' => 'badge-present', 'dot' => 'dot-present'],
                                            'absent'  => ['label' => 'Tidak Hadir', 'class' => 'badge-absent',  'dot' => 'dot-absent'],
                                            'sick'    => ['label' => 'Sakit',       'class' => 'badge-sick',    'dot' => 'dot-sick'],
                                            'permit'  => ['label' => 'Izin',        'class' => 'badge-permit',  'dot' => 'dot-permit'],
                                        ];
                                        $s = $statusMap[$item->status] ?? ['label' => ucfirst($item->status), 'class' => 'badge-permit', 'dot' => 'dot-permit'];
                                    @endphp
                                    <span class="badge-status {{ $s['class'] }}">
                                        <span class="dot {{ $s['dot'] }}"></span>
                                        {{ $s['label'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center;padding:40px;color:#aaa;font-size:13px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ddd" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="display:block;margin:0 auto 8px;"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    Belum ada data kehadiran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
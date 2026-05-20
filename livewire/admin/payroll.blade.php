<div style="font-family: 'DM Sans', sans-serif;">

    {{-- Page header --}}
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <div>
            <h2 style="font-family: 'Syne', sans-serif; font-size: 18px; font-weight: 700; color: #111; margin: 0 0 2px;">Payroll</h2>
            <p style="font-size: 12px; color: #888; margin: 0;">Kelola data penggajian karyawan</p>
        </div>
        @if ($editCheck)
            <span style="display:inline-flex;align-items:center;gap:4px;background:#EEEDFE;color:#534AB7;font-size:11px;padding:3px 10px;border-radius:20px;font-weight:500;">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Mode Edit
            </span>
        @endif
    </div>

    {{-- Alerts --}}
    @if ($errors->any())
        <div style="display:flex;align-items:flex-start;gap:8px;background:#FCEBEB;border:0.5px solid #F09595;border-radius:8px;padding:10px 14px;font-size:13px;color:#791F1F;margin-bottom:16px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <ul style="margin:0;padding:0;list-style:none;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('message'))
        <div style="display:flex;align-items:center;gap:8px;background:#EAF3DE;border:0.5px solid #97C459;border-radius:8px;padding:10px 14px;font-size:13px;color:#27500A;margin-bottom:16px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            {{ session('message') }}
        </div>
    @endif

    {{-- Form card --}}
    <div style="background:#fff;border:0.5px solid #e8e8e4;border-radius:12px;padding:20px;margin-bottom:20px;">
        <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:#111;margin-bottom:16px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6358DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            {{ $editCheck ? 'Edit Data Payroll' : 'Tambah Payroll' }}
        </div>

        <form wire:submit.prevent='store'>
            @csrf
            {{-- Row 1: Employee + Period --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Employee</label>
                    <select wire:model='employee_id' style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                        <option value="">--- Pilih Employee ---</option>
                        @foreach ($employees as $item)
                            <option value="{{ $item->id }}">{{ $item->user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Period</label>
                    <input type="date" wire:model='period' style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                </div>
            </div>

            {{-- Row 2: Allowance + Deduction --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Allowance</label>
                    <input type="number" wire:model='allowance' placeholder="0" style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Deduction</label>
                    <input type="number" wire:model='deduction' placeholder="0" style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                </div>
            </div>

            @if (!$editCheck)
                <button type="submit" style="max-width:200px;background:#6358DB;color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan
                </button>
            @endif
        </form>

        @if ($editCheck)
            <button wire:click='update({{ $idEdit }})' style="max-width:200px;background:#0f0e17;color:#fff;border:none;border-radius:8px;padding:10px 20px;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:6px;margin-top:4px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                Update Payroll
            </button>
        @endif
    </div>

    {{-- Table card --}}
    <div style="background:#fff;border:0.5px solid #e8e8e4;border-radius:12px;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:0.5px solid #e8e8e4;flex-wrap:wrap;gap:10px;">
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:13px;font-weight:600;color:#111;">Daftar Payroll</span>
                <span style="font-size:11px;color:#888;background:#f4f4f0;border-radius:20px;padding:2px 10px;">
                    {{ $payrolls->count() }} data
                </span>
            </div>
            <div style="display:flex;align-items:center;gap:8px;background:#f4f4f0;border:0.5px solid #e0e0dc;border-radius:8px;padding:7px 12px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#aaa" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" wire:model.live='keyword' placeholder="Cari nama pegawai..." style="background:transparent;border:none;outline:none;font-size:13px;color:#111;width:180px;">
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">#</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">Nama Pegawai</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">Period</th>
                        <th style="padding:10px 14px;text-align:right;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">Gaji Pokok</th>
                        <th style="padding:10px 14px;text-align:right;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">Tunjangan</th>
                        <th style="padding:10px 14px;text-align:right;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">Potongan</th>
                        <th style="padding:10px 14px;text-align:right;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">Gaji Bersih</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;white-space:nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payrolls as $item)
                        <tr>
                            <td style="padding:10px 14px;font-size:12px;color:#aaa;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;">{{ $loop->iteration }}</td>
                            <td style="padding:10px 14px;font-size:13px;color:#222;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;">
                                <div style="display:flex;align-items:center;">
                                    <span style="width:28px;height:28px;border-radius:50%;background:#EEEDFE;color:#534AB7;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:600;margin-right:8px;flex-shrink:0;">{{ strtoupper(substr($item->employee->user->name, 0, 2)) }}</span>
                                    {{ $item->employee->user->name }}
                                </div>
                            </td>
                            <td style="padding:10px 14px;font-size:13px;color:#222;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;">
                                <span style="background:#f4f4f0;color:#555;font-size:11px;padding:3px 8px;border-radius:6px;font-family:monospace;">{{ $item->period }}</span>
                            </td>
                            <td style="padding:10px 14px;font-size:12px;font-family:monospace;color:#222;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;text-align:right;">Rp {{ number_format($item->employee->salary) }}</td>
                            <td style="padding:10px 14px;font-size:12px;font-family:monospace;color:#27500A;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;text-align:right;">+ {{ number_format($item->allowance) }}</td>
                            <td style="padding:10px 14px;font-size:12px;font-family:monospace;color:#A32D2D;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;text-align:right;">- {{ number_format($item->deduction) }}</td>
                            <td style="padding:10px 14px;font-size:13px;color:#222;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;">
                                <span style="font-family:monospace;font-size:12px;font-weight:600;color:#27500A;">Rp {{ number_format($item->net_salary) }}</span>
                            </td>
                            <td style="padding:10px 14px;font-size:13px;color:#222;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;white-space:nowrap;">
                                <div style="display:flex;gap:6px;">
                                    <button style="background:#FCEBEB;color:#A32D2D;border:none;border-radius:6px;padding:5px 10px;font-size:11px;font-weight:500;cursor:pointer;" wire:click='destroy({{ $item->id }})'>Hapus</button>
                                    @if (!$editCheck)
                                        <button wire:click='edit({{ $item->id }})' style="background:#EEEDFE;color:#534AB7;border:none;border-radius:6px;padding:5px 10px;font-size:11px;font-weight:500;cursor:pointer;">Edit</button>
                                    @else
                                        <button wire:click='clear()' style="background:#f4f4f0;color:#555;border:none;border-radius:6px;padding:5px 10px;font-size:11px;font-weight:500;cursor:pointer;">Batal</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:36px;color:#aaa;font-size:13px;">
                                Belum ada data payroll.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
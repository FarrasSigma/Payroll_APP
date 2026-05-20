<div style="font-family: 'DM Sans', sans-serif;">

    {{-- Page header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <div>
            <h2 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;color:#111;margin:0 0 2px;">Pengguna</h2>
            <p style="font-size:12px;color:#888;margin:0;">Kelola akun pengguna sistem</p>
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

    <div style="display:grid;grid-template-columns:300px 1fr;gap:20px;align-items:start;">

        {{-- Form card --}}
        <div style="background:#fff;border:0.5px solid #e8e8e4;border-radius:12px;padding:20px;">
            <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:#111;margin-bottom:16px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6358DB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                {{ $editCheck ? 'Edit Pengguna' : 'Tambah Pengguna' }}
            </div>

            <form wire:submit.prevent='store'>
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Nama</label>
                    <input type="text" wire:model='name' placeholder="Nama lengkap" style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                </div>
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Email</label>
                    <input type="email" wire:model='email' placeholder="email@contoh.com" style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                </div>
                <div style="margin-bottom:14px;">
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Password</label>
                    <input type="password" wire:model='password' placeholder="••••••••" style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                </div>
                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:6px;">Role</label>
                    <select wire:model='role' style="width:100%;box-sizing:border-box;background:#f9f9f7;border:0.5px solid #e0e0dc;border-radius:8px;padding:9px 12px;font-size:13px;color:#111;outline:none;">
                        <option value="">--- Pilih Role ---</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>

                @if (!$editCheck)
                    <button type="submit" style="width:100%;background:#6358DB;color:#fff;border:none;border-radius:8px;padding:10px;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        Simpan
                    </button>
                @endif
            </form>

            @if ($editCheck)
                <button wire:click='update({{ $idEdit }})' style="width:100%;background:#0f0e17;color:#fff;border:none;border-radius:8px;padding:10px;font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;margin-top:4px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                    Update Pengguna
                </button>
            @endif
        </div>

        {{-- Table card --}}
        <div style="background:#fff;border:0.5px solid #e8e8e4;border-radius:12px;">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:0.5px solid #e8e8e4;flex-wrap:wrap;gap:10px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <span style="font-size:13px;font-weight:600;color:#111;">Daftar Pengguna</span>
                    <span style="font-size:11px;color:#888;background:#f4f4f0;border-radius:20px;padding:2px 10px;">{{ $users->count() }} pengguna</span>
                </div>
                <div style="display:flex;align-items:center;gap:8px;background:#f4f4f0;border:0.5px solid #e0e0dc;border-radius:8px;padding:7px 12px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#aaa" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" wire:model.live='keyword' placeholder="Cari nama / email..." style="background:transparent;border:none;outline:none;font-size:13px;color:#111;width:160px;">
                </div>
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;">
                    <thead>
                        <tr>
                            <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;width:44px;">#</th>
                            <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;">Nama</th>
                            <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;">Email</th>
                            <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;width:80px;">Role</th>
                            <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:0.05em;background:#fafaf8;border-bottom:0.5px solid #e8e8e4;width:130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $item)
                            <tr>
                                <td style="padding:10px 14px;font-size:12px;color:#aaa;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;">{{ $loop->iteration }}</td>
                                <td style="padding:10px 14px;font-size:13px;color:#222;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;">
                                    <div style="display:flex;align-items:center;">
                                        <span style="width:30px;height:30px;border-radius:50%;background:#EEEDFE;color:#534AB7;display:inline-flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;margin-right:10px;flex-shrink:0;">{{ strtoupper(substr($item->name, 0, 2)) }}</span>
                                        {{ $item->name }}
                                    </div>
                                </td>
                                <td style="padding:10px 14px;font-size:13px;color:#6358DB;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;">{{ $item->email }}</td>
                                <td style="padding:10px 14px;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;">
                                    <span style="display:inline-block;font-size:11px;font-weight:500;padding:3px 10px;border-radius:20px;{{ $item->role === 'admin' ? 'background:#EEEDFE;color:#534AB7;' : 'background:#f4f4f0;color:#5F5E5A;' }}">
                                        {{ ucfirst($item->role) }}
                                    </span>
                                </td>
                                <td style="padding:10px 14px;border-bottom:0.5px solid #f0f0ec;vertical-align:middle;">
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
                                <td colspan="5" style="text-align:center;padding:40px;color:#aaa;font-size:13px;">Belum ada data pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
<div style="font-family:'DM Sans',sans-serif;background:#f6f7fb;padding:24px;border-radius:24px;">

    {{-- Header --}}
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <h1 style="font-size:28px;font-weight:700;color:#111827;margin:0;font-family:'Syne',sans-serif;">
                Employee Dashboard
            </h1>
            <p style="font-size:14px;color:#6b7280;margin-top:6px;">
                Kelola data pegawai dengan tampilan modern & elegan
            </p>
        </div>

        <div style="background:linear-gradient(135deg,#635BFF,#8B5CF6);padding:14px 20px;border-radius:16px;color:white;box-shadow:0 10px 30px rgba(99,91,255,.2);">
            <div style="font-size:12px;opacity:.8;">Total Pegawai</div>
            <div style="font-size:24px;font-weight:700;">{{ $employees->count() }}</div>
        </div>
    </div>

    {{-- Alert --}}
    @if (session('message'))
        <div style="background:#ECFDF3;border:1px solid #A7F3D0;color:#065F46;padding:14px 18px;border-radius:14px;margin-bottom:20px;font-size:13px;font-weight:500;">
            {{ session('message') }}
        </div>
    @endif

    {{-- Layout --}}
    <div style="display:grid;grid-template-columns:360px 1fr;gap:24px;align-items:start;">

        {{-- FORM --}}
        <div style="background:white;border-radius:24px;padding:24px;border:1px solid #ECECEC;box-shadow:0 10px 35px rgba(0,0,0,.04);">

            <div style="margin-bottom:22px;">
                <div style="display:inline-flex;background:#EEF2FF;color:#4F46E5;padding:6px 12px;border-radius:999px;font-size:12px;font-weight:600;margin-bottom:12px;">
                    {{ $editCheck ? 'Edit Data' : 'Tambah Pegawai' }}
                </div>

                <h2 style="font-size:22px;font-weight:700;color:#111827;margin:0;">
                    {{ $editCheck ? 'Update Employee' : 'Create Employee' }}
                </h2>
            </div>

            <form wire:submit.prevent='store'>

                {{-- User --}}
                <div style="margin-bottom:18px;">
                    <label style="font-size:12px;font-weight:600;color:#6B7280;display:block;margin-bottom:8px;">
                        USER
                    </label>

                    <select wire:model='user_id'
                        style="width:100%;padding:13px 14px;border-radius:14px;border:1px solid #E5E7EB;background:#F9FAFB;font-size:14px;outline:none;">
                        <option value="">Pilih User</option>

                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Position --}}
                <div style="margin-bottom:18px;">
                    <label style="font-size:12px;font-weight:600;color:#6B7280;display:block;margin-bottom:8px;">
                        POSITION
                    </label>

                    <select wire:model='position_id'
                        style="width:100%;padding:13px 14px;border-radius:14px;border:1px solid #E5E7EB;background:#F9FAFB;font-size:14px;outline:none;">
                        <option value="">Pilih Posisi</option>

                        @foreach ($positions as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Salary --}}
                <div style="margin-bottom:24px;">
                    <label style="font-size:12px;font-weight:600;color:#6B7280;display:block;margin-bottom:8px;">
                        SALARY
                    </label>

                    <input type="number"
                        wire:model='salary'
                        placeholder="Contoh: 8000000"
                        style="width:100%;padding:13px 14px;border-radius:14px;border:1px solid #E5E7EB;background:#F9FAFB;font-size:14px;outline:none;">
                </div>

                {{-- BUTTON --}}
                @if (!$editCheck)
                    <button type="submit"
                        style="width:100%;background:linear-gradient(135deg,#635BFF,#8B5CF6);color:white;border:none;padding:14px;border-radius:16px;font-size:14px;font-weight:600;cursor:pointer;box-shadow:0 10px 25px rgba(99,91,255,.25);transition:.3s;">
                        + Tambah Pegawai
                    </button>
                @endif

            </form>

            @if ($editCheck)
                <div style="display:flex;gap:10px;margin-top:8px;">

                    <button wire:click='update({{ $idEdit }})'
                        style="flex:1;background:#111827;color:white;border:none;padding:14px;border-radius:16px;font-size:14px;font-weight:600;cursor:pointer;">
                        Update
                    </button>

                    <button wire:click='clear()'
                        style="background:#F3F4F6;color:#374151;border:none;padding:14px 18px;border-radius:16px;font-size:14px;font-weight:600;cursor:pointer;">
                        Cancel
                    </button>

                </div>
            @endif

        </div>

        {{-- TABLE --}}
        <div style="background:white;border-radius:24px;border:1px solid #ECECEC;overflow:hidden;box-shadow:0 10px 35px rgba(0,0,0,.04);">

            {{-- Top --}}
            <div style="padding:22px 24px;border-bottom:1px solid #F1F1F1;display:flex;justify-content:space-between;align-items:center;">
                <div>
                    <h3 style="margin:0;font-size:18px;font-weight:700;color:#111827;">
                        Employee List
                    </h3>

                    <p style="margin-top:4px;font-size:13px;color:#9CA3AF;">
                        Semua data pegawai perusahaan
                    </p>
                </div>

                <div style="background:#EEF2FF;color:#4F46E5;padding:8px 14px;border-radius:999px;font-size:12px;font-weight:700;">
                    {{ $employees->count() }} Data
                </div>
            </div>

            {{-- Table --}}
            <div style="overflow-x:auto;">

                <table style="width:100%;border-collapse:collapse;">

                    <thead style="background:#F9FAFB;">
                        <tr>

                            <th style="padding:16px;text-align:left;font-size:12px;color:#9CA3AF;">
                                #
                            </th>

                            <th style="padding:16px;text-align:left;font-size:12px;color:#9CA3AF;">
                                Employee
                            </th>

                            <th style="padding:16px;text-align:left;font-size:12px;color:#9CA3AF;">
                                Position
                            </th>

                            <th style="padding:16px;text-align:left;font-size:12px;color:#9CA3AF;">
                                Salary
                            </th>

                            <th style="padding:16px;text-align:left;font-size:12px;color:#9CA3AF;">
                                Action
                            </th>

                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($employees as $item)

                            <tr style="border-top:1px solid #F3F4F6;transition:.2s;">

                                <td style="padding:18px 16px;font-size:13px;color:#9CA3AF;">
                                    {{ $loop->iteration }}
                                </td>

                                <td style="padding:18px 16px;">

                                    <div style="display:flex;align-items:center;gap:12px;">

                                        <div style="width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,#635BFF,#8B5CF6);display:flex;align-items:center;justify-content:center;color:white;font-size:13px;font-weight:700;">
                                            {{ strtoupper(substr($item->user->name,0,1)) }}
                                        </div>

                                        <div>
                                            <div style="font-size:14px;font-weight:600;color:#111827;">
                                                {{ $item->user->name }}
                                            </div>

                                            <div style="font-size:12px;color:#9CA3AF;">
                                                Employee
                                            </div>
                                        </div>

                                    </div>

                                </td>

                                <td style="padding:18px 16px;">
                                    <span style="background:#F3F4F6;padding:7px 12px;border-radius:999px;font-size:12px;color:#374151;font-weight:600;">
                                        {{ $item->position->name }}
                                    </span>
                                </td>

                                <td style="padding:18px 16px;font-size:14px;font-weight:700;color:#111827;">
                                    Rp {{ number_format($item->salary) }}
                                </td>

                                <td style="padding:18px 16px;">

                                    <div style="display:flex;gap:10px;">

                                        <button wire:click='edit({{ $item->id }})'
                                            style="background:#EEF2FF;color:#4F46E5;border:none;padding:9px 14px;border-radius:12px;font-size:12px;font-weight:600;cursor:pointer;">
                                            Edit
                                        </button>

                                        <button wire:click='destroy({{ $item->id }})'
                                            style="background:#FEF2F2;color:#DC2626;border:none;padding:9px 14px;border-radius:12px;font-size:12px;font-weight:600;cursor:pointer;">
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" style="padding:60px;text-align:center;color:#9CA3AF;font-size:14px;">
                                    Belum ada data pegawai.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
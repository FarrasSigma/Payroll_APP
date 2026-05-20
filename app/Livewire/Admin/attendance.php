<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Attendance as AttendanceModel;
use App\Models\Employee;

class Attendance extends Component
{
    use WithPagination;

    public $filterBulan = '';
    public $filterTahun = '';
    public $filterStatus = '';
    public $search = '';

    public $attendanceId;
    public $employee_id;
    public $tanggal;
    public $jam_masuk;
    public $jam_keluar;
    public $status = 'hadir';
    public $keterangan;
    public $isEditing = false;

    protected $rules = [
        'employee_id' => 'required|exists:employees,id',
        'tanggal'     => 'required|date',
        'jam_masuk'   => 'nullable|date_format:H:i',
        'jam_keluar'  => 'nullable|date_format:H:i',
        'status'      => 'required|in:hadir,izin,sakit,alpha',
        'keterangan'  => 'nullable|string|max:255',
    ];

    public function updatedFilterBulan()  { $this->resetPage(); }
    public function updatedFilterTahun()  { $this->resetPage(); }
    public function updatedFilterStatus() { $this->resetPage(); }
    public function updatedSearch()       { $this->resetPage(); }

    public function save()
    {
        $this->validate();
        AttendanceModel::updateOrCreate(
            ['id' => $this->attendanceId],
            [
                'employee_id' => $this->employee_id,
                'tanggal'     => $this->tanggal,
                'jam_masuk'   => $this->jam_masuk,
                'jam_keluar'  => $this->jam_keluar,
                'status'      => $this->status,
                'keterangan'  => $this->keterangan,
            ]
        );
        session()->flash('message', $this->isEditing ? 'Data berhasil diperbarui.' : 'Data berhasil ditambahkan.');
        $this->resetForm();
    }

    public function edit($id)
    {
        $att = AttendanceModel::findOrFail($id);
        $this->attendanceId = $att->id;
        $this->employee_id  = $att->employee_id;
        $this->tanggal      = $att->tanggal;
        $this->jam_masuk    = $att->jam_masuk;
        $this->jam_keluar   = $att->jam_keluar;
        $this->status       = $att->status;
        $this->keterangan   = $att->keterangan;
        $this->isEditing    = true;
    }

    public function delete($id)
    {
        AttendanceModel::findOrFail($id)->delete();
        session()->flash('message', 'Data berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->attendanceId = null;
        $this->employee_id  = null;
        $this->tanggal      = null;
        $this->jam_masuk    = null;
        $this->jam_keluar   = null;
        $this->status       = 'hadir';
        $this->keterangan   = null;
        $this->isEditing    = false;
        $this->resetValidation();
    }

    public function render()
    {
        $attendances = AttendanceModel::with('employee')
            ->when($this->search, fn($q) =>
                $q->whereHas('employee', fn($eq) =>
                    $eq->where('name', 'like', '%' . $this->search . '%')
                )
            )
            ->when($this->filterBulan, fn($q) => $q->whereMonth('tanggal', $this->filterBulan))
            ->when($this->filterTahun, fn($q) => $q->whereYear('tanggal', $this->filterTahun))
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        $employees = Employee::orderBy('name')->get();

        return view('livewire.admin.attendance', compact('attendances', 'employees'));
    }
}
<?php

namespace App\Livewire\User;

use App\Models\Attendance as ModelsAttendance;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Attendance extends Component
{
    public $status;

    public function render()
    {
        $attendances = ModelsAttendance::with('user')
            ->where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();

        return view('livewire.user.attendance', compact('attendances'));
    }

    public function save()
    {
        $this->validate([
            'status' => 'required'
        ]);

        ModelsAttendance::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'date' => now()->toDateString(),
            ],
            [
                'status' => $this->status,
            ]
        );

        $this->status = null;
        session()->flash('message', 'Kehadiran berhasil disimpan.');
    }
}

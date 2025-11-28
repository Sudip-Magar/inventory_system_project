<?php

namespace App\Livewire\User;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Dashboard')]
class Dashboard extends Component
{
    public function mount(){
        if(!Auth::guard('web')->check()){
            session()->flash('error', 'Unauthorized access. Please login to access Dashboard page');
            return redirect()->route('login');
        }
    }
    public function render()
    {
        return view('livewire.user.dashboard');
    }
}

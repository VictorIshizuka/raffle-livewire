<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class RaffleApplication extends Component
{

    public ?string $email = 'Victor';

    public bool $success = false;

    public function save(){
        dd($this->email);
    }

    public function render(): View
    {
        return view('livewire.raffle-application');
    }
}

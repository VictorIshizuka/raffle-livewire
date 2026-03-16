<?php

namespace App\Livewire\Raffle;

use App\Models\Raffle;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Table extends Component
{

    #[Computed]
    public function records()
    {
        return Raffle::query()->paginate();
    }

    public function render()
    {
        return view('livewire.raffle.table');
    }
}

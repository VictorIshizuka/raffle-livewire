<?php

namespace App\Livewire;

use App\Models\Applicant;
use App\Models\Raffle;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RaffleApplication extends Component
{

    // #[Validate(['required', 'email', 'unique:applicants,email'])]

    public ?Raffle $raffle = null;
    public ?string $email = null;
    public bool $success = false;

    public function mount(){
        $this->raffle = Raffle::inRandomOrder()->first();
    }

    public function rules()
    {
        return [
            'email' => [
                'required',
                'email',
                Rule::unique('applicants', 'email')->where('raffle_id', $this->raffle->id)
            ],
        ];
    }

    public function save()
    {

        $this->validate();

        Applicant::create([
            'raffle_id' => $this->raffle->id,
            'email' => $this->email
        ]);

        $this->success = true;
    }

    public function render(): View
    {
        return view('livewire.raffle-application');
    }
}

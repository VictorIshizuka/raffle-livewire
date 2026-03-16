<div>
    <h1 class="text-2xl font-bold mb-4">Raffle Application :: {{ $raffle->name }}</h1>
    @if ($success)
        <div class="flex flex-col items-center justify-center p-4 bg-green-100 border border-green-400 rounded">
            <h1 class="text-2xl font-bold">Thank you for your submission!</h1>
            <p class="mt-2">We will contact you soon.</p>
        </div>
    @else
        <form wire:submit="save">
            <x-ui.input label="Enter your email" name="email" wire:model="email" />
            <x-ui.button type="submit" class="mt-4">Submit</x-ui.button>
        </form>
    @endif
    <br>

    <div>
        <h3 class="text-lg font-medium text-gray-800 mb-4">Participants</h3>
        <ul class="divide-y divide-gray-100">

            @foreach ($this->participants as $participant)
                <li class="py-2 px-2 hover:bg-gray-50">{{ $participant }}</li>
            @endforeach
        </ul>
    </div>
</div>



{{--
wire:model.live  -- a cada tecla digitada
wire:model.blur  -- quando sai do campo
wire:model.live.debounce -- atualiza a cada  tempo definido 1s ou mais
wire:model.defer

os payloads contem = snapshot, updates, calls

Área	Antes	Agora
Events	emit()	dispatch()
Listeners	$listeners	#[On]
Validation	$rules	#[Rule]
Model binding	wire:model	wire:model.live
Redirect	redirect()	$this->redirect()
Routes	controller	Livewire page
Computed	manual	#[Computed]
Layout	Blade	#[Layout]

--}}

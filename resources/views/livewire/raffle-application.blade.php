<div>
    <form wire:submit="save">
        <x-ui.input label="Enter your email" name="email" wire:model="email"/>
        <x-ui.button type="submit" class="mt-4">Submit</x-ui.button>
        {{ $email }}
    </form>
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

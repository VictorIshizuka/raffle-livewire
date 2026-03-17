<div>

    @if ($modal)
        <x-ui.modal title="Deleting Raffle #{{ $id }}">

            <p class="text-red-500 mb-4"> Are you sure you want to delete this raffle? This action cannot be undone</p>
            <div class="flex items-center justify-between">
                <x-ui.button class="bg-gray-300" type="button" wire:click="$set('modal', false)">
                    No, Thank you!
                </x-ui.button>
                <x-ui.button type="button" wire:click="handle" wire:loading.attr="disabled" wire:target="handle">
                    Yes, Please!!
                </x-ui.button>

            </div>
        </x-ui.modal>
    @endif

</div>

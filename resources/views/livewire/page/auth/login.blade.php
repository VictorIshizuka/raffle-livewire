<x-ui.card class="mt-20">
    <h1 class="text-2xl font-bold mb-4">Login</h1>
    <form wire:submit.prevent="handle" class="space-y-4">
        <x-ui.input label="Email" name="email" wire:model="email" type="email"/>
        <x-ui.input label="Password" name="password" wire:model="password" type="password"/>
        <x-ui.button type="submit" class="">Login</x-ui.button>
    </form>
    {{-- Success is as dangerous as failure. --}}
</x-ui.card>

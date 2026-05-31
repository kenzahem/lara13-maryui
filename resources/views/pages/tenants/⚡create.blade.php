<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use Mary\Traits\Toast;
use App\Models\Tenants;

new class extends Component
{

    use Toast;

    #[Validate('required')]
    public $firstname = '';

    #[Validate('required')]
    public $middlename = '';

    #[Validate('required')]
    public $lastname = '';


    public function create(){

        $validated = $this->validate();

        Tenants::create($validated);

        $this->success('Created!');
        $this->reset();
        return redirect()->back();
    }



};
?>

<div>
    <x-form wire:submit="create">
        <x-input label="First Name" wire:model="firstname" />
        <x-input label="Middle Name" wire:model="middlename" />
        <x-input label="Last Name" wire:model="lastname" />

        <x-slot:actions>
            <x-button label="Submit" class="btn-primary" type="submit" spinner="save2" />
        </x-slot:actions>
    </x-form>
</div>

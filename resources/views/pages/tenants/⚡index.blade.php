<?php

use Livewire\Component;

new class extends Component
{
    public function tenants(){
        //
    }
};
?>

<div>
    <x-header title="Tenants List" separator>
        <x-slot:actions>
            <x-button link="/tenants/create" icon="o-plus" class="btn-primary">
                Create Tenant
            </x-button>
        </x-slot:actions>
    </x-header>
    @php
        $tenants = App\Models\Tenants::all();

        $headers = [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'firstname', 'label' => 'First Name'],
            ['key' => 'middlename', 'label' => 'Middle Name'],
            ['key' => 'lastname', 'label' => 'Last Name']
        ];
    @endphp
    <x-table :headers="$headers" :rows="$tenants" striped>
        @scope('actions', $tenants)
            <x-button icon="o-trash" wire:click="delete({{ $tenants->id }})" spinner class="btn-sm" />
        @endscope
    </x-table>
</div>

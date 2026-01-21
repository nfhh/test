<?php

use Livewire\Component;
use Livewire\Attributes\Validate;

new class extends Component
{
    #[Validate('required')]
    public string $name = '';

    #[Validate('required')]
    public string $password = '';

    public function save()
    {
        $this->validate();

//        $user = User::factory()->create();

//        auth()->login($user);
//        request()->session()->regenerate();

        return redirect()->intended();
    }

    public function render()
    {
        return $this->view()
            ->layout('layouts::admin.app')
            ->title('后台登录');
    }
};
?>

<div class="mt-20 md:w-96 mx-auto">
    <x-flow-brand class="!-ms-2" />

    <x-form wire:submit="login" class="mt-8">
        <x-input label="账号" wire:model="name" icon="o-envelope" />
        <x-input label="密码" wire:model="password" type="password" icon="o-key" />

        <x-slot:actions>
            <x-button label="登录" type="submit" icon="o-paper-airplane" class="btn-primary" spinner="login" />
        </x-slot:actions>
    </x-form>
</div>

<?php

namespace App\Livewire\ApiTokens;

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Akses REST API')]
class Index extends Component
{
    public string $tokenName = 'POS / Integrasi Brewora';

    public ?string $plainTextToken = null;

    public function createToken(): void
    {
        $validated = $this->validate(
            [
                'tokenName' => ['required', 'string', 'max:80'],
            ],
            [
                'tokenName.required' => 'Nama token wajib diisi.',
                'tokenName.max' => 'Nama token maksimal 80 karakter.',
            ]
        );

        $token = auth()->user()->createToken($validated['tokenName']);
        $this->plainTextToken = $token->plainTextToken;
        $this->tokenName = '';

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Token Sanctum API berhasil dibuat.',
        ]);
    }

    public function revokeToken(int $id): void
    {
        auth()->user()->tokens()->where('id', $id)->delete();

        $this->dispatch('toast', [
            'type' => 'info',
            'message' => 'Token API berhasil dicabut.',
        ]);
    }

    public function render(): View
    {
        return view('livewire.api-tokens.index', [
            'tokens' => auth()->user()->tokens()->latest()->get(),
        ])->layoutData([
            'heading' => 'Akses REST API (Sanctum)',
            'subheading' => 'Buat dan kelola Bearer Token untuk mengakses endpoint REST API Menu dan Bahan Baku.',
        ]);
    }
}

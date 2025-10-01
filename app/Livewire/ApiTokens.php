<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Rule;
use App\Http\Controllers\ApiTokenController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ApiTokens extends Component
{
    #[Rule('required|string|max:255')]
    public string $tokenName = '';

    public array $abilities = ['*'];
    public ?string $expiresAt = null;
    public array $availableAbilities = [
        'read' => 'Read access',
        'write' => 'Write access',
        'delete' => 'Delete access',
        '*' => 'Full access'
    ];

            public function createToken()
    {
        $this->validate();

        $controller = new ApiTokenController();
        $request = new Request([
            'name' => $this->tokenName,
            'abilities' => $this->abilities,
            'expires_at' => $this->expiresAt ? \Carbon\Carbon::parse($this->expiresAt)->toISOString() : null,
        ]);
        $request->setUserResolver(fn() => Auth::user());

        $response = $controller->store($request);
        $data = json_decode($response->getContent(), true);

        if ($response->getStatusCode() === 201) {
            session()->flash('new_token', $data['token']['token']);
            session()->flash('token_name', $data['token']['name']);

            $this->reset(['tokenName', 'abilities', 'expiresAt']);
            $this->dispatch('token-created');
        } else {
            session()->flash('error', 'Failed to create token');
        }
    }

    public function deleteToken($tokenId)
    {
        $controller = new ApiTokenController();
        $request = new Request();
        $request->setUserResolver(fn() => Auth::user());

        $response = $controller->destroy($request, $tokenId);
        $data = json_decode($response->getContent(), true);

        if ($response->getStatusCode() === 200) {
            session()->flash('message', 'Token deleted successfully');
            $this->dispatch('token-deleted');
        } else {
            session()->flash('error', 'Failed to delete token');
        }
    }

    public function render()
    {
        $controller = new ApiTokenController();
        $request = new Request();
        $request->setUserResolver(fn() => Auth::user());

        $response = $controller->index($request);
        $data = json_decode($response->getContent(), true);

        return view('livewire.api-tokens', [
            'tokens' => $data['tokens'] ?? []
        ]);
    }
}

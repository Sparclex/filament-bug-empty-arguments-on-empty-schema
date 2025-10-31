<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Contracts\View\View;
use Livewire\Component;

final class Bug extends Component implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;

    public User $user;

    public function mount(): void
    {
        $this->user = User::first();
    }

    public function render(): View
    {
        return view('livewire.bug');
    }

    public function bugAction(): Action
    {
        return Action::make('foo')
            ->record(fn (array $arguments): never => dd($arguments))
            ->schema(fn(array $arguments): never => dd($arguments))
            ->modalHeading(fn (?User $user) => 'foo')
            ->action(fn (?User $user) => dd($user));
    }
}

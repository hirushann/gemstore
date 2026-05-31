<?php

namespace App\Livewire\Admin\Currencies;

use App\Models\Currency;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class CurrencyManager extends Component
{
    public bool $showModal = false;
    public bool $isEditing = false;
    public ?int $editingId = null;

    public string $code          = '';
    public string $name          = '';
    public string $symbol        = '';
    public string $exchange_rate = '1.000000';
    public bool   $is_default    = false;
    public bool   $is_active     = true;

    public function openCreate(): void { $this->resetForm(); $this->showModal = true; }

    public function openEdit(int $id): void
    {
        $c = Currency::findOrFail($id);
        $this->editingId     = $id;
        $this->isEditing     = true;
        $this->code          = $c->code;
        $this->name          = $c->name;
        $this->symbol        = $c->symbol;
        $this->exchange_rate = (string) $c->exchange_rate;
        $this->is_default    = (bool) $c->is_default;
        $this->is_active     = (bool) $c->is_active;
        $this->showModal     = true;
    }

    public function closeModal(): void { $this->showModal = false; $this->resetForm(); }

    public function save(): void
    {
        $this->validate([
            'code'          => 'required|string|max:3|regex:/^[A-Z]+$/',
            'name'          => 'required|string|max:100',
            'symbol'        => 'required|string|max:10',
            'exchange_rate' => 'required|numeric|gt:0',
        ]);

        $data = [
            'code'          => strtoupper($this->code),
            'name'          => $this->name,
            'symbol'        => $this->symbol,
            'exchange_rate' => $this->exchange_rate,
            'is_default'    => $this->is_default,
            'is_active'     => $this->is_active,
        ];

        if ($this->is_default) {
            // Ensure only one default at a time
            Currency::where('is_default', true)
                ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
                ->update(['is_default' => false]);
        }

        if ($this->isEditing) {
            Currency::find($this->editingId)->update($data);
            $msg = 'Currency updated.';
        } else {
            Currency::create($data);
            $msg = 'Currency created.';
        }

        $this->closeModal();
        $this->js("Flux.toast('" . addslashes($msg) . "')");
    }

    public function toggleActive(int $id): void
    {
        $c = Currency::findOrFail($id);

        // Prevent disabling the default currency
        if ($c->is_default && $c->is_active) {
            $this->js("Flux.toast('Cannot disable the default currency.', {variant: 'danger'})");
            return;
        }

        $c->update(['is_active' => ! $c->is_active]);
        $this->js("Flux.toast('" . addslashes($c->code) . " " . ($c->fresh()->is_active ? 'activated' : 'deactivated') . ".')");
    }

    public function setDefault(int $id): void
    {
        Currency::where('is_default', true)->update(['is_default' => false]);
        Currency::find($id)->update(['is_default' => true, 'is_active' => true]);
        $this->js("Flux.toast('Default currency updated.')");
    }

    public function deleteCurrency(int $id): void
    {
        $c = Currency::findOrFail($id);

        if ($c->is_default) {
            $this->js("Flux.toast('Cannot delete the default currency.', {variant: 'danger'})");
            return;
        }

        $c->delete();
        $this->js("Flux.toast('Currency deleted.')");
    }

    private function resetForm(): void
    {
        $this->editingId = null; $this->isEditing = false;
        $this->code = ''; $this->name = ''; $this->symbol = '';
        $this->exchange_rate = '1.000000';
        $this->is_default = false; $this->is_active = true;
        $this->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.admin.currencies.currency-manager', [
            'currencies' => Currency::orderByDesc('is_default')->orderBy('code')->get(),
        ]);
    }
}

<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component {

    public int $page = 1;

    public function loadMore(): void
    {
        $this->page++;
    }

    #[\Livewire\Attributes\Computed]
    public function getContacts(): Collection
    {
        return User::query()
            ->forPage($this->page, 8)
            ->get()
            ->sortBy('order');
    }
};
?>

<div class="max-w-5xl mx-auto py-10">

    <!-- Contacts overview -->
    <x-contact.overview/>

    <!-- Contacts -->
    <div class="my-10">
        <h1 class="text-2xl font-bold text-white dark:text-neutral-200">
            Contacts
        </h1>
    </div>

    <div x-ref="loadMore" wire:click="loadMore()" wire:island.append="contacts"></div>

    <div>
        @island(name: 'contacts')
        <!-- Contact list -->
        <x-contact.list/>
        @endisland
    </div>

    <div x-intersect="$refs.loadMore.click()"></div>

</div>

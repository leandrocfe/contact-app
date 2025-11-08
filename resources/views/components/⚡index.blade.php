<?php

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component {

    #[\Livewire\Attributes\Computed]
    public function getContacts(): Collection
    {
        return \App\Models\User::get()
            ->sortBy('order');
    }

    public function sortItem(\App\Models\User $user, int $position)
    {
        $oldPosition = $user->order;
        $newPosition = $position + 1;

        // update new position
        $user->update(['order' => $newPosition]);

        // other items
        $query = \App\Models\User::query()
            ->where('id', '!=', $user->id);

        when($newPosition < $oldPosition,

            // moving up
            fn() => $query
                ->whereBetween('order', [$newPosition, $oldPosition - 1])
                ->increment('order'),

            // moving down
            fn() => $query
                ->whereBetween('order', [$oldPosition + 1, $newPosition])
                ->decrement('order')
        );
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

    @island(name: 'contacts')
    <!-- Contact list -->
    <x-contact.list/>
    @endisland

</div>

<!-- Grid -->
<div wire:sort="sortItem" class="grid grid-cols-1 md:grid-cols-2 gap-2 md:gap-4 mt-10">

    @foreach($this->getContacts() as $item)
        <x-contact.card :item="$item" />
    @endforeach

</div>
<!-- End Grid -->

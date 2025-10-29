@props(['item'])
<!-- Card -->
<a href="#" class="p-4 flex gap-x-3 bg-white rounded-xl border border-gray-200 dark:border-neutral-700 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 dark:bg-neutral-900 dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" href="../../pro/workspace/talent-details.html">
    <div class="shrink-0">
        <div class="relative shrink-0">
            <img class="shrink-0 size-12 rounded-xl" src="{{ $item->avatar_url }}" alt="Avatar">

            @if($item->pro)
                <div class="absolute -bottom-2 inset-x-0 text-center">
                    <span class="py-px px-1.5 inline-flex items-center gap-x-1 text-[11px] font-medium uppercase rounded-md bg-linear-to-tr from-lime-500 to-teal-500 text-white">Pro</span>
                </div>
            @endif

        </div>
    </div>

    <div class="grow">
        <h2 class="font-medium text-gray-800 dark:text-neutral-300">
            <span class="font-bold text-lime-600 dark:text-lime-400">
                #{{ $item->order }}
            </span>

            {{ $item->name }}
        </h2>

        <h3 class="font-light text-gray-700 dark:text-neutral-400 text-sm">
            {{ $item->role }}
        </h3>

        <ul class="text-sm text-gray-500 dark:text-neutral-500">
            <li class="inline-block relative pe-3 last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-1 before:-translate-y-1/2 before:w-px before:h-2.5 before:bg-gray-400 before:rounded-full dark:before:bg-neutral-600">
                {{ $item->phone }}
            </li>
            <li class="inline-block relative pe-3 last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-1 before:-translate-y-1/2 before:w-px before:h-2.5 before:bg-gray-400 before:rounded-full dark:before:bg-neutral-600">
                {{ $item->email }}
            </li>
        </ul>
    </div>
</a>
<!-- End Card -->

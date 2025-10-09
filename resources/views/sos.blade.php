<x-layout title="SOS" hideHeader="true">
    <div class="flex flex-col items-center pt-16 h-full flex-1 bg-orange-500">
        <h1 class="text-center text-white font-caveat text-6xl">Bel iemand</h1>
        <ul class="w-full px-4 mt-6 flex flex-col gap-4 justify-center">
            @foreach ($contacts as $contact)
                <li class="flex items-center justify-center gap-2">
                    <x-icons.phone />
                    <p class="text-white font-caveat text-4xl">{{ $contact->name }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</x-layout>
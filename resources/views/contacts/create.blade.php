<x-layout title="Create Contact">
    <div class="flex flex-col items-center w-full h-full flex-1 px-4">
        @if ($errors->any())
            <div class="bg-red-500 text-white rounded-md p-2 w-full my-8">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form class="flex flex-col gap-4 w-full" action="{{ route('contacts.store') }}" method="post">
            @csrf
            
            <div class="flex-1 h-full flex flex-col gap-4">
                <x-input.text name="name" placeholder="Naam" label="Naam" />
                <x-input.text name="phone" placeholder="Telefoonnummer" label="Telefoonnummer" />
            </div>

            <button class="bg-red-500 text-white rounded-md p-2 mt-8" type="submit">Maak contact</button>
        </form>
    </div>
</x-layout>
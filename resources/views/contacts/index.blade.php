<x-layout title="Contacten">
    
    <div @class(['flex flex-col items-center h-full flex-1 relative', 'justify-center' => $contacts->isEmpty()])>
        @if ($contacts->isEmpty())
            <div class="font-caveat! text-3xl text-red-500 text-center">
                Voeg je eerste <br />
                contact toe
            </div>

            <div class="absolute bottom-16 right-6">
                <x-svg.contacts-arrow />
            </div>

        @else
            <div class="w-full flex justify-start px-4 mb-4">
                <p class="font-inter text-gray-600 font-bold">
                    SOS*
                </p>
            </div>
            <ul class="flex flex-col gap-4 w-full px-4">
                @foreach ($contacts as $contact)
                    <li class="w-full flex justify-between items-center gap-2 text-red-500">
                        <div class="flex items-center gap-4">
                            <x-input.toggle name="setting" aria-label="Use setting" />
                            <h1 class="font-caveat text-5xl">{{ $contact->name }}</h1>
                        </div>

                        <form action="{{ route('contacts.destroy', $contact) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit">
                                <x-icons.delete />
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <div class="w-full flex justify-start px-4 mt-4">
                <p class="font-inter text-gray-600 font-bold">
                    * Dit zijn de contacten waarmee je locatie gedeelt worden en SMS toegezonden worden.
                </p>
            </div>
        @endif

        <div class="absolute bottom-4 right-4">
            <a href="{{ route('contacts.create') }}">
                <x-icons.plus />
            </a>
        </div>
    </div>
</x-layout>
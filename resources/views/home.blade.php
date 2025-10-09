<x-layout title="Home">
    <div class="flex flex-col items-center justify-center h-full flex-1">

        <a href="{{ route('alarm') }}" class="sos-button shadow-md text-[96px] leading-[100px] font-extrabold font-inter text-white bg-red-500 px-4 py-2 rounded-lg">
            SOS
        </a>

        <a href="{{ route('call-someone') }}" class="font-caveat! mt-16 text-3xl text-red-500">
            Of bel iemand
        </a>
    </div>
</x-layout>

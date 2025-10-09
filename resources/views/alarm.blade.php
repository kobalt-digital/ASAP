<x-layout title="Alarm">
    <div class="flex flex-col items-center justify-center h-full flex-1 bg-red-500 px-10">
        <div class="text-5xl text-white">
            SOS
        </div>
        <div>
            <h1 class="font-caveat! mb-10 text-orange-500">
                Status actief...
            </h1>
        </div>
        <table>
            <tr>
                <td>
                    <x-icons.checkmark class="w-32 h-32 mb-8"/>
                </td>
                <td class="pl-4 font-caveat! text-white text-3xl">
                    Alarm staat aan!
                </td>
            </tr>
            <tr>
                <td>
                    <x-icons.checkmark class="w-32 h-32 mb-8"/>
                </td>
                <td class="pl-4 font-caveat! text-white text-3xl">
                    Opnames gemaakt!
                </td>
            </tr>
            <tr>
                <td>
                    <x-icons.checkmark class="w-32 h-32 mb-8"/>
                </td>
                <td class="pl-4 font-caveat! text-white text-3xl">
                    Locatie gedeeld!
                </td>
            </tr>
            <tr>
                <td>
                    <x-icons.checkmark class="w-32 h-32 mb-8"/>
                </td>
                <td class="pl-4 font-caveat! text-white text-3xl">
                    SMS verstuurd!
                </td>
            </tr>
        </table>
        <div class="absolute bottom-30">
            <x-icons.fingerprint class="w-32 h-32"/>
        </div>
    </div>
</x-layout>

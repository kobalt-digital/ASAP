<x-layout title="Instellingen">
    <div class="flex flex-col items-center justify-center h-full flex-1">
        <form action="{{route('settings.save')}}" method="POST">
            @csrf
            <div class="flex flex-col gap-4 px-4">
                @foreach($settings as $setting)
                    @php /** @var \App\Models\Setting $setting */ @endphp
                    <label name="{{$setting->name}}" class="bg-white rounded p-4">
                        <div class="flex justify-between items-center">
                            <span class="font-caveat text-3xl text-red-500">{{$setting->label}}</span>

                            <div class="group relative inline-flex w-11 shrink-0 rounded-full bg-pink-500 p-0.5 inset-ring inset-ring-gray-900/5 outline-offset-2 outline-red-500 transition-colors duration-200 ease-in-out has-checked:bg-red-500 has-focus-visible:outline-2">
                                <span class="size-5 rounded-full bg-white shadow-xs ring-1 ring-gray-900/5 transition-transform duration-200 ease-in-out group-has-checked:translate-x-5"></span>
                                <input type="checkbox" name="{{$setting->name}}" @checked($setting->value) aria-label="Use setting" class="absolute inset-0 appearance-none focus:outline-hidden" />
                            </div>
                        </div>

                        <div class="font-inter text-gray-600">{{$setting->description}}</div>
                    </label>
                @endforeach
            </div>
            <div class="w-full flex justify-start px-4 mt-4">
                <button type="submit" class="bg-red-500 w-full text-white rounded-md p-2 mt-8">{{__('Opslaan')}}</button>
            </div>
        </form>
    </div>
</x-layout>

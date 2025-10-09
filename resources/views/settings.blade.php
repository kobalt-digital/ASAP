<x-layout title="Home">
    <div class="flex flex-col items-center justify-center h-full flex-1">
        <h1>Settings</h1>
        <form action="{{route('settings.save')}}" method="POST">
            @csrf
            <div class="flex flex-col gap-4">
                @foreach($settings as $setting)
                    @php /** @var \App\Models\Setting $setting */ @endphp

                    <label for="{{$setting->name}}">
                        <span>{{$setting->label}}</span>
                        <input type="checkbox" name="{{$setting->name}}" @checked($setting->value) />
                        <span>{{$setting->description}}</span>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="rounded-md border bg-gray-200">{{__('Save')}}</button>
        </form>
    </div>
</x-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-between">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Permissions | Create') }}
            </h2>
            <a href="{{ route('permissions.index') }}" class="bg-slate-700 text-sm rounded-md"></a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('permissions.store') }}">
                        @csrf
                        <div>
                            <label for="" class="text-sm-font-medium">Name</label>
                            <div class="mb-3">
                                <input value="{{ old('name') }}" placeholder="enter name" type="text" class="border-gray-300 shadow-sm w-1/2 rounded-lg">
                                @error('name')
                                    <p class="text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <button class="bg-blue-500 text-sm rounded-md  px-5 py-2">Submit</button>
                        </div>
                    </form>
                </div>
        </div>
    </div>
</x-app-layout>

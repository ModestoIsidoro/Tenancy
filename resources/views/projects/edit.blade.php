<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Projects') }}
        </h2>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __('Edit Project') }}

                    <form action="{{ route('projects.update', $project) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')

                        <x-text-input name="name" value="{{ $project->name }}" class="block mt-2 mb-2 w-full" required />
                        <x-primary-button type="submit">Update</x-primary-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

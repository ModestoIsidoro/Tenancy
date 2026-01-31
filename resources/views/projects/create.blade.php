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

                    {{ __('Create an Project') }}
                    <div class="mt-4">
                        <form action="{{ route('projects.store') }}" method="POST" class="inline">
                            @csrf
                            @method('POST')

                            <x-text-input name="name" type="text" placeholder="Project Name" class="w-full mb-4"
                                required />

                            <x-primary-button type="submit">Create a Project</x-danger-button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

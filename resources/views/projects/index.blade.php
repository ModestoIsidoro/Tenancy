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
                    <div class="mb-2">
                        <x-link href="{{ route('projects.create') }}">Add New Project</x-link>
                    </div>

                    {{ __('Projects Name') }}

                    <div class="dark:bg-gray-900 sm:rounded-lg mt-4 p-2">
                        <!-- List of projects will go here -->
                        @if ($projects->isEmpty())
                            <p>No Projects Available!</p>
                        @else
                            <ul>
                                @foreach ($projects as $project)
                                    <li class="mb-2">
                                        <div class="flex justify-between items-center">
                                            <span>{{ $project->name }}</span>
                                            <div>

                                                <x-link href="{{ route('projects.edit', $project->id) }}">Edit</x-link>
                                                <form action="{{ route('projects.destroy', $project->id) }}"
                                                    method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-danger-button type="submit">Delete</x-danger-button>
                                                </form>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

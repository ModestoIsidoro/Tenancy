<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tasks') }}
        </h2>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-2">
                        <x-link href="{{ route('tasks.create') }}">Add New Task</x-link>
                    </div>
                    {{ __('List of Tasks') }}

                    <div class="dark:bg-gray-900 sm:rounded-lg mt-4 p-2">
                        <!-- List of projects will go here -->
                        <table>
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Project</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($tasks->isEmpty())
                                    <tr>
                                        <td colspan="2">No tasks available.</td>
                                    </tr>
                                @else
                                    @foreach ($tasks as $task)
                                        <tr>
                                            <td class="px-4 py-2"><span>{{ $task->name }}</span></td>
                                            <td class="px-4 py-2">{{ $task->project->name }}</td>
                                            <td class="px-4 py-2">
                                                <x-link class="mr-2" href="{{ route('tasks.edit', $task->id) }}">Edit</x-link>
                                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-danger-button type="submit">Delete</x-danger-button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Courses
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">
                        Course List
                    </h3>

                    <a href="{{ route('admin.courses.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Add New Course
                    </a>
                </div>

                <p class="text-gray-600 mb-4">
                    View, add, edit and delete courses in the IT Portal.
                </p>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3 text-left">Course Code</th>
                                <th class="border p-3 text-left">Course Name</th>
                                <th class="border p-3 text-left">Credits</th>
                                <th class="border p-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($courses as $course)
                                <tr>
                                    <td class="border p-3">
                                        {{ $course->code }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $course->name }}
                                    </td>

                                    <td class="border p-3">
                                        {{ $course->credits }}
                                    </td>

                                    <td class="border p-3">
                                        <div class="flex gap-3">
                                            <a href="{{ route('admin.courses.edit', $course->id) }}"
                                               class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.courses.destroy', $course->id) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this course?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:underline">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="border p-4 text-center text-gray-500">
                                        No courses found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>

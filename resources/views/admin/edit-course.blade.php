<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Course
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form method="POST" action="{{ route('admin.courses.update', $course->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Course Code</label>
                        <input type="text" name="course_code"
                               value="{{ old('course_code', $course->code) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('course_code')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Course Name</label>
                        <input type="text" name="course_name"
                               value="{{ old('course_name', $course->name) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('course_name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full border-gray-300 rounded-md">{{ old('description', $course->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Credits</label>
                        <input type="number" name="credits" min="1" max="4"
                               value="{{ old('credits', $course->credits) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('credits')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-1">Prerequisites</label>
                        <input type="text" name="prerequisites"
                               value="{{ old('prerequisites', $course->prerequisites) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('prerequisites')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded">
                            Update Course
                        </button>

                        <a href="{{ route('admin.courses.index') }}"
                           class="bg-gray-200 text-gray-800 px-4 py-2 rounded">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>

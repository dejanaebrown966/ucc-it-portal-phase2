<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            UCC IT Portal Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Welcome to the Admin Dashboard
                </h3>

                <p class="text-gray-600 mb-6">
                    Manage courses, staff members and Contact HOD messages from this page.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Course Management -->
                    <div class="border rounded-lg p-6">
                        <h4 class="text-lg font-bold mb-2 text-gray-800">
                            Course Management
                        </h4>

                        <p class="text-gray-600 mb-4">
                            Add, edit and delete IT courses.
                        </p>

                        <a href="{{ route('admin.courses.index') }}"
                           class="inline-block bg-blue-700 text-white px-4 py-2 rounded-lg font-semibold">
                            Manage Courses
                        </a>
                    </div>

                    <!-- Staff Management -->
                    <div class="border rounded-lg p-6">
                        <h4 class="text-lg font-bold mb-2 text-gray-800">
                            Staff Management
                        </h4>

                        <p class="text-gray-600 mb-4">
                            Add and delete staff members.
                        </p>

                        <a href="{{ route('admin.staff.index') }}"
                           class="inline-block bg-green-700 text-white px-4 py-2 rounded-lg font-semibold">
                            Manage Staff
                        </a>
                    </div>

                    <!-- Contact HOD Messages -->
                    <div class="border rounded-lg p-6">
                        <h4 class="text-lg font-bold mb-2 text-gray-800">
                            Contact HOD Messages
                        </h4>

                        <p class="text-gray-600 mb-4">
                            View messages submitted by students.
                        </p>

                        <a href="{{ route('admin.messages.index') }}"
                           class="inline-block bg-purple-700 text-white px-4 py-2 rounded-lg font-semibold">
                            View Messages
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>

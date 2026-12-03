<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Staff
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <h3 class="text-lg font-semibold mb-4">
                    Add New Staff Member
                </h3>

                <form method="POST" action="{{ route('admin.staff.store') }}"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Position</label>
                        <input type="text" name="position" value="{{ old('position') }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('position')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('phone')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('email')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-1">Staff Photo</label>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png">
                        @error('photo')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Add Staff Member
                    </button>
                </form>

                <hr class="my-8">

                <h3 class="text-lg font-semibold mb-4">
                    Staff Directory
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-300">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-3 text-left">Photo</th>
                                <th class="border p-3 text-left">Name</th>
                                <th class="border p-3 text-left">Position</th>
                                <th class="border p-3 text-left">Phone</th>
                                <th class="border p-3 text-left">Email</th>
                                <th class="border p-3 text-left">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($staff as $member)
                                <tr>
                                    <td class="border p-3">
                                        <img src="{{ $member->photo_url }}"
                                             alt="{{ $member->name }}"
                                             class="w-16 h-16 object-cover rounded">
                                    </td>

                                    <td class="border p-3">{{ $member->name }}</td>
                                    <td class="border p-3">{{ $member->position }}</td>
                                    <td class="border p-3">{{ $member->phone }}</td>
                                    <td class="border p-3">{{ $member->email }}</td>

                                    <td class="border p-3">
                                        <div class="flex gap-3">
                                            <a href="{{ route('admin.staff.edit', $member->id) }}"
                                               class="text-blue-600 hover:underline">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.staff.destroy', $member->id) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this staff member?');">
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
                                    <td colspan="6"
                                        class="border p-4 text-center text-gray-500">
                                        No staff members found.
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


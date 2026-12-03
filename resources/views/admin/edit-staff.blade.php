<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Staff Member
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form method="POST"
                      action="{{ route('admin.staff.update', $staff->id) }}"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Name</label>
                        <input type="text" name="name"
                               value="{{ old('name', $staff->name) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Position</label>
                        <input type="text" name="position"
                               value="{{ old('position', $staff->position) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('position')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Phone</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $staff->phone) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('phone')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $staff->email) }}"
                               class="w-full border-gray-300 rounded-md">
                        @error('email')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-1">Current Photo</label>
                        <img src="{{ $staff->photo_url }}"
                             alt="{{ $staff->name }}"
                             class="w-20 h-20 object-cover rounded mb-2">

                        <label class="block font-medium mb-1">Choose New Photo (Optional)</label>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png">
                        @error('photo')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Update Staff Member
                    </button>

                    <a href="{{ route('admin.staff.index') }}"
                       class="ml-3 text-gray-600 hover:underline">
                        Cancel
                    </a>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>

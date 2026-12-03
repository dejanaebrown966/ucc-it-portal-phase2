<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Contact HOD Messages
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-semibold mb-6">
                    Messages Received
                </h3>

                @forelse ($messages as $message)
                    <div class="border rounded-lg p-5 mb-5">

                        <h4 class="font-bold text-lg">
                            {{ $message->subject }}
                        </h4>

                        <p class="text-sm text-gray-600 mt-2">
                            From: {{ $message->name }}
                        </p>

                        <p class="text-sm text-gray-600">
                            Email: {{ $message->email }}
                        </p>

                        <p class="mt-4">
                            {{ $message->message }}
                        </p>

                        <p class="text-xs text-gray-500 mt-4">
                            Received: {{ $message->created_at->format('d M Y, h:i A') }}
                        </p>

                    </div>
                @empty
                    <p class="text-gray-600">
                        No messages have been received yet.
                    </p>
                @endforelse

                <a href="{{ route('dashboard') }}"
                   class="inline-block mt-4 bg-gray-700 text-white px-4 py-2 rounded">
                    Back to Dashboard
                </a>

            </div>
        </div>
    </div>
</x-app-layout>

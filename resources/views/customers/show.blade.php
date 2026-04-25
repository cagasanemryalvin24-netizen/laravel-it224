<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Customer Details</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p><strong>Name:</strong> {{ $customer->name }}</p>
                <p><strong>Gender:</strong> {{ $customer->gender }}</p>
                <p><strong>Date of Birth:</strong> {{ $customer->date_of_birth }}</p>
                <p><strong>Address:</strong> {{ $customer->address }}</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('customers.edit', $customer) }}" class="bg-black text-white px-4 py-2 rounded">Edit</a>
                    <a href="{{ route('customers.index') }}" class="border px-4 py-2 rounded">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

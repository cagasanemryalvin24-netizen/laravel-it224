<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Customers
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('customers.create') }}" class="bg-blue-600 text-black px-4 py-2 rounded">Add Customer</a>
                <table class="w-full mt-4 border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2 text-left">Name</th>
                            <th class="p-2 text-left">Gender</th>
                            <th class="p-2 text-left">Date of Birth</th>
                            <th class="p-2 text-left">Address</th>
                            <th class="p-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr class="border-t">
                            <td class="p-2">{{ $customer->name }}</td>
                            <td class="p-2">{{ $customer->gender }}</td>
                            <td class="p-2">{{ $customer->date_of_birth }}</td>
                            <td class="p-2">{{ $customer->address }}</td>
                            <td class="p-2 flex gap-2">
                                <a href="{{ route('customers.show', $customer) }}" class="text-blue-500">View</a>
                                <a href="{{ route('customers.edit', $customer) }}" class="bg-blue-600 text-white px-2 py-1 rounded text-sm">Edit</a>
                                <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                                    @csrf @method('DELETE')
                                    <button class="bg-red-500 text-white px-2 py-1 rounded text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

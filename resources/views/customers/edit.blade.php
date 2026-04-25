<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Customer</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('customers.update', $customer) }}">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="name" value="{{ $customer->name }}" class="w-full border rounded p-2 mt-1" required />
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Address</label>
                        <textarea name="address" class="w-full border rounded p-2 mt-1">{{ $customer->address }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Gender</label>
                        <select name="gender" class="w-full border rounded p-2 mt-1">
                            <option value="male" {{ $customer->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $customer->gender == 'female' ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ $customer->date_of_birth }}" class="w-full border rounded p-2 mt-1" />
                    </div>
                    <button type="submit" class="bg-black text-white px-4 py-2 rounded">Update Customer</button>
                    <a href="{{ route('customers.index') }}" class="ml-2 text-gray-500">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

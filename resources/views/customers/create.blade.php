<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Create a Customer</h2></x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('customers.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="name" class="w-full border rounded p-2 mt-1" required />
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Address</label>
                        <textarea name="address" class="w-full border rounded p-2 mt-1"></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Gender</label>
                        <select name="gender" class="w-full border rounded p-2 mt-1">
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="w-full border rounded p-2 mt-1" />
                    </div>
                    <button type="submit" class="bg-black text-gray-500 px-4 py-2 rounded">Create Customer</button>
                    <a href="{{ route('customers.index') }}" class="ml-2 text-gray-500">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

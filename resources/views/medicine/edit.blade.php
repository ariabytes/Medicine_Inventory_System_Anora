<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Edit Medicine') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-xl text-gray-900 text-bold">
                    <h3 class="mb-6">Medicine Information</h3>
                    <hr>
                </div>
                <form method="POST" action="{{ route('medicine.update', $medicine->id) }}" class="px-6">
                    @csrf
                    @method('PUT')

                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Medicine Name</label>
                        <input required type="text" name="medicine_name" value="{{ $medicine->medicine_name }}">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Generic Name</label>
                        <input required type="text" name="generic_name" value="{{ $medicine->generic_name }}">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Category</label>
                        <select name="category" class="border px-8 py-2 rounded">
                            <option value="">All Categories</option>
                            <option value="Tablet" {{ $medicine->category == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Capsule" {{ $medicine->category == 'Capsule' ? 'selected' : '' }}>Capsule</option>
                            <option value="Syrup" {{ $medicine->category == 'Syrup' ? 'selected' : '' }}>Syrup</option>
                            <option value="Injection" {{ $medicine->category == 'Injection' ? 'selected' : '' }}>Injection</option>
                        </select>
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Quantity</label>
                        <input required type="number" name="quantity" value="{{ $medicine->quantity }}">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Expiration Date</label>
                        <input required type="date" name="exp_date" value="{{ $medicine->exp_date }}">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Expiration Status</label>
                        <select required name="exp_status" class="border px-8 py-2 rounded">
                            <option value="">-- Select Status --</option>
                            <option value="Available" {{ $medicine->exp_status == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Expired" {{ $medicine->exp_status == 'Expired' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Price</label>
                        <input required type="number" name="price" value="{{ $medicine->price }}">
                    </div>

                    <div class="py-6">
                        <button type="submit">Confirm Edit</button>
                        <a href="{{ route('medicine.index') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
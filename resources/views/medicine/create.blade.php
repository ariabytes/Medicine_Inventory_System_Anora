<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Add Medicine') }}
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
                <form method="POST" action="{{ route('medicine.store') }}" class="px-6">
                    @csrf
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Medicine Name</label>
                        <input required type="text" name="medicine_name" value="{{ old('medicine_name') }}">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Generic Name</label>
                        <input required type="text" name="generic_name" value="{{ old('generic_name') }}">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Category</label>
                        <select name="category" class=" text-left border px-8 py-2 rounded">
                            <option value="">All Categories</option>
                            <option value="Tablet" {{ old('category') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Capsule" {{ old('category') == 'Capsule' ? 'selected' : '' }}>Capsule</option>
                            <option value="Syrup" {{ old('category') == 'Syrup' ? 'selected' : '' }}>Syrup</option>
                            <option value="Injection" {{ old('category') == 'Injection' ? 'selected' : '' }}>Injection</option>
                        </select>
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Quantity</label>
                        <input required type="number" name="quantity" value="{{ old('quantity')}} ">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Expiration Date</label>
                        <input required type="date" name="exp_date" value="{{ old('exp_date')}} ">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Expiration Status</label>
                        <select required name="exp_status">
                            <option value="">-- Select Status --</option>
                            <option value="Available" {{ old('exp_status') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Expired" {{ old('exp_status') == 'Expired' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Price</label>
                        <input required type="number" name="price" value="{{ old('price')}} ">
                    </div>

                    <div  class="py-6">
                        <button type="submit">Add Medicine</button>
                        <a href="{{ route('medicine.index') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
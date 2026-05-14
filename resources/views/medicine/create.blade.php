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
                    <div class="grid grid-cols-2 gap-4">
                        <div class="py-2 text-gray-900 text-semibold">
                            <label>Medicine Name</label>
                            <input required type="text" name="medicine_name" value="{{ old('medicine_name') }} " class="w-full rounded-lg px-4 py-2">
                        </div>
                        <div class="py-2 text-gray-900 text-semibold">
                            <label>Generic Name</label>
                            <input required type="text" name="generic_name" value="{{ old('generic_name') }} " class="w-full rounded-lg px-4 py-2">
                        </div>
                    </div>
                    
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Category</label>
                        <select name="category" class="w-full rounded-lg px-4 py-2">
                            <option value="">All Categories</option>
                            <option value="Tablet" {{ old('category') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Capsule" {{ old('category') == 'Capsule' ? 'selected' : '' }}>Capsule</option>
                            <option value="Syrup" {{ old('category') == 'Syrup' ? 'selected' : '' }}>Syrup</option>
                            <option value="Injection" {{ old('category') == 'Injection' ? 'selected' : '' }}>Injection</option>
                        </select>
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Quantity</label>
                        <input required type="number" name="quantity" value="{{ old('quantity')}} " class="w-full rounded-lg px-4 py-2">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Expiration Date</label>
                        <input required type="date" name="exp_date" value="{{ old('exp_date')}} " class="w-full rounded-lg px-4 py-2">
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Expiration Status</label>
                        <select required name="exp_status" class="w-full rounded-lg px-4 py-2">
                            <option value="">-- Select Status --</option>
                            <option value="Available" {{ old('exp_status') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Expired" {{ old('exp_status') == 'Expired' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>
                    <div class="py-2 text-gray-900 text-semibold">
                        <label>Price</label>
                        <input required type="number" name="price" value="{{ old('price')}} " class="w-full rounded-lg px-4 py-2">
                    </div>

                    <div  class="flex gap-2 py-6 justify-between" >
                        
                        <a href="{{ route('medicine.index') }}" class="px-4 py-2 rounded-lg bg-gray-500 hover:bg-gray-600 text-white">Cancel</a>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 text-white">Add Medicine</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
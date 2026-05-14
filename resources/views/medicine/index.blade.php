<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Medicines') }}
            </h2>
            <a href="{{ route('medicine.create') }}">Add Medicine</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl">

                {{-- SEARCH & FILTER --}}
                <div class="p-6">
                    <form method="GET" action="{{ route('medicine.index') }}" class="p-4 flex gap-2">
    
                        {{-- Search --}}
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search medicine or generic name..." 
                            value="{{ request('search') }}"
                            class="border px-3 py-2 rounded">

                        {{-- Category Filter --}}
                        <select name="category" class=" text-left border px-8 py-2 rounded">
                            <option value="">All Categories</option>
                            <option value="Tablet" {{ request('category') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="Capsule" {{ request('category') == 'Capsule' ? 'selected' : '' }}>Capsule</option>
                            <option value="Syrup" {{ request('category') == 'Syrup' ? 'selected' : '' }}>Syrup</option>
                            <option value="Injection" {{ request('category') == 'Injection' ? 'selected' : '' }}>Injection</option>
                        </select>

                        {{-- Expiration Status Filter --}}
                        <select name="exp_status" class="border px-8 py-2 rounded">
                            <option value="">All Status</option>
                            <option value="Available" {{ request('exp_status') == 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Expired" {{ request('exp_status') == 'Expired' ? 'selected' : '' }}>Expired</option>
                        </select>

                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Search</button>
                        <a href="{{ route('medicine.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded">Reset</a>

                    </form>
                </div>

                {{-- TABLE --}}
                <div class="overflow-x-auto p-4">
                <table class="w-full border border-gray-300">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">ID</th>
                            <th class="border px-4 py-2">Medicine Name</th>
                            <th class="border px-4 py-2">Generic Name</th>
                            <th class="border px-4 py-2">Category</th>
                            <th class="border px-4 py-2">Quantity</th>
                            <th class="border px-4 py-2">Expiration Date</th>
                            <th class="border px-4 py-2">Expiration Status</th>
                            <th class="border px-4 py-2">Price</th>
                            <th class="border px-4 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($medicines as $med)
                            <tr>
                                <td class="border px-4 py-2">{{ $med->id }}</td>
                                <td class="border px-4 py-2">{{ $med->medicine_name }}</td>
                                <td class="border px-4 py-2">{{ $med->generic_name }}</td>
                                <td class="border px-4 py-2">{{ $med->category }}</td>
                                <td class="border px-4 py-2">{{ $med->quantity }}</td>
                                <td class="border px-4 py-2">{{ $med->exp_date }}</td>
                                <td class="border px-4 py-2">{{ $med->exp_status }}</td>
                                <td class="border px-4 py-2">{{ $med->price }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('medicine.edit', $med->id) }}">Edit</a>
                                    <form action="{{ route('medicine.destroy', $med->id)}}" method="POST" onsubmit="return confirm('Delete medicine record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr class="text-center"><td>No data.</td></tr>
                        @endforelse  
                    </tbody>
                </table>
                <a href="{{ route('medicine.export.pdf') }}">Export PDF</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
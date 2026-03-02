@extends('layouts.app')

@section('title', 'Tambah Permission Baru')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                Tambah Permission Baru
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Buat permission baru untuk mengatur hak akses granular.
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('permissions.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
                Kembali
            </a>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                Informasi Permission
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Isi detail permission baru yang akan dibuat.
            </p>
        </div>
        
        <form action="{{ route('permissions.store') }}" method="POST">
            @csrf
            <div class="px-4 py-5 sm:p-6 space-y-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nama Permission <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input type="text" 
                               id="name" 
                               name="name" 
                               value="{{ old('name') }}"
                               required
                               class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-900 dark:text-gray-300"
                               placeholder="Contoh: View Sales, Create Purchase, dll">
                    </div>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Slug <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <input type="text" 
                               id="slug" 
                               name="slug" 
                               value="{{ old('slug') }}"
                               required
                               class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-900 dark:text-gray-300"
                               placeholder="Contoh: view_sales, create_purchase, dll">
                    </div>
                    @error('slug')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Slug digunakan untuk identifikasi permission dalam sistem. Gunakan format: action_resource.
                    </p>
                </div>

                <!-- Group -->
                <div>
                    <label for="group" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Group <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-1">
                        <select id="group" 
                                name="group" 
                                required
                                class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm dark:bg-gray-900 dark:text-gray-300">
                            <option value="">Pilih Group</option>
                            <option value="dashboard" {{ old('group') == 'dashboard' ? 'selected' : '' }}>Dashboard</option>
                            <option value="users" {{ old('group') == 'users' ? 'selected' : '' }}>Users</option>
                            <option value="customers" {{ old('group') == 'customers' ? 'selected' : '' }}>Customers</option>
                            <option value="suppliers" {{ old('group') == 'suppliers' ? 'selected' : '' }}>Suppliers</option>
                            <option value="materials" {{ old('group') == 'materials' ? 'selected' : '' }}>Materials</option>
                            <option value="categories" {{ old('group') == 'categories' ? 'selected' : '' }}>Categories</option>
                            <option value="purchases" {{ old('group') == 'purchases' ? 'selected' : '' }}>Purchases</option>
                            <option value="sales" {{ old('group') == 'sales' ? 'selected' : '' }}>Sales</option>
                            <option value="expenses" {{ old('group') == 'expenses' ? 'selected' : '' }}>Expenses</option>
                            <option value="reports" {{ old('group') == 'reports' ? 'selected' : '' }}>Reports</option>
                            <option value="inventory" {{ old('group') == 'inventory' ? 'selected' : '' }}>Inventory</option>
                            <option value="cash_books" {{ old('group') == 'cash_books' ? 'selected' : '' }}>Cash Books</option>
                            <option value="bank_loans" {{ old('group') == 'bank_loans' ? 'selected' : '' }}>Bank Loans</option>
                            <option value="customer_credits" {{ old('group') == 'customer_credits' ? 'selected' : '' }}>Customer Credits</option>
                            <option value="weigh_tickets" {{ old('group') == 'weigh_tickets' ? 'selected' : '' }}>Weigh Tickets</option>
                            <option value="data_management" {{ old('group') == 'data_management' ? 'selected' : '' }}>Data Management</option>
                            <option value="user_access" {{ old('group') == 'user_access' ? 'selected' : '' }}>User Access</option>
                            <option value="other" {{ old('group') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    @error('group')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Group digunakan untuk mengorganisir permissions berdasarkan modul.
                    </p>
                </div>
            </div>

            <div class="px-4 py-4 sm:px-6 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 flex justify-between">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    <x-icon name="info-circle" class="w-4 h-4 mr-1.5" />
                    Permission baru akan tersedia untuk diassign ke role.
                </div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:border-green-900 focus:ring ring-green-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <x-icon name="plus" class="w-4 h-4 mr-2" />
                    Tambah Permission
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-generate slug from name
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        
        nameInput.addEventListener('input', function() {
            if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
                const slug = this.value.toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '_')
                    .replace(/-+/g, '_')
                    .replace(/^_|_$/g, '');
                
                slugInput.value = slug;
                slugInput.dataset.autoGenerated = 'true';
            }
        });
        
        slugInput.addEventListener('input', function() {
            this.dataset.autoGenerated = 'false';
        });
    });
</script>
@endpush
@endsection

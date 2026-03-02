@extends('layouts.app')

@section('title', 'Kelola Hak Akses Role')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                Kelola Hak Akses Role
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Kelola izin akses (permissions) untuk setiap role secara granular.
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('permissions.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest shadow-sm hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <x-icon name="key" class="w-4 h-4 mr-2" />
                Kelola Permissions
            </a>
            <a href="{{ route('role-permissions.create') }}" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest shadow-sm hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <x-icon name="plus" class="w-4 h-4 mr-2" />
                Tambah Role
            </a>
            <a href="{{ route('user-access.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <x-icon name="arrow-left" class="w-4 h-4 mr-2" />
                Kembali
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                Matriks Izin Akses
            </h3>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                <x-icon name="info-circle" class="w-4 h-4 mr-1" />
                Administrator memiliki akses penuh
            </span>
        </div>
        
        <!-- Hidden form for delete role (outside main form) -->
        <form id="deleteRoleForm" action="" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
        
        <form id="permissionForm" action="{{ route('role-permissions.update') }}" method="POST">
            @csrf
            <div class="overflow-x-auto max-h-[75vh]">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 border-collapse">
                    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-1/4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                Fitur / Modul
                            </th>
                            @foreach($roles as $role)
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider min-w-[120px] bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                    <div class="flex flex-col items-center py-1">
                                        <span class="font-bold mb-1">{{ $role->name }}</span>
                                        <div class="flex items-center space-x-2">
                                            <label class="inline-flex items-center cursor-pointer" title="Pilih Semua untuk {{ $role->name }}">
                                                <input type="checkbox" 
                                                       class="select-all-role rounded border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-4 h-4" 
                                                       data-role-id="{{ $role->id }}">
                                            </label>
                                            @if($role->slug !== 'administrator')
                                                <a href="{{ route('role-permissions.edit', $role->id) }}" 
                                                   class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300" 
                                                   title="Edit Role">
                                                    <x-icon name="edit" class="w-4 h-4" />
                                                </a>
                                            @endif
                                            <button type="button" 
                                                    onclick="confirmDeleteRole({{ $role->id }}, '{{ $role->name }}')"
                                                    @if($role->slug === 'administrator') disabled title="Administrator tidak bisa dihapus" @else title="Hapus Role" @endif
                                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 {{ $role->slug === 'administrator' ? 'opacity-50 cursor-not-allowed' : '' }}">
                                                <x-icon name="trash" class="w-4 h-4" />
                                            </button>
                                        </div>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($permissions as $group => $perms)
                            <!-- Group Header -->
                            <tr class="bg-gray-50 dark:bg-gray-700/50">
                                <td colspan="{{ count($roles) + 1 }}" class="px-6 py-2 border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center text-indigo-600 dark:text-indigo-400">
                                        <x-icon name="folder" class="w-4 h-4 mr-2" />
                                        <span class="font-bold text-xs uppercase tracking-wider">
                                            {{ ucwords(str_replace('_', ' ', $group)) }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Permissions -->
                            @foreach($perms as $perm)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                                    <td class="px-6 py-3 whitespace-nowrap border-r border-gray-100 dark:border-gray-700">
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $perm->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-xs" title="{{ $perm->slug }}">{{ $perm->slug }}</div>
                                    </td>
                                    @foreach($roles as $role)
                                        <td class="px-6 py-3 whitespace-nowrap text-center border-r border-gray-100 dark:border-gray-700 last:border-r-0">
                                            <div class="flex justify-center">
                                                <input type="checkbox" 
                                                       name="permissions[{{ $role->id }}][]" 
                                                       value="{{ $perm->id }}"
                                                       class="role-checkbox-{{ $role->id }} rounded border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-5 h-5 cursor-pointer"
                                                       {{ $role->permissions->contains('id', $perm->id) ? 'checked' : '' }}
                                                >
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 sm:px-6 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 flex justify-between">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    <x-icon name="info-circle" class="w-4 h-4 mr-1.5" />
                    Perubahan hak akses akan langsung efektif saat pengguna login kembali.
                </div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <x-icon name="device-floppy" class="w-4 h-4 mr-2" />
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle "Select All" for each role
        const selectAllCheckboxes = document.querySelectorAll('.select-all-role');
        
        selectAllCheckboxes.forEach(checkbox => {
            const roleId = checkbox.dataset.roleId;
            const roleCheckboxes = document.querySelectorAll(`.role-checkbox-${roleId}`);
            
            // Helper to update master checkbox state
            const updateMasterCheckbox = () => {
                const allChecked = Array.from(roleCheckboxes).every(cb => cb.checked);
                const someChecked = Array.from(roleCheckboxes).some(cb => cb.checked);
                checkbox.checked = allChecked;
                checkbox.indeterminate = !allChecked && someChecked;
            };

            // Initial check
            updateMasterCheckbox();

            // Master checkbox change event
            checkbox.addEventListener('change', function() {
                const isChecked = this.checked;
                roleCheckboxes.forEach(cb => {
                    cb.checked = isChecked;
                });
            });

            // Individual checkbox change event
            roleCheckboxes.forEach(cb => {
                cb.addEventListener('change', updateMasterCheckbox);
            });
        });
    });

    // Function untuk handle delete role
    window.confirmDeleteRole = function(roleId, roleName) {
        if (confirm(`Apakah Anda yakin ingin menghapus role "${roleName}"?`)) {
            const deleteForm = document.getElementById('deleteRoleForm');
            deleteForm.action = `/role-permissions/${roleId}`;
            deleteForm.submit();
        }
    };
</script>
@endpush
@endsection

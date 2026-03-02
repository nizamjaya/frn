@extends('layouts.app')

@section('title', 'Kelola Akses User')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                Kelola Akses User
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Atur peran (Role) untuk setiap pengguna dalam sistem.
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-3">
            <a href="{{ route('role-permissions.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                <x-icon name="lock" class="w-4 h-4 mr-2" />
                Kelola Izin Role (Permissions)
            </a>
        </div>
    </div>
    
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                Daftar Pengguna
            </h3>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <x-icon name="search" class="w-5 h-5 text-gray-400" />
                </div>
                <input type="text" id="searchUser" class="block w-full pl-10 sm:text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Cari pengguna...">
            </div>
        </div>
        
        <form action="{{ route('user-access.update') }}" method="POST" id="userAccessForm">
            @csrf
            @foreach($users as $user)
                <input type="hidden" name="users[{{ $user->id }}]" value="1">
            @endforeach
            <div class="overflow-x-auto max-h-[70vh]">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700" id="usersTable">
                    <thead class="bg-gray-50 dark:bg-gray-700 sticky top-0 z-10 shadow-sm">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider bg-gray-50 dark:bg-gray-700">
                                Pengguna
                            </th>
                            @foreach($roles as $role)
                                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider min-w-[100px] bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                    <div class="flex flex-col items-center">
                                        <span class="font-bold mb-1">{{ $role->name }}</span>
                                        <label class="inline-flex items-center cursor-pointer" title="Pilih Semua untuk {{ $role->name }}">
                                            <input type="checkbox" 
                                                   class="select-all-role select-all-role-{{ $role->id }} rounded border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-4 h-4" 
                                                   data-role-id="{{ $role->id }}"
                                                   onchange="toggleAllRolesForRole({{ $role->id }}, this.checked)">
                                        </label>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @if($user->avatar_path)
                                            <img class="h-10 w-10 rounded-full object-cover" src="{{ asset($user->avatar_path) }}" alt="{{ $user->name }}">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-700 dark:text-indigo-300 font-bold text-sm">
                                                {{ substr($user->name, 0, 2) }}
                                            </div>
                                        @endif
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $user->name }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                                            @if($user->tagline)
                                                <div class="text-xs text-gray-400 mt-0.5 flex items-center truncate max-w-[150px]" title="{{ $user->tagline }}">
                                                    <span class="mr-1 italic">"{{ Str::limit($user->tagline, 20) }}"</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                @foreach($roles as $role)
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" 
                                                   name="roles[{{ $user->id }}][]" 
                                                   value="{{ $role->id }}"
                                                   class="rounded border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-5 h-5 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                                                   {{ $user->roles->contains('id', $role->id) ? 'checked' : '' }}
                                                   {{ ($user->id === Auth::id() && $role->slug === 'administrator') ? 'disabled' : '' }}
                                                   onchange="updateRoleSelection({{ $user->id }}, this.checked)"
                                                   data-user-id="{{ $user->id }}"
                                            >
                                        </label>
                                        {{-- Hidden input to ensure admin role persists for self if disabled --}}
                                        @if($user->id === Auth::id() && $role->slug === 'administrator')
                                            <input type="hidden" name="roles[{{ $user->id }}][]" value="{{ $role->id }}">
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-4 sm:px-6 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="text-sm text-gray-500 dark:text-gray-400 flex items-center">
                    <x-icon name="info-circle" class="w-4 h-4 mr-1.5" />
                    <span class="mr-2">💡 Perubahan akan langsung efektif saat pengguna login kembali.</span>
                    <span class="text-xs text-gray-400">User yang tidak dipilih akan kehilangan semua hak akses.</span>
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
        // Simple client-side search
        const searchInput = document.getElementById('searchUser');
        const table = document.getElementById('usersTable');
        const tbody = table.querySelector('tbody');
        const rows = tbody.getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            
            for (let i = 0; i < rows.length; i++) {
                // The name is in the first cell, inside .flex .ml-4 .text-sm.font-medium
                // But generally simpler to just search all text in the first cell
                const nameCol = rows[i].getElementsByTagName('td')[0];
                if (nameCol) {
                    const textValue = nameCol.textContent || nameCol.innerText;
                    if (textValue.toLowerCase().indexOf(filter) > -1) {
                        rows[i].style.display = "";
                    } else {
                        rows[i].style.display = "none";
                    }
                }       
            }
        });

        // Function untuk update role selection state
        window.updateRoleSelection = function(userId, isChecked) {
            const userCheckboxes = document.querySelectorAll(`input[data-user-id="${userId}"]`);
            const selectAllCheckbox = document.querySelector(`.select-all-role[data-role-id="${userId}"]`);
            
            let checkedCount = 0;
            let totalCount = 0;
            
            userCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    checkedCount++;
                }
                totalCount++;
            });
            
            // Update master checkbox state
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = (checkedCount === totalCount);
                selectAllCheckbox.indeterminate = (checkedCount > 0 && checkedCount < totalCount);
            }
        };

        // Function untuk toggle all roles for specific role
        window.toggleAllRolesForRole = function(roleId, isChecked) {
            const userCheckboxes = document.querySelectorAll(`input[data-user-id]`);
            const roleCheckboxes = document.querySelectorAll(`input[data-role-id="${roleId}"]`);
            
            userCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
                checkbox.dispatchEvent(new Event('change'));
            });
            
            // Update master checkbox state
            const selectAllCheckbox = document.querySelector(`.select-all-role[data-role-id="${roleId}"]`);
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = isChecked;
                selectAllCheckbox.indeterminate = false;
            }
        };

        // Confirmation dialog untuk mencegah penghapusan semua roles
        const userAccessForm = document.getElementById('userAccessForm');
        
        userAccessForm.addEventListener('submit', function(e) {
            const checkboxes = userAccessForm.querySelectorAll('input[type="checkbox"]:checked');
            const totalCheckboxes = userAccessForm.querySelectorAll('input[type="checkbox"]');
            
            // Jika tidak ada checkbox yang dicentang
            if (checkboxes.length === 0 && totalCheckboxes.length > 0) {
                e.preventDefault();
                
                // Tampilkan konfirmasi dialog
                if (confirm('⚠️ PERINGATAN: Anda tidak memilih role untuk satupun user!\n\nSemua hak akses akan dihapus dari user tersebut.\n\nApakah Anda yakin ingin melanjutkan?')) {
                    // Jika user yakin, submit form
                    userAccessForm.submit();
                } else {
                    // Jika user batal, hentikan submit
                    return false;
                }
            }
        });
    });
</script>
@endpush
@endsection

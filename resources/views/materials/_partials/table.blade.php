<table class="w-full text-left text-sm text-slate-600 dark:text-slate-400">
    <thead class="bg-slate-50 dark:bg-slate-700/50 text-xs uppercase font-semibold text-slate-500 dark:text-slate-400">
        <tr>
            <th class="px-4 py-3">Kode</th>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">Kategori</th>
            <th class="px-4 py-3">Unit</th>
            <th class="px-4 py-3 text-center">Aktif</th>
            <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
    </thead>
    <tbody id="materialsTableBody" class="divide-y divide-slate-200 dark:divide-slate-700">
        @foreach ($materials as $m)
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                <td class="px-4 py-3 font-medium text-slate-900 dark:text-white">
                    {{ $m->code }}
                </td>
                <td class="px-4 py-3 text-slate-900 dark:text-white">
                    {{ $m->name }}
                </td>
                <td class="px-4 py-3">
                    {{ optional($m->category)->name }}
                </td>
                <td class="px-4 py-3">
                    {{ $m->unit }}
                </td>
                <td class="px-4 py-3 text-center">
                    @if($m->active)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                            Ya
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                            Tidak
                        </span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        @can('edit_materials')
                        <a href="{{ route('materials.edit', $m) }}" class="p-1 text-slate-400 hover:text-amber-500 transition-colors" title="Edit">
                            <x-icon name="edit" class="w-4 h-4" />
                        </a>
                        @endcan
                        @can('delete_materials')
                        <form action="{{ route('materials.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1 text-slate-400 hover:text-red-600 transition-colors" title="Hapus">
                                <x-icon name="trash" class="w-4 h-4" />
                            </button>
                        </form>
                        @endcan
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@if($materials->hasPages())
    <div class="px-4 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
        {{ $materials->links('vendor.pagination.tailwind') }}
    </div>
@endif

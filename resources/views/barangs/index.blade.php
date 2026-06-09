<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Barang') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Daftar Barang</h3>

                    <a href="{{ route('barangs.create') }}" class="px-4 py-2 bg-blue-600">
                        Tambah Barang
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border border-gray-300">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-4 py-2 text-left">No</th>
                                <th class="border px-4 py-2 text-left">Nama Barang</th>
                                <th class="border px-4 py-2 text-left">Kategori</th>
                                <th class="border px-4 py-2 text-left">Stok</th>
                                <th class="border px-4 py-2 text-left">Harga</th>
                                <th class="border px-4 py-2 text-left">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($barangs as $key => $barang)
                                <tr>

                                    <td class="border px-4 py-2">
                                        {{ $barangs->firstItem() + $key }}
                                    </td>

                                    <td class="border px-4 py-2">
                                        {{ $barang->nama_barang }}
                                    </td>

                                    <td class="border px-4 py-2">
                                        {{ $barang->kategori }}
                                    </td>

                                    <td class="border px-4 py-2">
                                        {{ $barang->stok }}
                                    </td>

                                    <td class="border px-4 py-2">
                                        {{ $barang->harga }}
                                    </td>

                                    <td class="border px-4 py-2">

                                        <a href="{{ route('barangs.edit', $barang->id) }}" class="px-3 py-1 bg-yellow-500">
                                            Edit
                                        </a>

                                        <form action="{{ route('barangs.destroy', $barang->id) }}" method="POST"
                                            class="inline-block" onsubmit="return confirm('Yakin hapus barang ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="px-3 py-1 bg-red-600">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="border px-4 py-2 text-center">
                                        Belum ada data barang.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="mt-4">
                    {{ $barangs->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
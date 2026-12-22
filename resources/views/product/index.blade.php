<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('product.create')}}" class="block mb-2">
                        <x-primary-button>Tambah</x-primary-button>
                    </a>
                    <table class="w-full">
                        <thead class="bg-green-100">
                            <tr>
                                <td class="p-3">No</td>
                                <td class="p-3">Kategori</td>
                                <td class="p-3">Brand</td>
                                <td class="p-3">Nama</td>
                                <td class="p-3">Size</td>
                                <td class="p-3">Price</td>
                                <td class="p-3">Stock</td>
                                <td class="p-3">Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ( $products as $p)
                            <tr class="border-b">
                                <td class="p-3">{{ $loop->iteration}}</td>
                                <td class="p-3">{{ $p->category->name}}</td>
                                <td class="p-3">{{ $p->brand->name}}</td>
                                <td class="p-3">{{ $p->name}}</td>
                                <td class="p-3">{{ $p->size}}</td>
                                <td class="p-3">{{ $p->price}}</td>
                                <td class="p-3">{{ $p->stock}}</td>
                                <td class="p-3">
                                    <a href="{{ route('product.edit', $p->id)}}">
                                        <x-primary-button>Edit</x-primary-button>
                                    </a>
                                    <form method="POST" action="{{ route('product.destroy',$p->id)}}" class="inline ml-1">
                                    @csrf
                                    @method('DELETE')
                                    <x-danger-button>Hapus</x-danger-button>
                                    </form>
                                </td>
                            </tr>   
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Brand') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('brand.create')}}" class="block mb-2">
                        <x-primary-button>Tambah</x-primary-button>
                    </a>
                    <table class="w-full">
                        <thead class="bg-green-100">
                            <tr>
                                <td class="p-3">No</td>
                                <td class="p-3">Nama</td>
                                <td class="p-3">Negara</td>
                                <td class="p-3">Aksi</td>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ( $brands as $b)
                            <tr class="border-b">
                                <td class="p-3">{{ $loop->iteration}}</td>
                                <td class="p-3">{{ $b->name}}</td>
                                <td class="p-3">{{ $b->country}}</td>
                                <td class="p-3">
                                    <a href="{{ route('brand.edit', $b->id)}}">
                                        <x-primary-button>Edit</x-primary-button>
                                    </a>
                                    <form method="POST" action="{{ route('brand.destroy',$b->id)}}" class="inline ml-1">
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

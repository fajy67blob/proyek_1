<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{route('product.update', $product->id)}}">
                        @csrf
                        @method('PUT')
                <div>
                    <x-input-label for="category_id" :value="__('Kategori')" />
                    <select name="category_id" class="block mt-1 w-full rounded-md bg-blue-100"">
                    <option value="">--PIlih Kategori--</option>
                    @foreach ( $categories as $c )
                    <option value="{{$c->id}}"{{
                    old('category_id', $product->category_id) == $c->id ? 'selected':''}}>{{$c->name}}</option>
                    @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="brand_id" :value="__('Brand')" />
                    <select name="brand_id" class="block mt-1 w-full rounded-md bg-blue-100"">
                    <option value="">--PIlih Brand--</option>
                    @foreach ( $brands as $b )
                    <option value="{{$b->id}}"{{
                    old('brand_id', $product->brand_id) == $b->id ? 'selected':''}}>{{$b->name}}</option>
                    @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('brand_id')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="name" :value="__('Nama')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name', $product->name)" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="size" :value="__('Ukuran')" />
                    <x-text-input id="size" class="block mt-1 w-full" type="text" name="size" :value="old('size', $product->size)" required autofocus autocomplete="size" />
                    <x-input-error :messages="$errors->get('size')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="price" :value="__('Harga')" />
                    <x-text-input id="price" class="block mt-1 w-full" type="text" name="price" :value="old('price', $product->price)" required autofocus autocomplete="price" />
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="stock" :value="__('Stok')" />
                    <x-text-input id="stock" class="block mt-1 w-full" type="text" name="stock" :value="old('stock', $product->stock)" required autofocus autocomplete="stock" />
                    <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                </div>
                <x-primary-button class="mt-2">Simpan</x-primary-button>
                    </form>                   
                </div>
            </div>
        </div
    </div>
</x-app-layout>

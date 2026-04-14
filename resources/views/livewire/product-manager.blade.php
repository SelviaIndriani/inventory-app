<div class="min-h-screen bg-gray-100 py-10">
    <div class="max-w-5xl mx-auto px-4">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-semibold text-gray-800">Inventory Management</h1>
            <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                Add Product
            </button>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 border border-green-300 px-4 py-2 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-4">
            <input wire:model.live="search" type="text" placeholder="Search products..."
                class="border border-gray-300 rounded px-3 py-2 text-sm w-72 focus:outline-none focus:border-blue-400" />
        </div>

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b text-gray-600">
                    <tr>
                        <th class="text-left px-4 py-3">Product Name</th>
                        <th class="text-left px-4 py-3">Category</th>
                        <th class="text-left px-4 py-3">Stock</th>
                        <th class="text-left px-4 py-3">Price</th>
                        <th class="text-left px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $product->category }}</td>
                            <td class="px-4 py-3">{{ $product->stock }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 flex gap-2">
                                <button wire:click="edit({{ $product->id }})" class="text-blue-600 hover:underline text-xs">Edit</button>
                                <button wire:click="confirmDelete({{ $product->id }})" class="text-red-500 hover:underline text-xs">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-400">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($products->hasPages())
                <div class="px-4 py-3">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- add/edit modal --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6 mx-4">
                <h2 class="text-base font-semibold mb-4">{{ $productId ? 'Edit Product' : 'Add Product' }}</h2>

                <form wire:submit.prevent="save" class="space-y-3">
                    <div>
                        <label class="text-sm text-gray-600">Product Name</label>
                        <input wire:model="name" type="text"
                            class="mt-1 w-full border rounded px-3 py-2 text-sm @error('name') border-red-400 @enderror" />
                        @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Category</label>
                        <input wire:model="category" type="text"
                            class="mt-1 w-full border rounded px-3 py-2 text-sm @error('category') border-red-400 @enderror" />
                        @error('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-sm text-gray-600">Stock</label>
                            <input wire:model="stock" type="number" min="0"
                                class="mt-1 w-full border rounded px-3 py-2 text-sm @error('stock') border-red-400 @enderror" />
                            @error('stock') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Price</label>
                            <input wire:model="price" type="number" min="0"
                                class="mt-1 w-full border rounded px-3 py-2 text-sm @error('price') border-red-400 @enderror" />
                            @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="px-4 py-2 text-sm border rounded hover:bg-gray-50">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- delete confirmation modal --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-sm p-6 mx-4 text-center">
                <p class="text-gray-700 mb-4">Are you sure you want to delete this product?</p>
                <div class="flex justify-center gap-3">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="px-4 py-2 text-sm border rounded hover:bg-gray-50">Cancel</button>
                    <button wire:click="delete"
                        class="px-4 py-2 text-sm bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>

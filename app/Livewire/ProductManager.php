<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductManager extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $showDeleteModal = false;

    public $productId = null;
    public $name = '';
    public $category = '';
    public $stock = '';
    public $price = '';

    public $deleteId = null;

    protected $rules = [
        'name' => 'required|min:3',
        'category' => 'required',
        'stock' => 'required|integer|min:0',
        'price' => 'required|numeric|min:0',
    ];

    protected $messages = [
        'name.required' => 'Product name is required.',
        'name.min' => 'Product name must be at least 3 characters.',
        'category.required' => 'Category is required.',
        'stock.required' => 'Stock is required.',
        'stock.integer' => 'Stock must be a number.',
        'stock.min' => 'Stock cannot be negative.',
        'price.required' => 'Price is required.',
        'price.numeric' => 'Price must be a number.',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function create()
    {
        $this->reset(['productId', 'name', 'category', 'stock', 'price']);
        $this->resetValidation();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $this->productId = $product->id;
        $this->name = $product->name;
        $this->category = $product->category;
        $this->stock = $product->stock;
        $this->price = $product->price;

        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $isEdit = $this->productId != null;

        Product::updateOrCreate(
            ['id' => $this->productId],
            [
                'name' => $this->name,
                'category' => $this->category,
                'stock' => $this->stock,
                'price' => $this->price,
            ]
        );

        $this->showModal = false;
        $this->reset(['productId', 'name', 'category', 'stock', 'price']);
        session()->flash('success', $isEdit ? 'Product updated successfully.' : 'Product added successfully.');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        Product::findOrFail($this->deleteId)->delete();

        $this->showDeleteModal = false;
        $this->deleteId = null;

        session()->flash('success', 'Product deleted successfully.');
    }

    public function render()
    {
        $products = Product::when($this->search, function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.product-manager', compact('products'));
    }
}

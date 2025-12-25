<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use Livewire\WithFileUploads;

class ProductManager extends Component
{
    use WithFileUploads;

    public $products;
    public $categories;
    public $name;
    public $description;
    public $price;
    public $category_id;
    public $stock;
    public $editMode = false;
    public $productId;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
        'stock' => 'required|integer|min:0',
    ];

    public function mount()
    {
        $this->loadProducts();
        $this->loadCategories();
    }

    public function loadProducts()
    {
        $this->products = Product::with('category')->orderBy('id', 'asc')->get();
    }

    public function loadCategories()
    {
        $this->categories = Category::all();
    }

    public function saveProduct()
    {
        $this->validate();

        Product::create([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'stock' => $this->stock,
        ]);

        session()->flash('message', 'Product added successfully!');
        $this->resetForm();
        $this->loadProducts();
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        
        $this->productId = $product->id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->category_id = $product->category_id;
        $this->stock = $product->stock;
        $this->editMode = true;
    }

    public function updateProduct()
    {
        $this->validate();

        $product = Product::findOrFail($this->productId);
        $product->update([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'stock' => $this->stock,
        ]);

        session()->flash('message', 'Product updated successfully!');
        $this->resetForm();
        $this->loadProducts();
    }

    public function deleteProduct($id)
    {
        Product::findOrFail($id)->delete();
        
        session()->flash('message', 'Product deleted successfully!');
        $this->loadProducts();
    }

    public function cancelEdit()
    {
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->category_id = '';
        $this->stock = '';
        $this->editMode = false;
        $this->productId = null;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.admin.product-manager')->layout('layouts.app');
    }
}
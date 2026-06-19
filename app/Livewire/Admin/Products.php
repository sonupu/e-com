<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Products extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showForm = false;
    public ?int $editingId = null;

    public array $form = [
        'name' => '', 'category_id' => '', 'sku' => '', 'brand' => '', 'unit' => 'pcs',
        'short_description' => '', 'description' => '', 'mrp' => 0, 'base_price' => 0,
        'tax_rate' => 18, 'stock' => 0, 'is_active' => true, 'is_featured' => false,
    ];

    /** @var array<int,array{name:string,value:string}> */
    public array $specs = [];

    protected function rules(): array
    {
        $unique = $this->editingId ? ',' . $this->editingId : '';

        return [
            'form.name' => 'required|string|max:255',
            'form.category_id' => 'required|exists:categories,id',
            'form.sku' => "required|string|max:60|unique:products,sku{$unique}",
            'form.brand' => 'nullable|string|max:120',
            'form.unit' => 'required|string|max:20',
            'form.short_description' => 'nullable|string|max:500',
            'form.description' => 'nullable|string',
            'form.mrp' => 'required|numeric|min:0',
            'form.base_price' => 'required|numeric|min:0',
            'form.tax_rate' => 'required|numeric|min:0|max:100',
            'form.stock' => 'required|integer|min:0',
        ];
    }

    public function create(): void
    {
        $this->reset('form', 'specs', 'editingId');
        $this->form['unit'] = 'pcs';
        $this->form['tax_rate'] = 18;
        $this->form['is_active'] = true;
        $this->specs = [['name' => '', 'value' => '']];
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $product = Product::with('attributes')->findOrFail($id);
        $this->editingId = $id;
        $this->form = $product->only(array_keys($this->form));
        $this->specs = $product->attributes->map(fn ($a) => ['name' => $a->name, 'value' => $a->value])->all();
        if (empty($this->specs)) {
            $this->specs = [['name' => '', 'value' => '']];
        }
        $this->showForm = true;
    }

    public function addSpec(): void
    {
        $this->specs[] = ['name' => '', 'value' => ''];
    }

    public function removeSpec(int $i): void
    {
        unset($this->specs[$i]);
        $this->specs = array_values($this->specs);
    }

    public function save(): void
    {
        $this->validate();

        $data = $this->form;
        $data['slug'] = ($this->editingId
            ? Product::find($this->editingId)->slug
            : Str::slug($data['name']).'-'.Str::lower(Str::random(4)));

        $product = Product::updateOrCreate(['id' => $this->editingId], $data);

        // Sync specs
        $product->attributes()->delete();
        $sort = 0;
        foreach ($this->specs as $spec) {
            if (trim($spec['name']) !== '') {
                $product->attributes()->create([
                    'group' => 'Specifications', 'name' => $spec['name'], 'value' => $spec['value'], 'sort_order' => $sort++,
                ]);
            }
        }

        // Ensure baseline retail price tier exists.
        $product->priceTiers()->updateOrCreate(
            ['tier' => 'retail', 'min_qty' => 1],
            ['price' => $product->base_price],
        );

        AuditLog::record($this->editingId ? 'product.updated' : 'product.created', $product);

        $this->showForm = false;
        session()->flash('status', 'Product saved.');
    }

    public function toggleActive(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => ! $product->is_active]);
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('sku', 'like', "%{$this->search}%"))
            ->latest()->paginate(12);

        return view('livewire.admin.products', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}

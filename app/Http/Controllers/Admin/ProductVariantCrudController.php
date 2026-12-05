<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ProductVariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Database\Eloquent\Builder;

class ProductVariantCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup(): void
    {
        CRUD::setModel(ProductVariant::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/product-variant');
        CRUD::setEntityNameStrings('product variant', 'product variants');

        $user = backpack_user();
        $permissions = [
            'list' => 'product_variant.list',
            'create' => 'product_variant.create',
            'update' => 'product_variant.update',
            'delete' => 'product_variant.delete',
            'show' => 'product_variant.list',
        ];

        foreach ($permissions as $operation => $permission) {
            if ($user && $user->can($permission)) {
                CRUD::allowAccess($operation);
            } else {
                CRUD::denyAccess($operation);
            }
        }
    }

    protected function setupListOperation(): void
    {
        CRUD::button('product_variant_filters')
            ->stack('top')
            ->meta(['products' => Product::query()->orderBy('name')->get(['id', 'name'])])
            ->view('vendor.backpack.crud.buttons.product_variant_filters');

        CRUD::setFromDb();
        $this->crud->removeColumn('product_id');
        $this->crud->removeColumn('status');

        CRUD::column([
            'name' => 'product.name',
            'label' => 'Product',
            'type' => 'text',
        ]);
        CRUD::column([
            'name' => 'status',
            'label' => 'Status',
            'type' => 'boolean',
            'options' => [0 => 'Inactive', 1 => 'Active'],
        ]);

        $this->crud->query = $this->applyFilters($this->crud->query);
    }

    private function applyFilters(Builder $query): Builder
    {
        $productId = request()->query('product_id');
        if (is_scalar($productId) && ctype_digit((string) $productId) && (int) $productId > 0) {
            $query->where('product_variants.product_id', (int) $productId);
        }

        $status = request()->query('status');
        if (in_array($status, ['0', '1', 0, 1], true)) {
            $query->where('product_variants.status', (int) $status);
        }

        return $query;
    }

    protected function setupCreateOperation(): void
    {
        CRUD::setValidation(ProductVariantRequest::class);

        CRUD::field([
            'name' => 'product_id',
            'label' => 'Product',
            'type' => 'select',
            'entity' => 'product',
            'model' => Product::class,
            'attribute' => 'name',
            'allows_null' => false,
            'attributes' => ['class' => 'form-control form-select product-searchable-select'],
        ]);
        CRUD::field('sku')->type('text');
        CRUD::field('size')->type('text');
        CRUD::field('color')->type('text');
        CRUD::field('price')->type('number')->attributes(['step' => '0.01', 'min' => '0']);
        CRUD::field('stock_qty')
            ->type('number')
            ->label('Stock Quantity')
            ->attributes(['step' => '1', 'min' => '0'])
            ->hint('On a product’s first variant, leave blank to carry forward its current stock.');
        CRUD::field('status')
            ->type('select_from_array')
            ->options([1 => 'Active', 0 => 'Inactive'])
            ->allowsNull(false);
    }

    protected function setupUpdateOperation(): void
    {
        $this->setupCreateOperation();
    }

    protected function setupShowOperation(): void
    {
        CRUD::column([
            'name' => 'product.name',
            'label' => 'Product',
            'type' => 'text',
        ]);
        CRUD::column('sku');
        CRUD::column('size');
        CRUD::column('color');
        CRUD::column('price');
        CRUD::column(['name' => 'stock_qty', 'label' => 'Stock Quantity']);
        CRUD::column([
            'name' => 'status',
            'label' => 'Status',
            'type' => 'boolean',
            'options' => [0 => 'Inactive', 1 => 'Active'],
        ]);
        CRUD::column('created_at');
    }
}

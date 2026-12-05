{{-- This file is used for menu items by any Backpack v7 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>
<x-admin-user-management-menu />

<x-backpack::menu-item title="Categories" icon="la la-question" :link="backpack_url('category')" />
<x-backpack::menu-item title="Products" icon="la la-question" :link="backpack_url('product')" />
@if (backpack_user() && backpack_user()->can('product_variant.list'))
    <x-backpack::menu-item title="Product Variants" icon="la la-tags" :link="backpack_url('product-variant')" />
@endif
<x-backpack::menu-item title="Collections" icon="la la-question" :link="backpack_url('collection')" />
@component('mail::message')
# Low Stock Alert

Dear Admin,

The following product is running low on stock:

**Product:** {{ $product->name }}  
**Current Quantity:** {{ $currentQuantity }}  
**Category:** {{ $product->category }}

Please restock as soon as possible.

@component('mail::button', ['url' => route('admin.products.edit', $product)])
View Product
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
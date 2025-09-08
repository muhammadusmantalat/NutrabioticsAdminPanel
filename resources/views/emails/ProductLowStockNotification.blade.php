@component('mail::message')
<div style="text-align:center;">
    <img src="https://ranglerzclients.pw/nutrabiotics/public/admin/assets/images/newlogo.jpeg" alt="App Icon"
        style="vertical-align: middle;margin-bottom: -3px;height: 80px;margin-bottom: 35px">
    <h3>Welcome to Nutrabiotics</h3>
</div>
@foreach ($data as $product)
    @foreach ($product->productDetails as $productDetail)
    @if ($productDetail->country_id == $user->country_id && $productDetail->remainingStock <= 50)
    <div>
        Here are product details:
        <ul style="padding-left: 16px">
            <li><strong>Product Name:</strong> {{ $product->product_name }}</li>
            <li><strong>Country:</strong> {{ $productDetail->countries->name }}</li>
            <li><strong>Product Stock:</strong> {{ $productDetail->stock }}</li>
            <li><strong>Remaining Stock:</strong> {{ $productDetail->remainingStock }}</li>
        </ul>
    </div>
    @endif
    @endforeach
@endforeach
<div>
    <div style="padding-top: 10px">
        Thanks,<br>
        Nutrabiotics
    </div>
</div>
@endcomponent


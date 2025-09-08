@component('mail::message')
<div style="align-items: center">
    <img src="https://ranglerzclients.pw/nutrabiotics/public/admin/assets/images/newlogo.jpeg" alt="App Icon"
        style="vertical-align: middle;margin-bottom: -3px;height: 80px;margin-bottom: 35px">
    <h3>Welcome to Nutrabiotics</h3>
    Dear Admin!,
    Welcome to Nutrabiotics! A stock request has been made by a Sub Admin.
    Here are the details of the request:
    <ul style="padding-left: 16px">
        <li><strong>Sub Admin Name:</strong> {{ $user->name }}</li>
        <li><strong>Sub Admin Country:</strong>{{ $user->country->name }}</li>
        <li><strong>Product Name:</strong> {{ $product->product_name }}</li>
        <li><strong>Requested Stock Quantity:</strong> {{ $stock->orderQuantity }}</li>
    </ul>
</div>
@endcomponent

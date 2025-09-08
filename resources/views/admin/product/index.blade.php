@extends('admin.layout.app')
@section('title', 'index')
@section('content')
    <div class="main-content" style="min-height: 562px;">
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="col-12">
                                    <h4>Products</h4>
                                </div>
                            </div>
                            <div class="card-body table-striped table-bordered table-responsive">
                                @auth('admin')
                                    <a class="btn btn-success mb-3" href="{{ route('product.create') }}">Add Product</a>
                                @endauth
                                <table class="table text-center" id="table_id_events">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Country</th>
                                            <th>Category</th>
                                            <th>Sub Category</th>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Description</th>
                                            @auth('admin')
                                                <th>Photo</th>
                                                <th>Status</th>
                                                <th scope="col">Actions</th>
                                            @endauth
                                            @auth('web')
                                                <th>Stock</th>
                                                <th>Remaining Stock</th>
                                                <th>Status</th>

                                                <th>Add Stock</th>
                                                <th>Re-Order Stock</th>
                                            @endauth
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $product)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                {{-- Country Secation --}}
                                                <td>
                                                    @auth('admin')
                                                        @foreach ($product->productDetails as $productDetail)
                                                            {{ $productDetail->countries->name }}
                                                            @if (!$loop->last)
                                                                ,
                                                            @endif
                                                        @endforeach
                                                    @endauth
                                                    @auth('web')
                                                        @php $firstCountry = true @endphp
                                                        @foreach ($product->productDetails as $productDetail)
                                                            @if ($productDetail->country_id == $user->country_id)
                                                                @if (!$firstCountry)
                                                                    ,
                                                                @endif
                                                                {{ $productDetail->countries->name }}
                                                                @php $firstCountry = false @endphp
                                                            @endif
                                                        @endforeach
                                                    @endauth
                                                </td>
                                                {{-- Country Secation End --}}

                                                <td>
                                                    @if ($product && $product->category && $product->category->name)
                                                        {{ $product->category->name }}
                                                    @else
                                                        <div class="text-danger"> No Category</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($product && $product->subcategory)
                                                        {{ $product->subcategory->name }}
                                                    @else
                                                        <div class="text-danger">No Subcategory</div>
                                                    @endif
                                                </td>
                                                <td>{{ $product->product_name }}</td>
                                                {{-- Price Section --}}
                                                <td>
                                                    @auth('web')
                                                        @php $currencyPrice = true @endphp
                                                        @foreach ($product->productDetails as $productDetail)
                                                            @if ($productDetail->country_id == $user->country_id)
                                                                @if (!$currencyPrice)
                                                                    ,
                                                                @endif
                                                                {{ $productDetail->currency }} {{ $productDetail->price }}
                                                                @php $currencyPrice = false @endphp
                                                            @endif
                                                        @endforeach
                                                    @endauth
                                                    @auth('admin')
                                                        @foreach ($product->productDetails as $productDetail)
                                                            {{ $productDetail->currency }} {{ $productDetail->price }}
                                                            @if (!$loop->last)
                                                                ,
                                                            @endif
                                                        @endforeach
                                                    @endauth
                                                </td>
                                                {{-- Price Section End --}}

                                                <td>{!! \Str::words($product->description, 5) !!}</td>

                                                @auth('web')
                                                    <td>
                                                        @foreach ($product->productDetails as $productDetail)
                                                            @if ($productDetail->country_id == $user->country_id)
                                                                @if ($productDetail->stock == null)
                                                                    No Stock
                                                                @else
                                                                    {{ $productDetail->stock }}
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                @endauth
                                                @auth('web')
                                                    <td>
                                                        @foreach ($product->productDetails as $productDetail)
                                                            @if ($productDetail->country_id == $user->country_id)
                                                                @if ($productDetail->remainingStock == null)
                                                                    No Found!
                                                                @else
                                                                    {{ $productDetail->remainingStock }}
                                                                @endif
                                                            @endif
                                                        @endforeach
                                                    </td>
                                                @endauth
                                                {{-- <td>
                                                    <img src="{{ asset($company->image) }}" alt="" height="50"
                                                        width="50" class="image">
                                                </td> --}}
                                                @auth('admin')
                                                    <td>
                                                        <a href="{{ route('product-photo.index', $product->id) }}">View</a>
                                                    </td>
                                                @endauth
                                                <td>
                                                    @if ($product->status == 1)
                                                        <div class="badge badge-danger badge-shadow">Block</div>
                                                    @else
                                                        <div class="badge badge-success badge-shadow">Unblock</div>
                                                    @endif
                                                </td>
                                                @auth('admin')
                                                    <td
                                                        style="display: flex;align-items: center;justify-content: center;column-gap: 8px">
                                                        @if ($product->expiry_date == null)
                                                            <a class="btn btn-primary"
                                                                href="{{ url('admin/view-discount', $product->id) }}">Discount</a>
                                                        @else
                                                            <div>
                                                                <i class=" fas fa-star"
                                                                    style="position: relative; margin:-5px 52px 0 -4px; position: absolute; color:#FFD700; font-size:15px"></i>
                                                                <button onClick="viewDetail('{{ $product->id }}')"
                                                                    type="button" class="btn btn-primary" data-toggle="modal"
                                                                    data-target="#exampleModal">Discount</button>
                                                            </div>
                                                        @endif
                                                        @if ($product->status == 1)
                                                            <a href="{{ route('product.status', ['id' => $product->id]) }}"
                                                                class="btn btn-danger"><svg xmlns="http://www.w3.org/2000/svg"
                                                                    width="24" height="24" viewBox="0 0 24 24"
                                                                    fill="none" stroke="currentColor"
                                                                    stroke-width="2"stroke-linecap="round"
                                                                    stroke-linejoin="round"class="feather feather-toggle-left">
                                                                    <rect x="1" y="5" width="22" height="14"
                                                                        rx="7" ry="7"></rect>
                                                                    <circle cx="16" cy="12" r="3">
                                                                    </circle>
                                                                </svg></a>
                                                        @else
                                                            <a href="{{ route('product.status', ['id' => $product->id]) }}"
                                                                class="btn btn-success"><svg xmlns="http://www.w3.org/2000/svg"
                                                                    width="24" height="24" viewBox="0 0 24 24"
                                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                                    stroke-linecap="round" stroke-linejoin="round"
                                                                    class="feather feather-toggle-right">
                                                                    <rect x="1" y="5" width="22" height="14"
                                                                        rx="7" ry="7"></rect>
                                                                    <circle cx="8" cy="12" r="3">
                                                                    </circle>
                                                                </svg></a>
                                                        @endif
                                                        <a class="btn btn-info"
                                                            href="{{ route('product.edit', $product->id) }}">Edit</a>
                                                        <form method="post"
                                                            action="{{ route('product.destroy', $product->id) }}">
                                                            @csrf
                                                            <input name="_method" type="hidden" value="DELETE">
                                                            <button type="submit" class="btn btn-danger btn-flat show_confirm"
                                                                data-toggle="tooltip">Delete</button>
                                                        </form>
                                                    </td>
                                                @endauth
                                                @auth('web')
                                                    <td>
                                                        @foreach ($product->productDetails as $productDetail)
                                                            @if ($productDetail->country_id == $user->country_id)
                                                                <a class="btn btn-primary"
                                                                    href="{{ route('stock.add', $product->id) }}">Add
                                                                    Stock</a>
                                                    </td>
                                            @endif
                                            @endforeach
                                            <td>
                                                <button class="btn btn-info" data-toggle="modal"
                                                    data-target="#orderModalTemplate-{{ $product->id }}"
                                                    data-product-id="{{ $product->id }}">Re Order Stock</button>
                                            </td>
                                        @endauth

                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @foreach ($data as $product)
        @auth('web')
            <div class="modal fade" id="orderModalTemplate-{{ $product->id }}" tabindex="-1" role="dialog"
                aria-labelledby="orderModalTemplateLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="orderModalTemplateLabel">Order Stock</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="orderFormTemplate-{{ $product->id }}"
                                action="{{ route('order.stock', ['product' => $product->id]) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="orderQuantityTemplate">Quantity:</label>
                                    <input type="number" class="form-control orderQuantity" id="orderQuantityTemplate"
                                        name="orderQuantity">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit Order</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endauth
    @endforeach

@endsection

@section('js')
    @if (\Illuminate\Support\Facades\Session::has('message'))
        <script>
            toastr.success('{{ \Illuminate\Support\Facades\Session::get('message') }}');
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $('#table_id_events').DataTable()

        });
    </script>
    <script>
        $(document).ready(function() {
            $("form[id^='orderFormTemplate']").submit(function(event) {
                event.preventDefault();
                var form = $(this);
                var url = form.attr('action');
                var formData = form.serialize();
                $.ajax({
                    type: "POST",
                    url: url,
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        form.closest('.modal').modal('hide');
                        toastr.success(response
                            .message);
                    },
                    error: function(xhr, status, error) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            console.log("key", key);
                            $('.' + key).addClass('is-invalid').siblings(
                                '.invalid-feedback').html(value[
                                0]);
                        });
                    }
                });
            });
        });
    </script>




    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        // Stock Order
        // End Stock Order
        $('.show_confirm').click(function(event) {
            var form = $(this).closest("form");
            var name = $(this).data("name");
            event.preventDefault();
            swal({
                    title: `Are you sure you want to delete this record?`,
                    text: "If you delete this, it will be gone forever.",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                        form.submit();
                    }
                });
        });
    </script>
    {{-- <script>
        function viewDetail(id) {
            $.ajax({
                url: '{{ URL::to('/admin/view-discount') }}',
                type: 'GET',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'id': id
                },
                success: function(response) {
                    $('#response_price').val(response.data.price);
                    $('#id').val(response.data.id);
                    $('#discount_per').val(response.data.d_per);
                    $('#discount').val(response.data.d_price);
                    $('#start_date').val(response.data.start_date);
                    $('#expiry_date').val(response.data.expiry_date);
                    calculateDiscount();
                }
            });
        }

        function calculateDiscount() {
            var discountPercentage = Number($("#discount_per").val());
            var responsePrice = Number($("#response_price").val());
            var discountAmount = (discountPercentage / 100) * responsePrice;
            var discountedPrice = responsePrice - discountAmount;
            $('#discount').val(Math.round(discountedPrice * 100) / 100);
        }

        $(document).ready(function() {
            $('#discount_per,#response_price').on('change', function() {
                calculateDiscount();
            });

            $('#discount_per').on('keyup', function() {
                if ($(this).val() > 100) {
                    $(this).val('100');
                }
                calculateDiscount();
            });
        });
    </script> --}}

@endsection

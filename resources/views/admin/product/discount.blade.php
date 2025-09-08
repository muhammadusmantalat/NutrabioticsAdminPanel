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
                                    <h4>Discounts</h4>
                                </div>
                            </div>
                            <div class="card-body table-striped table-bordered table-responsive">
                                <form method="POST" action="{{ route('update-discount', $data->id) }}"
                                    class="discount-form">
                                    @csrf
                                    @foreach ($discounts as $countryName => $productDetails)
                                        <h2>{{ $countryName }}</h2>
                                        @foreach ($productDetails as $product)
                                            <div class="form-group">
                                                <label for="phone">Product Price</label>
                                                <input type="number" name="price[]" class="form-control response_price"
                                                    value="{{ $product['price'] }}" readonly>

                                                <label for="discount-percentage" class="col-form-label">Percentage</label>
                                                <input type="number" name="d_per[]" class="form-control discount_per"
                                                    value="{{ $product['d_per'] }}">

                                                <label for="price">Discounted Price</label>
                                                <input type="number" name="d_price[]" class="form-control " id="discount"
                                                    value="{{ $product['d_price'] }}" readonly>

                                                <label for="price">Start Date</label>
                                                <input type="date" name="start_date[]" class="form-control"
                                                    value="{{ $product['start_date'] }}" >
                                                @error('start_date')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror

                                                <label for="price">Expiry Date</label>
                                                <input type="date" name="expiry_date[]" class="form-control"
                                                    value="{{ $product['expiry_date'] }}" >
                                                @error('expiry_date')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror

                                                <input type="hidden" name="product_id[]"
                                                    value="{{ $product['product_id'] }}">
                                                <input type="hidden" name="country_id[]"
                                                    value="{{ $product['country_id'] }}">
                                                <div class="modal-footer">
                                                    @if ($loop->first)
                                                        <i class="fa fa-trash delete-form text-danger"></i>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @endforeach
                                    {{-- @dd($productDetails); --}}
                                    <div class="modal-footer justify-content-center">
                                        <button type="submit" class="btn btn-primary save-form">Save</button>
                                    </div>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection



@section('js')
    <script>
        $(document).ready(function() {
            // Function to calculate discount
            function calculateDiscount(form) {
                // Traverse to find relevant input fields within the current form
                var discountPercentage = Number(form.find(".discount_per").val());
                var responsePrice = Number(form.find(".response_price").val());
                var discountField = form.find('#discount');

                // Calculate discount and update the corresponding field within the current form
                var discountAmount = (discountPercentage / 100) * responsePrice;
                var discountedPrice = responsePrice - discountAmount;
                discountField.val(Math.round(discountedPrice * 100) / 100);
            }

            // Event handler for dynamically added elements
            $('.card-body').on('change keyup', '.discount_per, .response_price', function() {
                var form = $(this).closest('.form-group');
                calculateDiscount(form);
            });

            // Initial calculation for existing forms
            $('.discount-form').each(function() {
                calculateDiscount($(this));
            });

            // Event handler to remove form
            $('.card-body').on('click', '.delete-form', function() {
                $(this).closest('.form-group').remove();
            });
        });
    </script>
@endsection

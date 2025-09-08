@extends('admin.layout.app')
@section('title', 'Dashboard')
@section('content')

    <body>
        <div class="main-content">
            <section class="section">
                <div class="section-body">
                    {{-- <a class="btn btn-primary mb-3" href="{{ url()->previous() }}">Back</a> --}}
                    <form id="add_student" action="{{ route('product.update', $data->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="row">
                            <div class="col-12 col-md-12 col-lg-12">
                                <div class="card">
                                    <h4 class="text-center my-4">Edit Product</h4>
                                    <div class="row mx-0 px-4">

                                        <div class="col-sm-4 pl-sm-0 pr-sm-3">
                                            <div class="form-group mb-2">
                                                <label>Product Name</label>
                                                <input type="text" placeholder="Product Name" name="product_name"
                                                    id="product_name" value="{{ $data->product_name }}"
                                                    class="form-control">
                                                @error('product_name')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-4 pl-sm-0 pr-sm-3">
                                            <div class="form-group mb-2">
                                                <label>Category</label>
                                                <select name="category_id" id="category-dropdown" class="form-control"
                                                    value="{{ old('category_id') }}">
                                                    <option value="" disabled selected>Select Category</option>
                                                    @foreach ($category as $country)
                                                        <option value="{{ $country->id }}"
                                                            {{ $data->category_id == $country->id ? 'selected' : '' }}>
                                                            {{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-4 pl-sm-0 pr-sm-2">
                                            <div class="form-group mb-3">
                                                <label for="state">Sub Category</label>
                                                <select class="form-control" name="subcategory_id"
                                                    id="subcategory-dropdown">
                                                    <option value="" disabled selected>Select Sub Category</option>
                                                    @foreach ($subcategory as $category)
                                                        <option value="{{ $category->id }}"
                                                            {{ $data->subcategory_id == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('subcategory_id')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Country and Prices --}}
                                    <div class="row mx-0 px-4">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-primary mb-3" id="addSizeBtn">Add
                                                Countries</button>
                                            <div id="sizeInputs">
                                                @foreach ($data->productDetails as $productDetail)
                                                    <div class="row justify-content-center mb-3">
                                                        <div class="col-md-5 mb-1">
                                                            <div class="form-group">
                                                                <label>Country</label>
                                                                <select name="country_id[]" id="country-dropdown"
                                                                    class="form-control">
                                                                    <option value="" disabled selected>Select Country
                                                                    </option>
                                                                    @foreach ($countries as $country)
                                                                        <option value="{{ $country->id }}"
                                                                            {{ $productDetail->country_id == $country->id ? 'selected' : '' }}>
                                                                            {{ $country->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('country')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-5 mb-1">
                                                            <div class="form-group input-group mb-3">
                                                                <label class="w-100">Currency & Price</label>
                                                                <span class="p-0 input-group-text" id="basic-addon2">
                                                                    <input type="text" name="currency[]" id="currency"
                                                                        class="form-control" placeholder="$"
                                                                        value="{{ $productDetail->currency }}"
                                                                        style="width: 60px">
                                                                </span>
                                                                <input type="number" name="price[]" id="price"
                                                                    value={{ $productDetail->price }} class="form-control"
                                                                    placeholder="Enter Price">
                                                                <div class="w-100">
                                                                    @error('price')
                                                                        <div class="text-danger">{{ $message }}</div>
                                                                    @enderror
                                                                    @error('currency')
                                                                        <div class="text-danger">{{ $message }}</div>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2 align-self-end">
                                                            <button type="button" class="btn btn-danger removeBtn"
                                                                style="margin-bottom: 32px">
                                                                <i class="fas fa-trash-alt"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    {{-- Country And Prices End --}}
                                    <div class="mx-0 px-4">
                                        <div class="col-sm-12 pl-sm-0 pr-sm-2">
                                            <div class="form-group mb-3">
                                                <label>Description</label>
                                                <textarea name="description" class="form-control">{{ $data->description }}</textarea>
                                                @error('description')
                                                    <div class="text-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center row">
                                        <div class="col">
                                            <button type="submit" class="btn btn-success mr-1 btn-bg"
                                                id="submit">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </body>
@endsection

@section('js')
    @if (\Illuminate\Support\Facades\Session::has('message'))
        <script>
            toastr.success('{{ \Illuminate\Support\Facades\Session::get('message') }}');
        </script>
    @endif
    <script>
        $(document).ready(function() {
            $('#category-dropdown').on('change', function() {
                var category_id = this.value;
                $("#subcategory-dropdown").html('');
                $.ajax({
                    url: "{{ url('admin/get-subcategory-by-category') }}",
                    type: "POST",
                    data: {
                        category_id: category_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#subcategory-dropdown').html(
                            '<option value="">Select Sub Category</option>');
                        $.each(result.SubCategory, function(key, value) {
                            $("#subcategory-dropdown").append('<option value="' + value
                                .id +
                                '">' + value.name + '</option>');
                        });
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#addSizeBtn').click(function() {

                $('#sizeInputs').append(
                    '<div class="row justify-content-center mb-3">' +
                    '<div class="col-md-5 mb-1">' +
                    '<div class="form-group">' +
                    '<label>Country</label>' +
                    '<select name="country_id[]" id="country-dropdown" class="form-control">' +
                    '<option value="" disabled selected>Select Country</option>' +
                    '@foreach ($countries as $country)' +
                    '<option value="{{ $country->id }}">{{ $country->name }}</option>' +
                    '@endforeach' +
                    '</select>' +
                    '@error('country')<div class="text-danger">{{ $message }}</div>@enderror' +
                    '</div>' +
                    '</div>' +
                    '<div class="col-md-5 mb-1">' +
                    '<div class="form-group input-group mb-3">' +
                    '<label class="w-100">Currency & Price</label>' +
                    '<span class="p-0 input-group-text" id="basic-addon2">' +
                    '<input type="text" name="currency[]" id="currency"' +
                    '" class="form-control" placeholder="$"  style="width: 60px">' +
                    '</span>' +
                    '<input type="number" name="price[]" id="price"' +
                    '" class="form-control" placeholder="Enter Price">' +
                    '<div class="w-100">' +
                    '@error('price')<div class="text-danger">{{ $message }}</div>@enderror' +
                    '@error('currency')<div class="text-danger">{{ $message }}</div>@enderror' +
                    '</div>' +
                    '</div>' +
                    '</div>' +

                    '<div class="col-md-2 align-self-end mb-1">' +
                    '<button type="button" class="btn btn-danger removeBtn" style="margin-bottom: 32px">' +
                    '<i class="fas fa-trash-alt"></i>' +
                    '</button>' +
                    '</div>' +
                    '</div>'
                );
            });

            $(document).on('click', '.removeBtn', function() {
                $(this).closest('.row').remove();
            });
        });
    </script>
@endsection

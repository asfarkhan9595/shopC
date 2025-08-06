@extends('admin.layouts.app')

@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Product</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('product.index') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <form action="" method="post" name="productForm" id="productForm">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="title" class="form-control" placeholder="Title" value="{{ $products->title }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="slug">Slug</label>
                                        <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" readonly value="{{ $products->slug }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="short_description">Short Description</label>
                                        <textarea name="short_description" id="short_description" cols="30" rows="10" class="summernote" placeholder="short_description">{{ $products->short_description }} </textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="description">Description</label>
                                        <textarea name="description" id="description" cols="30" rows="10" class="summernote" placeholder="Description">{{ $products->description }} </textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="shipping_returns">Shipping & Return</label>
                                        <textarea name="shipping_returns" id="shipping_returns" cols="30" rows="10" class="summernote" placeholder="Shipping & Returns">{{ $products->shipping_returns }} </textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Media</h2>
                            <div id="image" class="dropzone dz-clickable">
                                <div class="dz-message needsclick">
                                    <br>Drop files here or click to upload.<br><br>
                                </div>
                            </div>
                            <div id="dropzone-error" class="text-danger mt-2"></div>
                        </div>
                    </div>

                    <div class="row" id="product-gallery">
                        @foreach ($products->product_images as $image)
                        <div class="col-md-3" id="image-row-{{ $image->id }}">
                            <div class="card">
                                <!-- Only include existing_image_ids here -->
                                <input type="hidden" name="existing_image_ids[]" value="{{ $image->id }}">

                                <img src="{{ asset('uploads/product/small/' . $image->image) }}" class="card-img-top" alt="Product Image">

                                <div class="card-body">
                                    <a href="javascript:void(0)" onclick="deleteImage('{{ $image->id }}')" class="btn btn-danger">Delete</a>

                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Pricing</h2>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="price">Price</label>
                                        <input type="text" name="price" id="price" class="form-control" placeholder="Price" value="{{ $products->price }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="compare_price">Compare at Price</label>
                                        <input type="text" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price" value="{{ $products->compare_price }}">
                                        <p class="text-muted mt-3">
                                            To show a reduced price, move the product’s original price into Compare at price. Enter a lower value into Price.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Inventory</h2>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sku">SKU (Stock Keeping Unit)</label>
                                        <input type="text" name="sku" id="sku" class="form-control" placeholder="sku" value="{{ $products->sku }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="barcode">Barcode</label>
                                        <input type="text" name="barcode" id="barcode" class="form-control" placeholder="Barcode" value="{{ $products->barcode }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="hidden" name="track_qty" value="No">
                                            <input class="custom-control-input" type="checkbox" id="track_qty" name="track_qty" value="Yes" {{ $products->track_qty == 'Yes'? 'checked':'' }}>
                                            <label for="track_qty" class="custom-control-label">Track Quantity</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Qty" value="{{ $products->qty }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Related products</h2>
                            <div class="mb-3">
                                <select class="related-product w-100" name="related_products[]" multiple="multiple">
                                    @if (!empty($relatedProducts))
                                    @foreach ($relatedProducts as $relatedProduct)
                                    <option value="{{$relatedProduct->id}}" selected>{{ $relatedProduct->title }}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>  
                </div>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Product status</h2>
                            <div class="mb-3">
                                <select name="status" id="status" class="form-control">

                                    <option value="1" {{ $products->status == 1? 'selected':'' }}>Active</option>
                                    <option value="0" {{ $products->status == 0? 'selected':'' }}>Block</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <h2 class="h4  mb-3">Product category</h2>
                            <div class="mb-3">
                                <label for="category">Category</label>
                                <select name="category_id" id="category" class="form-control">
                                    <option value="">Select Category</option>

                                    @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ $products->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach


                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="sub_category">Sub Category</label>
                                <select name="sub_category_id" id="sub_category" class="form-control">
                                    <option value="">Select Sub Category</option>

                                    @foreach ($sub_categories as $sub_category )
                                    <option value="{{ $sub_category->id }}" {{ $products->sub_category_id == $sub_category->id ? 'selected' : '' }}> {{ $sub_category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Product brand</h2>
                            <div class="mb-3">
                                <select name="brand_id" id="brand_id" class="form-control">
                                    <option value="">Select Brand</option>
                                    @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}" {{ $products->brand_id == $brand->id ?'selected':'' }}>{{ $brand->name }}</option>
                                    @endforeach
                                </select>

                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Featured product</h2>
                            <div class="mb-3">
                                <select name="is_featured" id="is_featured" class="form-control">
                                    <option value="No" {{ $products->is_featured == 'NO'? 'selected':''}}>No</option>
                                    <option value="Yes" {{ $products->is_featured == 'Yes'? 'selected':''}}>Yes</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('product.index') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </div>
    </form>
    <!-- /.card -->
</section>
<!-- /.content -->
@endsection

@section('customJs')
<script>
    $('.related-product').select2({
        ajax: {
            url: '{{route("product.getRelatedProduct")}}',
            dataType: 'json',
            tags: true,
            multiple: true,
            minimumInputLength: 3,
            processResults: function(data) {
                return {
                    results: data.tags
                };
            }
        }
    });
    $(document).ready(function() {
        $("#slug").prop("readonly", true);
        $("#title").change(function() {

            element = $(this);

            $.ajax({
                url: '{{ route("getSlug") }}',
                type: 'get',
                data: {
                    title: element.val()
                },
                dataType: 'json',
                success: function(response) {
                    if (response['status'] == true) {
                        $("#slug").val(response["slug"]);

                    }
                }
            });
        });

        $("#productForm").submit(function(event) {
            event.preventDefault();
            var formArray = $(this).serializeArray();
            $.ajax({
                url: '{{ route("product.update",$products->id) }}',
                type: 'put',
                data: formArray,
                dataType: 'json',
                success: function(response) {
                    if (response['status'] == true) {
                        window.location.href = "{{ route('product.index') }}"
                    } else {
                        $('.text-danger').remove();

                        $.each(response.error, function(fieldName, errorMessages) {
                            var input = $(`[name="${fieldName}"]`);
                            if (input.length) {
                                input.after(`<span class="text-danger">${errorMessages[0]}</span>`);
                            }
                        });
                    }
                },
                error: function() {
                    console.log("Somthing went wrong!");
                }
            });
        });
    });

    // Sub Category fetch
    $('#category').change(function() {
        var categoryId = $(this).val();

        // Clear existing options
        $('#sub_category').empty().append('<option value="">Loading...</option>');

        if (categoryId) {
            $.ajax({
                url: '{{ route("getSubcategories") }}',
                type: 'GET',
                data: {
                    category_id: categoryId
                },
                success: function(response) {
                    $('#sub_category').empty().append('<option value="">Select Sub Category</option>');
                    $.each(response.subCategories, function(key, subCategory) {
                        $('#sub_category').append(`<option value="${subCategory.id}">${subCategory.name}</option>`);
                    });
                },
                error: function() {
                    $('#sub_category').empty().append('<option value="">Error loading subcategories</option>');
                }
            });
        } else {
            $('#sub_category').empty().append('<option value="">Select Sub Category</option>');
        }
    });

    Dropzone.autoDiscover = false;
    const dropzone = $("#image").dropzone({

        url: "{{ route('temp-images.create') }}",
        maxFiles: 10,
        paramName: 'image',
        addRemoveLinks: true,
        acceptedFiles: "image/jpeg,image/png,image/gif",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(file, response) {
            console.log(response.image_id);
            var html = ` <div class="col-md-3" id="image-row-${response.image_id}">
            <div class="card">
                <input type="hidden" name="image_array[]" value="${response.image_id}">
                <img src="${response.imgThumbPath}" class="card-img-top" alt="Product Image">
                <div class="card-body">
                <input type="hidden" name="deleted_image_ids[]" value="${response.image_id}">

                 <a href="javascript:void(0)"onclick= "deleteNewImage(${response.image_id})" class="btn btn-danger">Delete</a>

                </div>
            </div>
        </div>`;
            $("#product-gallery").append(html);

        },
        error: function(file, response) {
            const friendlyMessage = "The selected image format is not supported. Please upload a JPG, JPEG, PNG, or GIF.";
            $('#dropzone-error').text(friendlyMessage);
        },

        // addedfile: function(file) {
        //     $('#dropzone-error').text('');
        //     this.emit("thumbnail", file, URL.createObjectURL(file)); // optional
        // },

        complete: function(file) {
            this.removeFile(file);
        }
    });

    function deleteNewImage(id) {
        $("#image-row-" + id).remove();
    }

    function deleteImage(id) {
        if (!confirm("Are you sure you want to delete this image?")) return;

        $.ajax({
            url: "{{ route('product-images.delete', ['id' => 'REPLACE_ID']) }}".replace('REPLACE_ID', id, ),

            type: 'DELETE',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.status) {
                    $('#image-row-' + id).remove();
                } else {
                    alert("Failed to delete image.");
                }
            },
            error: function() {
                alert("Something went wrong. Please try again.");
            }
        });
    }
</script>
@endsection
@extends('layouts.app')
@section('content')
    <div class="row mt-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Tambah Data</h5>
                </div><!-- end card header -->

                <div class="card-body">
                    <form action="{{ route('produk.update', $produk->id) }}" class="row g-3" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <div class="">Image </div>
                            <input type="file"
                                class="form-control @error('image')
                                is-invalid
                            @enderror"
                                name="image" aria-label="file example">

                            @error('image')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>


                        <div class="col-md-6">
                            <div class="">File</div>
                            <input type="file"
                                class="form-control @error('pdf')
                                is-invalid
                            @enderror"
                                name="pdf" aria-label="pdf example">

                            @error('pdf')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="col-md-6">
                            <label for="validationDefault02" class="form-label">Title</label>
                            <input type="text"
                                class="form-control  @error('title')
                                is-invalid
                            @enderror"
                                id="validationDefault02" value="{{ old('title', $produk->title) }}" name="title">

                            @error('title')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="col-md-6">
                            <label for="validationDefault02" class="form-label ">Deskripsi</label>
                            <input type="text"
                                class="form-control @error('deskripsi')
                                is-invalid
                            @enderror"
                                id="validationDefault02" value="{{ old('deskripsi', $produk->deskripsi) }}" name="deskripsi">


                            @error('deskripsi')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault02" class="form-label ">Price</label>
                            <input type="number"
                                class="form-control @error('price')
                                is-invalid
                            @enderror"
                                id="validationDefault02" value="{{ old('price', $produk->price) }}" name="price">


                            @error('price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault02"
                                class="form-label">Stock</label>
                            <input type="number" class="form-control @error('stock')
                                is-invalid
                            @enderror" id="validationDefault02" value="{{ old('stock', $produk->stock) }}"
                                name="stock">

                            @error('stock')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror

                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Submit form</button>
                        </div>
                    </form>
                </div> <!-- end card-body -->
            </div> <!-- end card-->
        </div> <!-- end col -->
    </div>
@endsection

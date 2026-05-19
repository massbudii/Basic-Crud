@extends('layouts.app')
@section('content')
    <div class="row mt-5">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h5 class="card-title mb-0">Basic Datatable</h5>
                </div><!-- end card header -->

                <div class="card-body">
                    <a href="{{ route('produk.create') }}" class="btn btn-md btn-success mb-3">ADD PRODUCT</a>
                    <table id="datatable" class="table table-bordered dt-responsive table-responsive nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>File</th>
                                <th>Title</th>
                                <th>Deskripsi</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th style="width:5%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($produk as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><img src="{{ asset('storage/' . $item->image) }}" class="rounded"
                                            style="width: 100px" alt=""></td>
                                    <td>
                                        <a href="{{ asset('storage/' . $item->pdf) }}" target="_blank"
                                            class="btn-primary"><i class="fa-regular fa-file-pdf"></i></a>
                                    </td>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->deskripsi }}</td>
                                    <td>{{ 'Rp', number_format($item->price), 2, ',', '.' }}</td>
                                    <td>{{ $item->stock }}</td>
                                    <td>
                                        <a href="{{ route('produk.edit', $item->id) }}"> <i
                                                class="fa-solid fa-pen-to-square"></i></a>


                                        <a href="#" class="btn btn-icon btn-sm bg-danger-subtle"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal1{{ $item->id }}"
                                            title="Hapus">
                                            <i class="mdi mdi-delete fs-14 text-danger"></i>
                                        </a>


                                    </td>
                                </tr>
                                {{-- Modal Hapus --}}
                                <div class="modal fade" id="deleteModal1{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">Konfirmasi Hapus</h5>

                                                <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                Apakah anda yakin ingin menghapus data
                                                <b>{{ $item->title }}</b> ?
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <form action="{{ route('produk.destroy', $item->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            @empty
                                <tr>
                                    <td class="text-center text-danger" colspan="8">
                                        Data belum ada
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <h1>Dashboard Data IKM</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $users->count() }}</h3>
                            <p>Total Tenant</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $businesses->count() }}</h3>
                            <p>Total Tenant Fesyen</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-store"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $businesses->count() }}</h3>
                            <p>Total Tenant Kriya</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Data Peserta
                    </h3>
                </div>
                <div class="card-body">
                    <table id="users-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Kota</th>
                                <th>Provinsi</th>
                                <th>Tahun Program</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->nama }}</td>
                                    <td>{{ $user->alamat }}</td>
                                    <td>{{ $user->no_hp }}</td>
                                    <td>{{ $user->kota }}</td>
                                    <td>{{ $user->provinsi }}</td>
                                    <td>{{ $user->tahun_program }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card mt-4">
                <div class="card-header">
                    <h3 class="card-title">
                        Data Business
                    </h3>
                </div>
                <div class="card-body">
                    <table id="business-table" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Nama Usaha</th>
                                <th>Kategori</th>
                                <th>Jenis Produk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($businesses as $business)
                                <tr>
                                    <td>{{ $business->nama_usaha }}</td>
                                    <td>
                                        <span class="badge badge-success">
                                            {{ $business->kategori_usaha }}
                                        </span>
                                    </td>
                                    <td>{{ $business->jenis_produk }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#users-table').DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10
            });

            $('#business-table').DataTable({
                responsive: true,
                autoWidth: false,
                pageLength: 10
            });
        });
    </script>
@endpush

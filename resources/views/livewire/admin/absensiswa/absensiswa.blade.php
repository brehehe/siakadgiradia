@section('style')
    <link href="{{ asset('assets/admin') }}/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css"
        rel="stylesheet">
@endsection
<div class="page-wrapper">
    <div class="container-fluid">
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-5 align-self-center">
                    <h4 class="page-title">Data Kurikulum</h4>
                    <div class="d-flex align-items-center">

                    </div>
                </div>
                <div class="col-7 align-self-center">
                    <div class="d-flex no-block justify-content-end align-items-center">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="/admin">Home</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">Data Kurikulum</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="alt_pagination" class="table table-bordered display" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style='width:40px'>No</th>
                                        <th>Jadwal Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Guru</th>
                                        <th>Hari</th>
                                        <th>Mulai</th>
                                        <th>Selesai</th>
                                        <th>Ruangan</th>
                                        <th>Daftar Hadir</th>
                                        <th style='width:70px'>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>20162</td>
                                        <td>Semester Genap 2016/2017</td>
                                        <td>2016/2017</td>
                                        <td>2016/2017</td>
                                        <td>2016/2017</td>
                                        <td>2016/2017</td>
                                        <td>2016/2017</td>
                                        <td>Ya</td>
                                        <td>
                                            <a class='btn btn-success btn-xs' style="color: white"><span
                                                    class='icon-Pencil'></span></a>
                                            <a class='btn btn-danger btn-xs' style="color: white"><span
                                                    class='ti-trash'></span></a>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th style='width:40px'>No</th>
                                        <th>Jadwal Pelajaran</th>
                                        <th>Kelas</th>
                                        <th>Guru</th>
                                        <th>Hari</th>
                                        <th>Mulai</th>
                                        <th>Selesai</th>
                                        <th>Ruangan</th>
                                        <th>Daftar Hadir</th>
                                        <th style='width:70px'>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@section('script')
    <script src="{{ asset('assets/admin') }}/assets/extra-libs/DataTables/datatables.min.js"></script>
    <script src="{{ asset('assets/admin') }}/dist/js/pages/datatable/datatable-basic.init.js"></script>
@endsection

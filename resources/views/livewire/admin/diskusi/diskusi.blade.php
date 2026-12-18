<main id="main-container">
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-10">
                    <h1 class="mb-2 h3 fw-bold">
                        {{ $title }} @section('title', "$title - ")
                    </h1>
                    <h2 class="mb-0 h6 fw-medium text-muted">
                        {{ $application }}
                    </h2>
                </div>
                <div class="col-2 text-end">
                    <div class="btn-group">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Content -->
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header">
                <h3 class="block-title">
                    Table Bahan dan Tugas
                </h3>
                <div class="block-options">
                </div>
            </div>
            @include('layouts.admin.page-search')
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Jadwal Pelajaran</th>
                                <th>Kelas</th>
                                <th>Guru</th>
                                <th>Hari</th>
                                <th>mulai</th>
                                <th>selesai</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detailtimetable ?? '' as $item)
                                <tr>
                                    <th class="text-center" scope="row">
                                        {{ $detailtimetable->currentPage() * $perPage - $perPage + $loop->iteration }}
                                    </th>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->nama_mapel }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->nama_kelas }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->nama_lengkap }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->hari }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->mulai }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->selesai }}
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="/admin/detaildiskusi/{{ $item->id_detailjadwal }}/{{ $item->id_guru }}"
                                                class="btn btn-sm btn-light"><i class="fa fa-fw fa-book"
                                                    title="edit"></i> Masuk Forum Diskusi</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        {{ $detailtimetable->links() }}
                    </div>
                    <div class="mt-2 mb-4 text-right col text-muted">
                        Showing {{ $detailtimetable->firstItem() }} to {{ $detailtimetable->lastItem() }} out of
                        {{ $detailtimetable->total() }} results
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

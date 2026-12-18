<main id="main-container">
    @include('livewire.admin.detailjadwal.detailjadwal-modal')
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
                        <button type="button" class="btn btn-rounded btn-outline-success" data-toggle="modal"
                            data-target="#create"><i class="mr-1 fa fa-fw fa-plus"></i> Tambah</button>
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
                    Table Detail Jadwal
                </h3>
                <div class="block-options">
                </div>
            </div>
            @if ($type == 'data') @include('layouts.admin.page-search') @endif
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Nama Pengajar</th>
                                <th>Mata Pelajaran</th>
                                <th>Hari</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($detail_timetable ?? '' as $item)
                                <tr>
                                    <th class="text-center" scope="row">
                                        {{ $detail_timetable->currentPage() * $perPage - $perPage + $loop->iteration }}
                                    </th>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->mulai }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->selesai }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->teacher->nama_lengkap }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->subject->nama_mapel }}
                                    </td>
                                    <td class="font-w600 font-size-sm">
                                        {{ $item->hari }}
                                    </td>
                                    <td>
                                        @if ($item->status == 'Aktif')
                                            <span class="badge badge-success">{{ $item->status }}</span>
                                        @elseif($item->status == 'Tidak')
                                            <span class="badge badge-danger">{{ $item->status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button data-toggle="modal" data-target="#edit" class="btn btn-sm btn-warning" title="Edit" wire:click="edit({{ $item->id }})">
                                                <i class="fa fa-fw fa-pencil-alt"></i>
                                            </button>
                                            <button
                                                onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $item->id }})" title="hapus"
                                                class="btn btn-sm btn-light" data-toggle="tooltip"
                                                title="Remove Client">
                                                <i class="fa fa-fw fa-times"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col">
                        {{ $detail_timetable->links() }}
                    </div>
                    <div class="mt-2 mb-4 text-right col text-muted">
                        Showing {{ $detail_timetable->firstItem() }} to {{ $detail_timetable->lastItem() }} out of
                        {{ $detail_timetable->total() }} results
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

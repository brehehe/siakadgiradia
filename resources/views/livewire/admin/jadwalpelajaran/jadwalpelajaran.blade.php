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
                        @if ($type == 'data')
                            <a href="/admin/jadwalpelajaran/tambah" class="btn btn-rounded btn-outline-success">
                                <i class="mr-1 fa fa-fw fa-plus"></i> Tambah
                            </a>
                        @elseif($type == 'tambah' || is_numeric($type))
                            <button type="button" class="btn btn-rounded btn-outline-dark" wire:click="type('data')"><i
                                    class="mr-1 fa fa-fw fa-chevron-left"></i> Kembali</button>
                        @endif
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
                @if ($type == 'data') Table Jadwal Pelajaran @elseif($type == 'tambah')
                    Tambah Jadwal Pelajaran @elseif(is_numeric($type)) Edit Jadwal Pelajaran @endif
                </h3>
                <div class="block-options">
                </div>
            </div>
            @if ($type == 'data') @include('layouts.admin.page-search') @endif
            <div class="block-content">
                @if ($type == 'data')
                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead>
                                <tr>
                                    <th class="text-center">NO</th>
                                    <th>Tahun Akademik</th>
                                    <th>Kelas</th>
                                    <th>Ruangan</th>
                                    <th>Aktif</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timetable ?? '' as $item)
                                    <tr>
                                        <td class="text-center font-size-sm">
                                            <strong>{{ $timetable->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                                        </td>
                                        <td>
                                            {{ $item->year->name_year }}
                                        </td>
                                        <td>
                                            {{ $item->classmate->nama_kelas }}
                                        </td>
                                        <td>
                                            {{ $item->room->name_room }}
                                        </td>
                                        <td>
                                            @if ($item->status == 'Ya')
                                                <span class="badge badge-success">{{ $item->status }}</span>
                                            @elseif($item->status == 'Tidak')
                                                <span class="badge badge-danger">{{ $item->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="/admin/detailjadwal/{{ $item->id }}" class="btn btn-sm btn-light"><i class="fa fa-fw fa-eye"></i></a>
                                                <a href="/admin/jadwalpelajaran/{{ $item->id }}"
                                                    class="btn btn-sm btn-light"><i class="fa fa-fw fa-pencil-alt"
                                                        title="edit"></i></a>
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
                            {{ $timetable->links() }}
                        </div>
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $timetable->firstItem() }} to {{ $timetable->lastItem() }} out of
                            {{ $timetable->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="form-group">
                            <label for="">Tahun Akademik</label>
                            <select id="category-dropdown" class="form-control @error('year_id') is-invalid @enderror"
                                wire:model.defer="year_id">
                                <option value=" ">-> Pilih Tahun Akademik <-</option>
                                        @foreach ($year as $item)
                                <option value="{{ $item->id }}">{{ $item->name_year }}</option>
                @endforeach
                </select>
                @error('year_id') <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="">Kelas</label>
                <select id="category-dropdown" class="form-control @error('classmate_id') is-invalid @enderror"
                    wire:model.defer="classmate_id">
                    <option value=" ">-> Pilih Kelas <-</option>
                            @foreach ($classmate as $item)
                    <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                    @endforeach
                </select>
                @error('classmate_id') <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <label for="">Ruangan</label>
                <select id="category-dropdown" class="form-control @error('room_id') is-invalid @enderror"
                    wire:model.defer="room_id">
                    <option value=" ">-> Pilih Ruangan <-</option>
                            @foreach ($room as $item)
                    <option value="{{ $item->id }}">{{ $item->name_room }}</option>
                    @endforeach
                </select>
                @error('room_id') <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            <div class="form-group">
                <div class="form-group">
                    <label for="">Status</label>
                    <select wire:model.defer="status"
                        class="form-control @error('status') is-invalid @enderror">
                        <option value=" ">-> Pilih Status <-</option>
                        <option value="Ya">Ya</option>
                        <option value="Tidak">Tidak</option>
                    </select>
                    @error('status') <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="mb-4">
                <button id="submit" type="submit" class="btn @if ($type == 'tambah') btn-success @elseif(is_numeric($type)) btn-warning @endif w-100">
                    <i class="fa @if ($type == 'tambah') fa-plus @elseif(is_numeric($type)) fa-pencil-alt @endif mr-1">

                    </i>
                    @if ($type == 'tambah') Tambah
                    @elseif(is_numeric($type)) Perbarui @endif
                </button>
            </div>
            </form>
            @endif
        </div>
    </div>
    </div>
</main>

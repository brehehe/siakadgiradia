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
                        <a href="/admin/ruangan/tambah" class="btn btn-rounded btn-outline-success">
                            <i class="mr-1 fa fa-fw fa-plus"></i> Tambah
                        </a>
                        @elseif($type == 'tambah' || is_numeric($type))
                        <button type="button" class="btn btn-rounded btn-outline-dark" wire:click="type('data')">
                            <i class="mr-1 fa fa-fw fa-chevron-left"></i> Kembali
                        </button>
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
                    @if ($type == 'data') Table Ruangan @elseif($type == 'tambah')
                    Tambah Ruangan @elseif(is_numeric($type)) Edit Ruangan @endif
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
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Kode Ruangan</th>
                                <th>Nama Gedung</th>
                                <th>Nama Ruangan</th>
                                <th>Kapasitas Belajar</th>
                                <th>Kapasitas Ujian</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($room ?? '' as $item)
                            <tr>
                                <th class="text-center" scope="row">
                                    {{ $room->currentPage() * $perPage - $perPage + $loop->iteration }}
                                </th>
                                <td class="font-w600 font-size-sm">
                                    {{ $item->kode }}
                                </td>
                                <td class="font-w600 font-size-sm">
                                    {{ $item->tower->name_tower }}
                                </td>
                                <td class="font-w600 font-size-sm">
                                    {{ $item->name_room }}
                                </td>
                                <td class="font-w600 font-size-sm">
                                    {{ $item->kapasitas_belajar }}
                                </td>
                                <td class="font-w600 font-size-sm">
                                    {{ $item->kapasitas_ujian }}
                                </td>
                                <td class="font-w600 font-size-sm">
                                    {{ $item->keterangan }}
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
                                        <a href="/admin/ruangan/{{ $item->id }}"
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
                        {{ $room->links() }}
                    </div>
                    <div class="mt-2 mb-4 text-right col text-muted">
                        Showing {{ $room->firstItem() }} to {{ $room->lastItem() }} out of
                        {{ $room->total() }} results
                    </div>
                </div>
                @elseif($type == 'tambah' || is_numeric($type))
                <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                    <div class="form-group">
                        <label for="">Kode</label>
                        <input type="text" class="form-control @error('kode') is-invalid @enderror"
                        wire:model.defer="kode" autofocus placeholder="Kode...">
                        @error('kode') <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="">Nama Gedung</label>
                        <div wire:ignore>
                            <select id="category-dropdown" class="form-control" wire:model.defer="tower_id">
                                <option value=" ">-> Pilih Nama Gedung <-</option>
                                    @foreach ($tower as $item)
                                    <option value="{{ $item->id }}">{{ $item->name_tower }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('tower_id') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Nama Ruangan</label>
                                    <input type="text" class="form-control @error('name_room') is-invalid @enderror"
                                    wire:model.defer="name_room" placeholder="Nama Ruangan...">
                                    @error('name_room') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Kapasitas Belajar</label>
                                    <input type="text"
                                    class="form-control @error('kapasitas_belajar') is-invalid @enderror"
                                    wire:model.defer="kapasitas_belajar" placeholder="Kapasitas Belajar...">
                                    @error('kapasitas_belajar') <span
                                    class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Kapasitas Ujian</label>
                                    <input type="text"
                                    class="form-control @error('kapasitas_ujian') is-invalid @enderror"
                                    wire:model.defer="kapasitas_ujian" placeholder="Kapasitas Ujian...">
                                    @error('kapasitas_ujian') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Keterangan</label>
                            <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                            wire:model.defer="keterangan" placeholder="Keterangan...">
                            @error('keterangan') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Status</label>
                            <select wire:model.defer="status"
                            class="form-control @error('status') is-invalid @enderror">
                            <option value=" ">-> Pilih Status <-< /option>
                                <option value="Ya">Ya</option>
                                <option value="Tidak">Tidak</option>
                            </select>
                            @error('status') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <button id="submit" type="submit"
                            class="btn @if ($type == 'tambah') btn-success @elseif(is_numeric($type)) btn-warning @endif
                            w-100"><i
                            class="fa @if ($type == 'tambah') fa-plus @elseif(is_numeric($type)) fa-pencil-alt @endif
                            mr-1"></i>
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
@push('scripts')
<script>
    $(document).ready(function() {
        $('#category-dropdown').select2();
        $('#category-dropdown').on('change', function(e) {
            let data = $(this).val();
            @this.set('tower_id', data);
        });
        window.livewire.on('productStore', () => {
            $('#category-dropdown').select2();
        });
    });
</script>
@endpush

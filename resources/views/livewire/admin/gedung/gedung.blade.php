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
                            <a href="/admin/gedung/tambah" class="btn btn-rounded btn-outline-success"><i
                                    class="mr-1 fa fa-fw fa-plus"></i> Tambah</a>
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
                @if ($type == 'data') Table Gedung @elseif($type == 'tambah')
                    Tambah Gedung @elseif(is_numeric($type)) Edit Gedung @endif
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
                                    <th>Kode Gedung</th>
                                    <th>Nama Gedung</th>
                                    <th>Jumlah Lantai</th>
                                    <th>Panjang</th>
                                    <th>Tinggi</th>
                                    <th>Lebar</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tower ?? '' as $item)
                                    <tr>
                                        <th class="text-center" scope="row">
                                            {{ $tower->currentPage() * $perPage - $perPage + $loop->iteration }}
                                        </th>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->kode }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->name_tower }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->lantai }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->panjang }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->tinggi }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->lebar }}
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
                                                <a href="/admin/gedung/{{ $item->id }}"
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
                            {{ $tower->links() }}
                        </div>
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $tower->firstItem() }} to {{ $tower->lastItem() }} out of
                            {{ $tower->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="">Kode</label>
                                        <input type="text" class="form-control @error('kode') is-invalid @enderror"
                                            wire:model.defer="kode" autofocus placeholder="Kode...">
                                        @error('kode') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="">Nama Gedung</label>
                                        <input type="text" class="form-control @error('name_tower') is-invalid @enderror"
                                            wire:model.defer="name_tower" placeholder="Nama Gedung...">
                                        @error('name_tower') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="">Jumlah Lantai</label>
                                        <input type="text" class="form-control @error('lantai') is-invalid @enderror"
                                            wire:model.defer="lantai" placeholder="Jumlah Lantai...">
                                        @error('lantai') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="">Panjang</label>
                                        <input type="text" class="form-control @error('panjang') is-invalid @enderror"
                                            wire:model.defer="panjang" placeholder="Panjang...">
                                        @error('panjang') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="">Tinggi</label>
                                        <input type="text" class="form-control @error('tinggi') is-invalid @enderror"
                                            wire:model.defer="tinggi" placeholder="Tinggi...">
                                        @error('tinggi') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group">
                                <label for="">Lebar</label>
                                <input type="text" class="form-control @error('lebar') is-invalid @enderror"
                                    wire:model.defer="lebar" placeholder="Lebar...">
                                @error('lebar') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group">
                                <label for="">Keterangan</label>
                                <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                                    wire:model.defer="keterangan" placeholder="Keterangan...">
                                @error('keterangan') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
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

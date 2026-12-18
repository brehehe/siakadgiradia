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
                            <a href="/admin/rentangnilai/tambah" class="btn btn-rounded btn-outline-success"><i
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
                @if ($type == 'data') Table Rentang Nilai @elseif($type ==
                        'tambah')
                    Tambah Rentang Nilai @elseif(is_numeric($type)) Edit Rentang Nilai @endif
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
                                    <th>Dari</th>
                                    <th>Sampai</th>
                                    <th>Grade</th>
                                    <th>Keterangan</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($grade ?? '' as $item)
                                    <tr>
                                        <th class="text-center" scope="row">
                                            {{ $grade->currentPage() * $perPage - $perPage + $loop->iteration }}
                                        </th>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->dari }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->sampai }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->nilai }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->keterangan }}
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="/admin/rentangnilai/{{ $item->id }}"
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
                            {{ $grade->links() }}
                        </div>
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $grade->firstItem() }} to {{ $grade->lastItem() }} out of
                            {{ $grade->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="form-group">
                            <label>Dari <code>*</code></label>
                            <input type="text" class="form-control @error('dari') is-invalid @enderror"
                                wire:model.defer="dari" autofocus placeholder="Dari...">
                            @error('dari') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>Sampai <code>*</code></label>
                            <input type="text" class="form-control @error('sampai') is-invalid @enderror"
                                wire:model.defer="sampai" autofocus placeholder="Sampai...">
                            @error('sampai') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>Grade <code>*</code></label>
                            <input type="text" class="form-control @error('nilai') is-invalid @enderror"
                                wire:model.defer="nilai" autofocus placeholder="Grade...">
                            @error('nilai') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>Keterangan <code>*</code></label>
                            <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                                wire:model.defer="keterangan" autofocus placeholder="Keterangan...">
                            @error('keterangan') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <hr>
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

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
                            <a href="/admin/mapel/tambah" class="btn btn-rounded btn-outline-success"><i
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
                                    <th>Kode Mata Pelajaran</th>
                                    <th>Nama Mata Pelajaran</th>
                                    <th>Kurrikulum</th>
                                    <th>Kelompok</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subject ?? '' as $item)
                                    <tr>
                                        <th class="text-center" scope="row">
                                            {{ $subject->currentPage() * $perPage - $perPage + $loop->iteration }}
                                        </th>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->kode_pelajaran }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->nama_mapel }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->curriculum->name_curriculum }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->category->nama_kelompok }}
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="/admin/mapel/{{ $item->id }}"
                                                    class="btn btn-sm btn-light"><i class="fa fa-fw fa-eye"
                                                        title="edit"></i></a>
                                                <a href="/admin/mapel/{{ $item->id }}"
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
                            {{ $subject->links() }}
                        </div>
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $subject->firstItem() }} to {{ $subject->lastItem() }} out of
                            {{ $subject->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="form-group">
                            <label for="">Kode Mata Pelajaran</label>
                            <input type="text" class="form-control @error('kode_pelajaran') is-invalid @enderror"
                                wire:model.defer="kode_pelajaran" autofocus placeholder="Kode Mata Pelajaran...">
                            @error('kode_pelajaran') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Nama Mata Pelajaran</label>
                            <input type="text" class="form-control @error('nama_mapel') is-invalid @enderror"
                                wire:model.defer="nama_mapel" autofocus placeholder="Nama Mata Pelajaran...">
                            @error('nama_mapel') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Kelompok</label>
                            <select wire:model.defer="category_id"
                                class="form-control @error('category_id') is-invalid @enderror">
                                <option value=" ">-> Pilih Kelompok <-</option>
                                @foreach ($category as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_kelompok }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Kurikulum</label>
                            <select wire:model.defer="curriculum_id"
                                class="form-control @error('curriculum_id') is-invalid @enderror">
                                <option value=" ">-> Pilih Kurikulum <-</option>
                                @foreach ($curriculum as $item)
                                    <option value="{{ $item->id }}">{{ $item->name_curriculum }}</option>
                                @endforeach
                            </select>
                            @error('curriculum_id') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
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

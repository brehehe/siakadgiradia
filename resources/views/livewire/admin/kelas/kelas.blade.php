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
                            <a href="/admin/kelas/tambah" class="btn btn-rounded btn-outline-success"><i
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
                @if ($type == 'data') Table Kelas @elseif($type == 'tambah')
                    Tambah Kelas @elseif(is_numeric($type)) Edit Kelas @endif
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
                                    <th>Kode Kelas</th>
                                    <th>Ruangan</th>
                                    <th>Nama Kelas</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classmate ?? '' as $item)
                                    <tr>
                                        <th class="text-center" scope="row">
                                            {{ $classmate->currentPage() * $perPage - $perPage + $loop->iteration }}
                                        </th>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->kode_kelas }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->room->name_room }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->nama_kelas }}
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="" class="btn btn-sm btn-light"><i class="fa fa-fw fa-users"></i></a>
                                                <a href="/admin/kelas/{{ $item->id_kelas }}"
                                                    class="btn btn-sm btn-light"><i class="fa fa-fw fa-pencil-alt"
                                                        title="edit"></i></a>
                                                <button
                                                    onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()"
                                                    wire:click="delete({{ $item->id_kelas }})" title="hapus"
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
                            {{ $classmate->links() }}
                        </div>
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $classmate->firstItem() }} to {{ $classmate->lastItem() }} out of
                            {{ $classmate->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="form-group">
                            <label for="">Kode Kelas</label>
                            <input type="text" class="form-control @error('kode_kelas') is-invalid @enderror"
                                wire:model.defer="kode_kelas" autofocus placeholder="Kode Kelas...">
                            @error('kode_kelas') <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="">Nama Ruangan</label>
                            <div wire:ignore>
                                <select id="category-dropdown" class="form-control" data-placeholder="Choose many.."
                                    wire:model.defer="room_id">
                                    <option value=" ">-> Pilih Nama Ruangan <-</option>
                                            @foreach ($room as $item)
                                    <option value="{{ $item->id }}">{{ $item->name_room }}</option>
                @endforeach
                </select>
                @error('room_id') <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="form-group">
            <label for="">Nama Kelas</label>
            <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror"
                wire:model.defer="nama_kelas" autofocus placeholder="Nama Kelas...">
            @error('nama_kelas') <span class="invalid-feedback">{{ $message }}</span>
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
                @this.set('room_id', data);
            });
            window.livewire.on('productStore', () => {
                $('#category-dropdown').select2();
            });
        });
    </script>
@endpush

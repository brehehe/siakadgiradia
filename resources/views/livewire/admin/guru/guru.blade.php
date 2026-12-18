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
                            <a href="/admin/guru/tambah" class="btn btn-rounded btn-outline-success"><i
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
                @if ($type == 'data') Table Guru @elseif($type == 'tambah')
                    Tambah Guru @elseif(is_numeric($type)) Edit Guru @endif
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
                                    <th>NIP</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teacher ?? '' as $item)
                                    <tr>
                                        <th class="text-center" scope="row">
                                            {{ $teacher->currentPage() * $perPage - $perPage + $loop->iteration }}
                                        </th>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->NIP }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->nama_lengkap }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->email }}
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="/admin/guru/{{ $item->id }}"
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
                            {{ $teacher->links() }}
                        </div>
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $teacher->firstItem() }} to {{ $teacher->lastItem() }} out of
                            {{ $teacher->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="">NIP</label>
                                        <input type="text" class="form-control @error('NIP') is-invalid @enderror"
                                            wire:model.defer="NIP" autofocus placeholder="NIP...">
                                        @error('NIP') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <div class="form-group">
                                        <label for="">Email</label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror"
                                            wire:model.defer="email" placeholder="Email...">
                                        @error('email') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                        wire:model.defer="nama_lengkap" placeholder="Nama Lengkap...">
                                    @error('nama_lengkap') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Tempat Lahir</label>
                                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        wire:model.defer="tempat_lahir" placeholder="Tempat Lahir...">
                                    @error('tempat_lahir') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Tanggal Lahir</label>
                                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                        wire:model.defer="tanggal_lahir" placeholder="Tanggal Lahir...">
                                    @error('tanggal_lahir') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Jenis Kelamin</label>
                                    <select wire:model.defer="jenis_kelamin"
                                        class="form-control @error('jenis_kelamin') is-invalid @enderror">
                                        <option value=" ">-> Pilih Jenis Kelamin <-</option>
                                        <option value="laki">Laki - Laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Lulusan</label>
                                    <input type="text" class="form-control @error('lulusan') is-invalid @enderror"
                                        wire:model.defer="lulusan" placeholder="Lulusan...">
                                    @error('lulusan') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Status Nikah</label>
                                    <select wire:model.defer="nikah" class="form-control @error('nikah') is-invalid @enderror">
                                        <option value=" ">-> Pilih Status Nikah <-</option>
                                        <option value="belum">Belum Nikah</option>
                                        <option value="sudah">Sudah Nikah</option>
                                    </select>
                                    @error('nikah') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Alamat</label>
                                    <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                                        wire:model.defer="alamat" placeholder="Alamat...">
                                    @error('alamat') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="">Agama</label>
                                    <select wire:model.defer="agama" class="form-control @error('agama') is-invalid @enderror">
                                        <option value=" ">-> Pilih Agama <-</option>
                                        <option value="islam">Islam</option>
                                        <option value="protestan">Protestan</option>
                                        <option value="katolik">Katolik</option>
                                        <option value="hindu">Hindu</option>
                                        <option value="budha">Budha</option>
                                    </select>
                                    @error('agama') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Status Kepegawaian</label>
                            <select wire:model.defer="staffing_id"
                                class="form-control @error('staffing_id') is-invalid @enderror">
                                <option value=" ">-> Pilih Status Kepegawaian <-</option>
                                        @foreach ($staffing as $item)
                                <option value="{{ $item->id }}">{{ $item->status_kepegawaian }}</option>
                @endforeach
                </select>
                @error('staffing_id') <span class="invalid-feedback">{{ $message }}</span>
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

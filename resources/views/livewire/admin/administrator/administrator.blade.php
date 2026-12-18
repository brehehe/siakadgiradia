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
                            <a href="/admin/administrator/tambah" class="btn btn-rounded btn-outline-success"><i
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
                @if ($type == 'data') Table Administrator @elseif($type ==
                        'tambah')
                    Tambah Administrator @elseif(is_numeric($type)) Edit Administrator @endif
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
                                    <th>Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>No Telepon</th>
                                    <th>Jabatan</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($admin ?? '' as $item)
                                    <tr>
                                        <th class="text-center" scope="row">
                                            {{ $admin->currentPage() * $perPage - $perPage + $loop->iteration }}
                                        </th>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->username }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->nama_lengkap }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->email }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->no_hp }}
                                        </td>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->jabatan }}
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="/admin/administrator/{{ $item->id }}"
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
                            {{ $admin->links() }}
                        </div>
                        <div class="mt-2 mb-4 text-right col text-muted">
                            Showing {{ $admin->firstItem() }} to {{ $admin->lastItem() }} out of
                            {{ $admin->total() }} results
                        </div>
                    </div>
                @elseif($type == 'tambah' || is_numeric($type))
                    <form wire:submit.prevent="@if ($type == 'tambah') store() @elseif(is_numeric($type)) update() @endif" class="font-size-sm">
                        <div class="row">
                            @if ($type == 'tambah')
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="">Username</label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                            wire:model.defer="username" autofocus placeholder="Username...">
                                        @error('username') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @elseif (is_numeric($type))
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="">Username</label>
                                        <input type="text" class="form-control @error('username') is-invalid @enderror"
                                            wire:model.defer="username" autofocus placeholder="Username...">
                                        @error('username') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @endif
                            @if ($type == 'tambah')
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="">Password</label>
                                        <input type="text" class="form-control @error('password') is-invalid @enderror"
                                            wire:model.defer="password" placeholder="Password...">
                                        @error('password') <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            @elseif(is_numeric($type))

                            @endif
                        </div>
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                        wire:model.defer="nama_lengkap" placeholder="Nama Lengkap...">
                                    @error('nama_lengkap') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Email</label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror"
                                        wire:model.defer="email" placeholder="Email...">
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">No Telepon</label>
                                    <input type="text" class="form-control @error('no_hp') is-invalid @enderror"
                                        wire:model.defer="no_hp" placeholder="No Telepon..." onkeydown="return ( event.ctrlKey || event.altKey
                                        || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                            (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                            (event.keyCode==9) || (event.keyCode>34 &&
                                            event.keyCode<40) || (event.keyCode==46) )">
                                    @error('no_hp') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Jabatan</label>
                            <input type="text" class="form-control @error('jabatan') is-invalid @enderror"
                                wire:model.defer="jabatan" placeholder="Jabatan...">
                            @error('jabatan') <span class="invalid-feedback">{{ $message }}</span>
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

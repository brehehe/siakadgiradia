<main id="main-container">
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <h1 class="mb-2 h3 fw-bold">
                        {{ $title }} @section('title', "$title - ")
                    </h1>
                    <h2 class="mb-0 h6 fw-medium text-muted">
                        {{ $application }}
                    </h2>
                </div>
                <div class="mt-3 col-6 text-end">
                    <div class="btn-group">
                        {{-- <button class="btn btn-outline-success"><i class="fa fa-plus"></i> Tambah</button> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <!-- Basic -->
        <div class="block block-rounded">
            <div class="block-header">
                <h3 class="block-title">Kepala Sekolah</h3>
            </div>
            <div class="block-content block-content-full">
                @if (session()->has('message'))
                    <div class="alert alert-success" id="success-alert">
                        <button type="button" class="close" data-dismiss="alert">x</button>
                        {{ session('message') }}
                    </div>
                @endif
                @if ($edit)
                    <form wire:submit.prevent="update()">
                @endif
                <div class="row push">
                    <div class="col-lg-3 col-xl-3">
                        <div class="form-group">
                            <label class="d-block">Foto @if (!empty($edit)) <code>*</code> @endif</label>
                            @if (empty($edit))
                                @if (!empty($gambar))
                                    <div class="gutters-tiny items-push js-gallery">
                                        <div class="options-container fx-item-rotate-r">
                                            <img class="img-fluid options-item"
                                                src="{{ asset('storage/' . $gambar) }}" alt="">
                                            <div class="options-overlay bg-black-75">
                                                <div class="options-overlay-content">
                                                    <a class="btn btn-sm btn-primary img-lightbox"
                                                        href="{{ asset('storage/' . $gambar) }}">
                                                        <i class="mr-1 fa fa-search-plus"></i> Lihat
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <a class="btn btn-sm btn-primary" wire:click="hapus_foto()">
                                            <i class="mr-1 fa fa-trash"></i> Hapus Foto
                                        </a>
                                    </div>
                                @elseif(empty($gambar))
                                    <div class="text-center">
                                        <img src="{{ asset('assets/admin/media/avatars/avatar13.jpg') }}"
                                            style="width: 100%">
                                    </div>
                                @endif
                            @else
                                <div x-data="{ isUploading: false, progress: 0 }"
                                    x-on:livewire-upload-start="isUploading = true"
                                    x-on:livewire-upload-finish="isUploading = false"
                                    x-on:livewire-upload-error="isUploading = false"
                                    x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    <input wire:model.lazy="gambar" class="@error('gambar') is-invalid @enderror"
                                        type="file">
                                    <div x-show="isUploading">
                                        <progress max="100" x-bind:value="progress"></progress>
                                    </div>
                                </div>
                                @error('gambar') <span class="invalid-feedback d-block">*{{ $message }}</span>
                                @enderror
                                @if ($gambar) <div class="text-center"><img src="{{ $gambar->temporaryUrl() }}" class="w-100" style="height: 183px"></div> @endif
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-9 col-xl-9">
                        <div class="row">
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="NIP">NIP</label>
                                    <input type="text" class="form-control @error('NIP') is-invalid @enderror" id="NIP"
                                        wire:model.lazy="NIP" @if (empty($edit)) disabled @endif placeholder="Masukan NIP"
                                        @if ($edit)
                                    onkeydown="return ( event.ctrlKey || event.altKey
                                    || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                        (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                        (event.keyCode==9) || (event.keyCode>34 &&
                                        event.keyCode<40) || (event.keyCode==46) )" @endif>
                                            @error('NIP') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="email" wire:model.lazy="email" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Email">
                                    @error('email') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="nama_lengkap">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror"
                                        id="nama_lengkap" @if (empty($edit)) disabled @endif wire:model.lazy="nama_lengkap">
                                    @error('nama_lengkap') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="tempat_lahir">Tempat Lahir</label>
                                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                        id="tempat_lahir" wire:model.lazy="tempat_lahir" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Tempat Lahir">
                                    @error('tempat_lahir') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                        id="tanggal_lahir" wire:model.lazy="tanggal_lahir" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Tanggal Lahir">
                                    @error('tanggal_lahir') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="">Jenis Kelamin</label>
                                    <select wire:model.defer="jenis_kelamin" @if (empty($edit)) disabled @endif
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
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="no_hp">Nomor Handphone</label>
                                    <input type="text" @if (empty($edit)) disabled @endif
                                        class="form-control @error('no_hp') is-invalid @enderror" id="no_hp"
                                        wire:model.lazy="no_hp" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Nomor Handphone" @if ($edit)
                                    onkeydown="return ( event.ctrlKey || event.altKey
                                    || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                        (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                        (event.keyCode==9) || (event.keyCode>34 &&
                                        event.keyCode<40) || (event.keyCode==46) )" @endif>
                                            @error('no_hp') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="NIK">NIK</label>
                                    <input type="text" class="form-control @error('NIK') is-invalid @enderror" id="NIK"
                                        wire:model.lazy="NIK" @if (empty($edit)) disabled @endif placeholder="Masukan NIK"
                                        @if ($edit)
                                    onkeydown="return ( event.ctrlKey || event.altKey
                                    || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                        (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                        (event.keyCode==9) || (event.keyCode>34 &&
                                        event.keyCode<40) || (event.keyCode==46) )" @endif">
                                            @error('NIK') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="">Status Nikah</label>
                                    <select wire:model.defer="nikah" @if (empty($edit)) disabled @endif
                                        class="form-control @error('nikah') is-invalid @enderror">
                                        <option value=" ">-> Pilih Status Nikah <-</option>
                                        <option value="belum">Belum Nikah</option>
                                        <option value="sudah">Sudah Nikah</option>
                                    </select>
                                    @error('nikah') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="">Lulusan</label>
                                    <input type="text" @if (empty($edit)) disabled @endif
                                        class="form-control @error('lulusan') is-invalid @enderror"
                                        wire:model.defer="lulusan" placeholder="Lulusan...">
                                    @error('lulusan') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="">Agama</label>
                                    <select wire:model.defer="agama" @if (empty($edit)) disabled @endif
                                        class="form-control @error('agama') is-invalid @enderror">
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
                            <div class="col-md-6 col-xl-6">
                                <div class="form-group">
                                    <label for="">Status Kepegawaian</label>
                                    <select wire:model.defer="staffing_id" @if (empty($edit)) disabled @endif
                                        class="form-control @error('staffing_id') is-invalid @enderror">
                                        <option value=" ">-> Pilih Status Kepegawaian <-</option>
                                                @foreach ($staffing as $item)
                                        <option value="{{ $item->id }}">{{ $item->status_kepegawaian }}</option>
                                        @endforeach
                                    </select>
                                    @error('staffing_id') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-right block-content block-content-full border-top">
                    <button @if ($edit) type="submit" @else wire:click="edit()" @endif class="btn btn-warning"><i class="mr-1 fa fa-pencil-alt"></i>
                        @if ($edit) Perbarui @else Edit @endif
                    </button>
                </div>
                @if ($edit)
                    </form>
                @endif
                </form>
            </div>
        </div>
    </div>
</main>
@push('scripts')
    <script>
        jQuery(function() {
            One.helpers('magnific-popup');
        });
    </script>
    <script src="{{ asset('assets') }}/admin/js/plugins/magnific-popup/jquery.magnific-popup.min.js"></script>
@endpush
@section('style')
    <link rel="stylesheet" href="{{ asset('assets') }}/admin/js/plugins/magnific-popup/magnific-popup.css">
@endsection

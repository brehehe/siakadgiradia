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
                <h3 class="block-title">Identitas Sekolah</h3>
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
                    <div class="col-lg-12 col-xl-12">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="school_name">Nama Sekolah</label>
                                    <input type="text" class="form-control @error('school_name') is-invalid @enderror"
                                        id="school_name" wire:model.lazy="school_name" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Nama Sekolah">
                                    @error('school_name') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="npsn">NPSN</label>
                                    <input type="text" class="form-control @error('npsn') is-invalid @enderror"
                                        id="npsn" wire:model.lazy="npsn" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan NPSN" @if ($edit)
                                    onkeydown="return ( event.ctrlKey || event.altKey
                                    || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                        (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                        (event.keyCode==9) || (event.keyCode>34 &&
                                        event.keyCode<40) || (event.keyCode==46) )" @endif>
                                            @error('npsn') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="nss">NSS</label>
                                    <input type="text" class="form-control @error('nss') is-invalid @enderror" id="nss"
                                        wire:model.lazy="nss" @if (empty($edit)) disabled @endif placeholder="Masukan NSS"
                                        @if ($edit)
                                    onkeydown="return ( event.ctrlKey || event.altKey
                                    || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                        (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                        (event.keyCode==9) || (event.keyCode>34 &&
                                        event.keyCode<40) || (event.keyCode==46) )" @endif>
                                            @error('nss') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="school_address">Alamat Sekolah</label>
                                    <input type="text"
                                        class="form-control @error('school_address') is-invalid @enderror"
                                        id="school_address" wire:model.lazy="school_address" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Alamat Sekolah">
                                    @error('school_address') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="kode_pos">Kode Pos</label>
                                    <input type="text" class="form-control @error('kode_pos') is-invalid @enderror"
                                        id="kode_pos" wire:model.lazy="kode_pos" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Kode Pos" @if ($edit)
                                    onkeydown="return ( event.ctrlKey || event.altKey
                                    || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                        (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                        (event.keyCode==9) || (event.keyCode>34 &&
                                        event.keyCode<40) || (event.keyCode==46) )" @endif>
                                            @error('kode_pos') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="no_telp">No Telepon Sekolah</label>
                                    <input type="text" class="form-control @error('no_telp') is-invalid @enderror"
                                        id="no_telp" wire:model.lazy="no_telp" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan No Telepon Sekolah" @if ($edit)
                                    onkeydown="return ( event.ctrlKey || event.altKey
                                    || (47<event.keyCode && event.keyCode<58 && event.shiftKey==false) ||
                                        (95<event.keyCode && event.keyCode<106) || (event.keyCode==8) ||
                                        (event.keyCode==9) || (event.keyCode>34 &&
                                        event.keyCode<40) || (event.keyCode==46) )" @endif>
                                            @error('no_telp') <span class="invalid-feedback">{{ $message }}</span>
                                            @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="kelurahan">Kelurahan</label>
                                    <input type="text" class="form-control @error('kelurahan') is-invalid @enderror"
                                        id="kelurahan" wire:model.lazy="kelurahan" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Kelurahan">
                                    @error('kelurahan') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="kecamatan">Kecamatan</label>
                                    <input type="text" class="form-control @error('kecamatan') is-invalid @enderror"
                                        id="kecamatan" wire:model.lazy="kecamatan" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Kecamatan">
                                    @error('kecamatan') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="kabupaten_kota">Kabupaten/Kota</label>
                                    <input type="text"
                                        class="form-control @error('kabupaten_kota') is-invalid @enderror"
                                        id="kabupaten_kota" wire:model.lazy="kabupaten_kota" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Kabupaten/Kota">
                                    @error('kabupaten_kota') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="provinsi">Provinsi</label>
                                    <input type="text" class="form-control @error('provinsi') is-invalid @enderror"
                                        id="provinsi" wire:model.lazy="provinsi" @if (empty($edit)) disabled @endif
                                        placeholder="Masukan Provinsi">
                                    @error('provinsi') <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="website">Website</label>
                            <input type="text" class="form-control @error('website') is-invalid @enderror" id="website"
                                wire:model.lazy="website" @if (empty($edit)) disabled @endif placeholder="Masukan Website">
                            @error('website') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                wire:model.lazy="email" @if (empty($edit)) disabled @endif placeholder="Emai Input">
                            @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror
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

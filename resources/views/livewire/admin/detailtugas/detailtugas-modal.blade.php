<div>
    <div wire:ignore.self class="modal fade" id="create" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block mb-0 block-rounded block-themed block-transparent">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Tambah</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="store()">
                        <div class="block-content font-size-sm scroll">
                            <div class="form-group">
                                <label for="">Kategori</label>
                                <select wire:model.defer="kategori" class="form-control @error('kategori') is-invalid @enderror">
                                    <option value=" ">-> Pilih Kategori <-</option>
                                    <option value="Bahan">Bahan</option>
                                    <option value="Tugas">Tugas</option>
                                </select>
                                @error('kategori') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Nama Bahan dan Tugas</label>
                                <input type="text" class="form-control @error('nama_tugas') is-invalid @enderror"
                                    wire:model.defer="nama_tugas" placeholder="Nama Bahan dan Tugas...">
                                @error('nama_tugas') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">File</label>
                                <input type="file" wire:model.defer="file" class="form-control @error('file') is-invalid @enderror">
                                @error('file') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Mulai</label>
                                <input type="date" class="form-control @error('mulai') is-invalid @enderror"
                                    wire:model.defer="mulai" placeholder="Mulai...">
                                @error('mulai') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Terakhir Pengumpulan</label>
                                <input type="date" class="form-control @error('selesai') is-invalid @enderror"
                                    wire:model.defer="selesai" placeholder="selesai...">
                                @error('selesai') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Keterangan</label>
                                <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                                    wire:model.defer="keterangan" placeholder="Keterangan...">
                                @error('keterangan') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="text-right block-content block-content-full border-top">
                            <button type="submit" class="btn btn-success"><i class="mr-1 fa fa-plus"></i> Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block mb-0 block-rounded block-themed block-transparent">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Edit</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="update()">
                        <div class="block-content font-size-sm scroll">
                            <div class="form-group">
                                <label for="">Kategori</label>
                                <select wire:model.lazy="kategori" class="form-control @error('kategori') is-invalid @enderror">
                                    <option value=" ">-> Pilih Kategori <-</option>
                                    <option value="Bahan">Bahan</option>
                                    <option value="Tugas">Tugas</option>
                                </select>
                                @error('kategori') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Nama Bahan dan Tugas</label>
                                <input type="text" class="form-control @error('nama_tugas') is-invalid @enderror"
                                    wire:model.lazy="nama_tugas" placeholder="Nama Bahan dan Tugas...">
                                @error('nama_tugas') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">File</label>
                                <input type="file" wire:model.lazy="file" class="form-control @error('file') is-invalid @enderror">
                                @error('file') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Mulai</label>
                                <input type="date" class="form-control @error('mulai') is-invalid @enderror"
                                    wire:model.lazy="mulai" placeholder="Mulai...">
                                @error('mulai') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Terakhir Pengumpulan</label>
                                <input type="date" class="form-control @error('selesai') is-invalid @enderror"
                                    wire:model.lazy="selesai" placeholder="selesai...">
                                @error('selesai') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="">Keterangan</label>
                                <input type="text" class="form-control @error('keterangan') is-invalid @enderror"
                                    wire:model.lazy="keterangan" placeholder="Keterangan...">
                                @error('keterangan') <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="text-right block-content block-content-full border-top">
                            <button type="submit" class="btn btn-warning"><i class="mr-1 fa fa-pencil-alt"></i> Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

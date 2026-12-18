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
                                <label>Jam Mulai <code>*</code></label>
                                <input type="time" class="form-control @error('mulai') is-invalid @enderror" wire:model.lazy="mulai" placeholder="Jam Mulai...">
                                @error('mulai') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Jam Selesai <code>*</code></label>
                                <input type="time" class="form-control @error('selesai') is-invalid @enderror" wire:model.lazy="selesai" placeholder="Jam Selesai...">
                                @error('selesai') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Pilih Guru Pengajar <code>*</code></label>
                                <select wire:model.lazy='teacher_id' class="form-control @error('teacher_id') is-invalid @enderror">
                                    <option value=" ">-> Pilih Guru Pengajar <-</option>
                                    @foreach ($teacher as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_lengkap }}</option>
                                    @endforeach
                                </select>
                                @error('teacher_id') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Pilih Mata Pelajaran <code>*</code></label>
                                <select wire:model.lazy='subject_id' class="form-control @error('subject_id') is-invalid @enderror">
                                    <option value=" ">-> Pilih Mata Pelajaran <-</option>
                                    @foreach ($subject as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_mapel }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Hari <code>*</code></label>
                                <select wire:model.lazy='hari' class="form-control @error('hari') is-invalid @enderror">
                                    <option value=" ">-> Pilih Hari <-</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jum'at">Jum'at</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>
                                @error('hari') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Status <code>*</code></label>
                                <select wire:model.lazy='status' class="form-control @error('status') is-invalid @enderror">
                                    <option value=" ">-> Pilih Status <-</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak">Tidak Aktif</option>
                                </select>
                                @error('status') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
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
                                <label>Jam Mulai <code>*</code></label>
                                <input type="time" class="form-control @error('mulai') is-invalid @enderror" wire:model.lazy="mulai" placeholder="Jam Mulai...">
                                @error('mulai') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Jam Selesai <code>*</code></label>
                                <input type="time" class="form-control @error('selesai') is-invalid @enderror" wire:model.lazy="selesai" placeholder="Jam Selesai...">
                                @error('selesai') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Pilih Guru Pengajar <code>*</code></label>
                                <select wire:model.lazy='teacher_id' class="form-control @error('teacher_id') is-invalid @enderror">
                                    <option value=" ">-> Pilih Guru Pengajar <-</option>
                                    @foreach ($teacher as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_lengkap }}</option>
                                    @endforeach
                                </select>
                                @error('teacher_id') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Pilih Mata Pelajaran <code>*</code></label>
                                <select wire:model.lazy='subject_id' class="form-control @error('subject_id') is-invalid @enderror">
                                    <option value=" ">-> Pilih Mata Pelajaran <-</option>
                                    @foreach ($subject as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_mapel }}</option>
                                    @endforeach
                                </select>
                                @error('subject_id') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Hari <code>*</code></label>
                                <select wire:model.lazy='hari' class="form-control @error('hari') is-invalid @enderror">
                                    <option value=" ">-> Pilih Hari <-</option>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jum'at">Jum'at</option>
                                    <option value="Sabtu">Sabtu</option>
                                    <option value="Minggu">Minggu</option>
                                </select>
                                @error('hari') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Status <code>*</code></label>
                                <select wire:model.lazy='status' class="form-control @error('status') is-invalid @enderror">
                                    <option value=" ">-> Pilih Status <-</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Tidak">Tidak Aktif</option>
                                </select>
                                @error('status') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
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

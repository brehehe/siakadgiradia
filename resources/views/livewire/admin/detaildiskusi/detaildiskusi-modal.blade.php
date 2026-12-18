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
                                <label>Judul <code>*</code></label>
                                <input type="text" class="form-control @error('judul') is-invalid @enderror" wire:model.lazy="judul" placeholder="Judul...">
                                @error('judul') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Isi Topik <code>*</code></label>
                                <textarea wire:model.lazy="isi_topic" class="form-control @error('isi_topic') is-invalid @enderror"></textarea>
                                @error('isi_topic') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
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
                                <label>Judul <code>*</code></label>
                                <input type="text" class="form-control @error('judul') is-invalid @enderror" wire:model.lazy="judul" placeholder="Judul...">
                                @error('judul') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Isi Topik <code>*</code></label>
                                <textarea wire:model.lazy="isi_topic" class="form-control @error('isi_topic') is-invalid @enderror"></textarea>
                                @error('isi_topic') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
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

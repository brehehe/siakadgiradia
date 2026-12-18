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
                    Table Absensi Guru
                </h3>
                <div class="block-options">
                </div>
            </div>
            <form wire:submit.prevent="store()" class="font-size-sm">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-3">
                        </div>
                        <div class="col-lg-6"></div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="date" wire.model.defer="tanggal" class="form-control"
                                    value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="block-content">
                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Guru</th>
                                    <th class="text-center">Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detailtimetable ?? '' as $key => $item)
                                    <tr>
                                        <th class="text-center" scope="row">
                                            {{ $loop->iteration }}
                                        </th>
                                        <td class="font-w600 font-size-sm">
                                            {{ $item->nama_lengkap }}
                                            <input type="hidden" value="{{$item->id_guru}}">
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <select wire:model.defer="kehadiran.{{ $key }}" class="form-control">
                                                    <option value="Hadir">Hadir</option>
                                                    <option value="Izin">Izin</option>
                                                    <option value="Sakit">Sakit</option>
                                                    <option value="Alpa">Alpa</option>
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="mb-4 text-right col text-muted">
                            <div class="row">
                                <div class="col-lg-8"></div>
                                <div class="col-lg-4">
                                    <button id="submit" type="submit" class="btn btn-success">
                                        <i class="mr-1 fa fa-plus"></i>
                                        Simpan Absensi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

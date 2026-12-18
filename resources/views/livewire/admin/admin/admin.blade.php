<main id="main-container">
    <div class="border-bottom">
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
        <div class="block block-rounded">
            <div class="text-center block-content">
                <p>
                    Left Sidebar, right Side Overlay and a fixed Header.
                </p>
            </div>
        </div>
    </div>
</main>

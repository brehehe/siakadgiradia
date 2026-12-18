<div id="page-container" class="dark-mode">
    @if($registered == '1') <script>setTimeout(function () { window.location.href='/admin'; }, 1500);</script> @endif
    <main id="main-container">
        <div class="bg-image" style="background-image: url('https://i.pinimg.com/originals/5d/ab/4d/5dab4d5e50156cb929c1b1946085bdde.jpg');background-repeat: no-repeat;background-size: contain;">
            <!-- Photo By i.pinimg.com -->
            <div class="row g-0 bg-primary-dark-op">
                <div class="hero-static col-lg-4 d-none d-lg-flex flex-column justify-content-center">
                    <div class="p-4 p-xl-5 flex-grow-1 d-flex align-items-center">
                        <div class="w-100">
                            <p class="fw-semibold fs-2 text-white mb-0">
                                Admin Panel
                            </p>
                            <p class="text-white-75 me-xl-8 mt-2">
                                Selamat datang di Admin Panel, segera masuk dan kelola projek Anda dengan mudah.
                            </p>
                        </div>
                    </div>
                    <div class="p-4 p-xl-5 d-xl-flex justify-content-between align-items-center fs-sm">
                        <p class="fw-medium text-white-50 mb-0">
                            Hak Cipta &copy; {{ now()->year }}
                        </p>
                        <ul class="list list-inline mb-0 py-2">
                            <li class="list-inline-item">
                                <a class="link-fx text-white-75 fw-medium" target="_blank" href="https://burningroom.co.id">Burningroom</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="hero-static col-lg-8 d-flex flex-column align-items-center bg-body-light">
                    <div class="p-4 w-100 flex-grow-1 d-flex align-items-center">
                        <div class="w-100">
                            <div class="text-center mb-3">
                                <h1 class="fw-bold mb-3">
                                    Register
                                </h1>
                                <p class="fw-medium text-muted">
                                    Silahkan Daftar Terlebih Dahulu
                                </p>
                            </div>
                            <div class="row g-0 justify-content-center">
                                <div class="col-sm-8 col-xl-4">
                                    <form class="js-validation-signin" wire:submit.prevent="register">
                                        <div class="mb-4">
                                            <input type="text" class="form-control form-control-lg form-control-alt py-3" wire:model.defer="name" placeholder="Nama" autocomplete="off" autofocus>
                                            @error('nama') <span class="invalid-feedback text-danger-50 d-block" role="alert">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="mb-4">
                                            <input type="text" class="form-control form-control-lg form-control-alt py-3" wire:model.defer="email" placeholder="E-Mail" autocomplete="off">
                                            @error('email') <span class="invalid-feedback text-danger-50 d-block" role="alert">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="mb-4">
                                            <div class="input-group">
                                                <input id="password" type="password" class="form-control form-control-alt form-control-lg py-3 @error('password') is-invalid @enderror" wire:model.defer="password" autocomplete="off" placeholder="Password">
                                                <button type="button" class="btn btn-warning" onclick="showPassword()"><i id="changeicon" class="fa fa-eye-slash"></i></button>
                                            </div>
                                            @error('password') <span class="invalid-feedback text-danger-50 d-block" role="alert">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="{{-- d-flex justify-content-between --}}align-items-center mb-4">
                                            {{--<div>
                                                <a class="text-muted fs-sm fw-medium d-block d-lg-inline-block mb-1" href="op_auth_reminder3.html">
                                                    Forgot Password?
                                                </a>
                                            </div>--}}
                                            <div wire:ignore>
                                                <button type="submit" class="btn btn-lg btn-outline-primary w-100" data-toggle="click-ripple">
                                                    <i class="fa fa-fw fa-sign-in-alt me-1 opacity-50"></i> Daftar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 py-3 w-100 d-lg-none d-flex flex-column flex-sm-row justify-content-between fs-sm text-center text-sm-start">
                        <p class="fw-medium text-white-50 py-2 mb-0">
                            Hak Cipta &copy; {{ now()->year }}
                        </p>
                        <ul class="list list-inline py-2 mb-0">
                            <li class="list-inline-item">
                                <a class="text-muted fw-medium" target="_blank" href="https://mediatama.info">Mediatama Kreatif Solusindo</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

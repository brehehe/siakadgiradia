<div id="page-container">
    <!-- Main Container -->
    <main id="main-container">
        <!-- Page Content -->
        <div class="bg-image"
            style="background-image: url('https://i.pinimg.com/originals/7d/3e/bd/7d3ebd7d5aa0f566d1a4475f7421fe0c.jpg');background-repeat: no-repeat;background-size: contain;">
            <div class="row no-gutters bg-primary-dark-op">
                <!-- Meta Info Section -->
                <div class="hero-static col-lg-4 d-none d-lg-flex flex-column justify-content-center">
                    <div class="p-4 p-xl-5 flex-grow-1 d-flex align-items-center">
                        <div class="w-100">
                            <a class="text-white link-fx font-w600 font-size-h2" href="index.html">
                                Admin Panel
                            </a>
                            <p class="mt-2 text-white-75 mr-xl-8">
                                Selamat Datang Di SIAKAD Online, Sistem Akademik Sekolah Online
                            </p>
                        </div>
                    </div>
                    <div class="p-4 p-xl-5 d-xl-flex justify-content-between align-items-center fs-sm">
                        <p class="mb-0 fw-medium text-white-50">
                            Hak Cipta &copy; {{ now()->year }}
                        </p>
                        <ul class="py-2 mb-0 list list-inline">
                            <li class="list-inline-item">
                                <a class="link-fx text-white-75 fw-medium" target="_blank"
                                    href="https://mediatama.info">Mediatama Kreatif Solusindo</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- END Meta Info Section -->

                <!-- Main Section -->
                <div class="bg-white hero-static col-lg-8 d-flex flex-column align-items-center">
                    <div class="p-3 text-center w-100 d-lg-none">
                        <a class="link-fx font-w600 font-size-h3 text-dark" href="/">
                            Siakad
                        </a>
                    </div>
                    <div class="p-4 w-100 flex-grow-1 d-flex align-items-center">
                        <div class="w-100">
                            <!-- Header -->
                            <div class="mb-5 text-center">
                                <p class="mb-3">
                                    <i class="fa fa-2x fa-circle-notch text-primary-light"></i>
                                </p>
                                <h1 class="mb-2 font-w700">
                                    Log in
                                </h1>
                                <h2 class="font-size-base text-muted">
                                    Silahkan Login Terlebih Dahulu
                                </h2>
                            </div>
                            <div class="row no-gutters justify-content-center">
                                <div class="col-sm-8 col-xl-4">
                                    <form class="js-validation-signin" wire:submit.prevent="login">
                                        <div class="mb-4">
                                            <input type="text"
                                                class="py-3 form-control form-control-lg form-control-alt"
                                                wire:model.defer="username" placeholder="Username Or E-mail"
                                                autocomplete="off" autofocus>
                                            @error('username') <span class="invalid-feedback text-danger-50 d-block"
                                                role="alert">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="mb-4">
                                            <div class="input-group">
                                                <input id="password" type="password"
                                                    class="form-control form-control-alt form-control-lg py-3 @error('password') is-invalid @enderror"
                                                    wire:model.defer="password" autocomplete="off"
                                                    placeholder="Password">
                                                <button type="button" class="btn btn-warning"
                                                    onclick="showPassword()"><i id="changeicon"
                                                        class="fa fa-eye-slash"></i></button>
                                            </div>
                                            @error('password') <span class="invalid-feedback text-danger-50 d-block"
                                                role="alert">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="{{-- d-flex justify-content-between --}}align-items-center mb-4">
                                            {{-- <div>
                                                <a class="mb-1 text-muted fs-sm fw-medium d-block d-lg-inline-block" href="op_auth_reminder3.html">
                                                    Forgot Password?
                                                </a>
                                            </div> --}}
                                            <div wire:ignore>
                                                <button type="submit" class="btn btn-lg btn-outline-primary w-100"
                                                    data-toggle="click-ripple">
                                                    <i class="opacity-50 fa fa-fw fa-sign-in-alt me-1"></i> Masuk
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- END Sign In Form -->
                        </div>
                    </div>
                    <div class="p-4 p-xl-5 d-xl-flex justify-content-between align-items-center fs-sm">
                        <p class="mb-0 fw-medium text-white-50">
                            Hak Cipta &copy; {{ now()->year }}
                        </p>
                        <ul class="py-2 mb-0 list list-inline">
                            <li class="list-inline-item">
                                <a class="link-fx text-white-75 fw-medium" target="_blank"
                                    href="https://mediatama.info">Mediatama Kreatif Solusindo</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- END Main Section -->
            </div>
        </div>
        <!-- END Page Content -->
    </main>
    <!-- END Main Container -->
</div>
<!-- END Page Container -->
@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        function showPassword() {
            var x = document.getElementById("password");
            var i = document.getElementById("changeicon");

            if (x.type === "password") {
                i.setAttribute("class", "fa fa-eye");
                x.type = "text";
            } else {
                i.setAttribute("class", "fa fa-eye-slash");
                x.type = "password";
            }
        }

        const Toast = Swal.mixin({
            toast: true,
            position: 'bottom-right',
            showConfirmButton: false,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        window.addEventListener('alert', ({
            detail: {
                type,
                message,
                timer
            }
        }) => {
            Toast.fire({
                icon: type,
                title: message,
                timer: timer
            })
        })
    </script>
@endsection

@guest
    <!doctype html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Login SIMASO</title>
        <link rel="shortcut icon" href="{{ asset('assets') }}/admin/media/favicons/favicon.png">
        <link rel="icon" type="image/png" sizes="192x192"
            href="{{ asset('assets') }}/admin/media/favicons/favicon-192x192.png">
        <link rel="apple-touch-icon" sizes="180x180"
            href="{{ asset('assets') }}/admin/media/favicons/apple-touch-icon-180x180.png">
        <!-- END Icons -->
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.6.0/dist/alpine.min.js" defer></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
        <link rel="stylesheet" id="css-main" href="{{ asset('') }}assets/admin/css/oneui.min.css">
        @livewireStyles
        @yield('style')
    </head>

    <body>
    @else
        <!doctype html>
        <html lang="en">

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

            <meta name="csrf-token" content="{{ csrf_token() }}">
            <title>SIAKAD</title>
            <link rel="shortcut icon" href="{{ asset('assets') }}/admin/media/favicons/favicon.png">
            <link rel="icon" type="image/png" sizes="192x192"
                href="{{ asset('assets') }}/admin/media/favicons/favicon-192x192.png">
            <link rel="apple-touch-icon" sizes="180x180"
                href="{{ asset('assets') }}/admin/media/favicons/apple-touch-icon-180x180.png">
            <!-- END Icons -->
            <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.6.0/dist/alpine.min.js" defer></script>
            <link rel="stylesheet"
                href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
            <link rel="stylesheet" href="{{ asset('assets') }}/admin/js/plugins/select2/css/select2.min.css">
            <link rel="stylesheet" id="css-main" href="{{ asset('assets') }}/admin/css/oneui.min.css">
            @livewireStyles
            @yield('style')
        </head>

        <body>
            <div id="page-container"
                class="sidebar-o sidebar-dark enable-page-overlay side-scroll page-header-fixed main-content-narrow">
                <!-- Side Overlay-->
                <aside id="side-overlay">
                    <!-- Side Header -->
                    <div class="content-header border-bottom">
                        <!-- User Avatar -->
                        <a class="mr-1 img-link" href="javascript:void(0)">
                            <img class="img-avatar img-avatar32"
                                src="{{ asset('assets') }}/admin/media/avatars/avatar10.jpg" alt="">
                        </a>
                        <div class="ml-2">
                            <a class="text-dark font-w600 font-size-sm" href="javascript:void(0)">Adam McCoy</a>
                        </div>
                        <a class="ml-auto btn btn-sm btn-alt-danger" href="javascript:void(0)" data-toggle="layout"
                            data-action="side_overlay_close">
                            <i class="fa fa-fw fa-times"></i>
                        </a>
                        <!-- END Close Side Overlay -->
                    </div>
                </aside>
                <nav id="sidebar" aria-label="Main Navigation">
                    <!-- Side Header -->
                    <div class="content-header bg-white-5">
                        <!-- Logo -->
                        <a class="font-w600 text-dual" href="index.html">
                            <span class="smini-visible">
                                SI
                            </span>
                            <span class="tracking-wider smini-hide font-size-h5">
                                SIAKAD
                            </span>
                        </a>
                    </div>
                    <!-- END Side Header -->

                    <!-- Sidebar Scrolling -->
                    <div class="js-sidebar-scroll">
                        <!-- Side Navigation -->
                        <div class="content-side">
                            <livewire:admin.navigation>
                        </div>
                        <!-- END Side Navigation -->
                    </div>
                    <!-- END Sidebar Scrolling -->
                </nav>
                <header id="page-header">
                    <div class="content-header">
                        <div class="d-flex align-items-center">
                            <button type="button" class="mr-2 btn btn-sm btn-dual d-lg-none" data-toggle="layout"
                                data-action="sidebar_toggle">
                                <i class="fa fa-fw fa-bars"></i>
                            </button>
                            <button type="button" class="mr-2 btn btn-sm btn-dual d-none d-lg-inline-block"
                                data-toggle="layout" data-action="sidebar_mini_toggle">
                                <i class="fa fa-fw fa-ellipsis-v"></i>
                            </button>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="ml-2 dropdown d-inline-block">
                                <button type="button" class="btn btn-sm btn-dual d-flex align-items-center"
                                    id="page-header-user-dropdown" data-toggle="dropdown" aria-haspopup="true"
                                    aria-expanded="false">
                                    <img class="rounded-circle"
                                        src="{{ asset('assets') }}/admin/media/avatars/avatar10.jpg" alt="Header Avatar"
                                        style="width: 21px;">
                                    <span class="ml-2 d-none d-sm-inline-block">{{ Auth::user()->name }}</span>
                                    <i class="mt-1 ml-1 fa fa-fw fa-angle-down d-none d-sm-inline-block"></i>
                                </button>
                                <div class="p-0 border-0 dropdown-menu dropdown-menu-md dropdown-menu-right"
                                    aria-labelledby="page-header-user-dropdown">
                                    <div class="p-2">
                                        <livewire:auth.logout>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="page-header-search" class="bg-white overlay-header">
                        <div class="content-header">
                            <form class="w-100" action="be_pages_generic_search.html" method="POST">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <!-- Layout API, functionality initialized in Template._uiApiLayout() -->
                                        <button type="button" class="btn btn-alt-danger" data-toggle="layout"
                                            data-action="header_search_off">
                                            <i class="fa fa-fw fa-times-circle"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control" placeholder="Search or hit ESC.."
                                        id="page-header-search-input" name="page-header-search-input">
                                </div>
                            </form>
                        </div>
                    </div>
                    <div id="page-header-loader" class="bg-white overlay-header">
                        <div class="content-header">
                            <div class="text-center w-100">
                                <i class="fa fa-fw fa-circle-notch fa-spin"></i>
                            </div>
                        </div>
                    </div>
                    <!-- END Header Loader -->
                </header>
            @endguest
            @yield('content')
            @guest
                @livewireScripts
                @yield('script')
                <script src="{{ asset('assets') }}/admin/js/oneui.core.min.js"></script>
                <script src="{{ asset('assets') }}/admin/js/oneui.app.min.js"></script>

                <!-- Page JS Plugins -->
                <script src="{{ asset('assets') }}/admin/js/plugins/jquery-validation/jquery.validate.min.js"></script>

                <!-- Page JS Code -->
                <script src="{{ asset('assets') }}/admin/js/pages/op_auth_signin.min.js"></script>
        </body>

        </html>
    @else
        <!-- Footer -->
        <footer id="page-footer" class="bg-body-light">
            <div class="py-3 content">
                <div class="row font-size-sm">
                    <div class="py-1 text-center col-sm-6 order-sm-2 text-sm-right">
                        SIAKAD
                    </div>
                    <div class="py-1 text-center col-sm-6 order-sm-1 text-sm-left">
                        <a class="font-w600" href="https://mediatama.info" target="_blank">Hak Cipta</a> &copy;
                        <span data-toggle="year-copy"></span>
                    </div>
                </div>
            </div>
        </footer>
        <!-- END Footer -->
        </div>
        <!-- Template By OneUI -->
        @livewireScripts
        <script src="{{ asset('assets') }}/admin/js/oneui.core.min.js"></script>
        <script src="{{ asset('assets') }}/admin/js/oneui.app.min.js"></script>
        <script src="{{ asset('assets') }}/admin/js/plugins/select2/js/select2.full.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10">
        </script>

        <script>
            window.livewire.on("Popup", () => {
                $('#modal').modal('hide');
            });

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
            });

            jQuery(function() {
                One.helpers([
                    'select2'
                ]);
            });
        </script>

        @stack('scripts')
    </body>

    </html>
@endguest

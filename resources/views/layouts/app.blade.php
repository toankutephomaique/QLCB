<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard') - Hệ thống QLCB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css?ver=1.0') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/fa/fontawesome.min.css') }}" crossorigin="anonymous">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> -->

    <style>
        :root {
            --bg-body: #f4f6fb;
            --bg-card: #ffffff;
            --primary: #2563eb;
            --primary-soft: #e0ebff;
            --text-main: #111827;
            --text-sub: #6b7280;
            --border-soft: #e5e7eb;
            --shadow-soft: 0 10px 30px rgba(15, 23, 42, 0.08);
            --radius-xl: 18px;
            --sidebar-width: 280px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            line-height: 1.5;
        }

        .dashboard-layout {
            display: flex;
            min-height: 100vh;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 24px;
            max-width: 100%;
            overflow: hidden;
        }

        .mobile-menu-btn {
            display: none;
            padding: 8px 16px;
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            cursor: pointer;
            margin-bottom: 16px;
        }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: #fff;
            padding: 32px 28px;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .page-subtitle {
            font-size: 15px;
            opacity: 0.9;
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: block;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>

    @stack('styles')

    <script src="{{ asset('assets/js/jquery3.6.0.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/bootstrap4.6.0.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/adminlte.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/select2.min.js') }}"></script>
    @yield('head-scripts')
</head>

<script>
    function toggleSubMenu(id, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        const el = document.getElementById(id);
        const icon = document.getElementById(id + 'Icon');
        if (!el) return false;

        const isHidden = el.style.display === "none" ||
            (el.style.display === "" && window.getComputedStyle(el).display === "none");

        if (isHidden) {
            el.style.display = "block";
            if (icon) {
                icon.style.transform = "rotate(180deg)";
            }
        } else {
            el.style.display = "none";
            if (icon) {
                icon.style.transform = "rotate(0deg)";
            }
        }
        return false;
    }

    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('show');
        document.querySelector('.sidebar-overlay').classList.toggle('show');
    }
</script>
</head>

<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        @include('layouts.partials.sidebar')

        <!-- Main Content -->
        <div class="main-content">
            <!-- Mobile Menu Button -->
            <button class="mobile-menu-btn" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i> Menu
            </button>

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
    <script>
        var route_prefix = "/laravel-filemanager";
        $('#lfm').filemanager('file', {
            prefix: route_prefix
        });

        var lfm = function(id, type, options) {
            let button = document.getElementById(id);

            button.addEventListener('click', function() {
                var target_input = document.getElementById(button.getAttribute('data-input'));
                var target_preview = document.getElementById(button.getAttribute('data-preview'));

                window.open(route_prefix + '?type=' + options.type || 'file', 'FileManager', 'width=900,height=600');
                window.SetUrl = function(items) {
                    var file_path = items.map(function(item) {
                        return item.url;
                    }).join(',');

                    // set the value of the desired input to image url
                    target_input.value = file_path;
                    target_input.dispatchEvent(new Event('change'));

                    // clear previous preview
                    target_preview.innerHtml = '';

                    // set or change the preview image src
                    items.forEach(function(item) {
                        let img = document.createElement('img')
                        img.setAttribute('style', 'height: 5rem')
                        img.setAttribute('src', item.thumb_url)
                        target_preview.appendChild(img);
                    });

                    // trigger change event
                    target_preview.dispatchEvent(new Event('change'));
                };
            });
        };
    </script>
    @if (app()->environment('production'))
    <link rel="stylesheet" href="{{ asset('build/assets/app.css') }}" />
    <script src="{{ asset('build/assets/app2.js') }}"></script>
    <script src="{{ asset('build/assets/confirmedDelete.js') }}"></script>
    @else
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/confirmedDelete.js'])
    @endif
    <script src="{{ asset('assets/js/tinymce/tinymce.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Store Management</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/carousel.rtl.css') }}">
    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            user-select: none;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}">Store Management</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="تبديل التنقل">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav me-auto mb-2 mb-md-0">
                        <li class="nav-item">
                            <a class="nav-link @if(request()->is('/')) active @endif" href="{{ url('/') }}">الصفحة الرئيسية</a>
                        </li>
                        @if(Auth::check())
                            <li class="nav-item"><a class="nav-link" href="{{ url('admin/products') }}">لوحة الإدارة</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link @if(request()->is('login')) active @endif" href="{{ route('login') }}">تسجيل الدخول</a></li>
                        @endif
                    </ul>
                    <form class="d-flex" role="search" onsubmit="return false">
                        <input class="form-control me-2" type="search" placeholder="بحث" aria-label="بحث">
                        <button class="btn btn-outline-success" type="submit">بحث</button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')

        <footer class="container">
            <p class="float-end"><a href="#">عد إلى الأعلى</a></p>
            <p>&copy; {{ date('Y') }} Store Management</p>
        </footer>
    </main>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>

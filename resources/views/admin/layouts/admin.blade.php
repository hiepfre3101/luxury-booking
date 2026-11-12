<!DOCTYPE html>
<html lang="vi">
@include('admin.partials.head')

<body class="admin-flat-navy">
    <div class="container">
        @yield('content')
    </div>
    @include('admin.partials.main-js')
    @yield('js')
</body>
</html>

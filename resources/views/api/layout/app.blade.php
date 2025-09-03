<!DOCTYPE html>
<html lang="en">

<head>
    @include('api.layout.header')
</head>

<body>

    @include('api.layout.sidebar')
    @include('api.layout.topbar')

    <div class="pc-container">
        <div class="pc-content">
            @yield('content')
        </div>
    </div>

    @include('api.layout.footer')


</body>

</html>
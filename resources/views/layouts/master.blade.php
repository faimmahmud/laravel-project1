<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.css')
</head>

<body>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    @include('partials.js')

</body>

</html>

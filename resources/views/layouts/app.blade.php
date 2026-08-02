<!DOCTYPE html>
<html>
<head>
    <title>Laravel Blade Assignment</title>
</head>
<body>

    @include('header')

    <div style="display:flex;">

        <div style="width:20%; background:#eee; padding:10px;">
            @include('sidebar')
        </div>

        <div style="width:80%; padding:20px;">
            @yield('content')
        </div>

    </div>

    @include('footer')

</body>
</html>
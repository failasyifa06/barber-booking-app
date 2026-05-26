<!DOCTYPE html>
<html>
<head>
    <title>The Lounge</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/lounge.css') }}">
</head>
<body>

<div class="app">

    <div class="topbar">
        <div>
            <div class="muted">Premium Barber</div>
            <div class="brand">THE LOUNGE</div>
        </div>

        <div class="icon-circle">
            ✂️
        </div>
    </div>

    <div class="page">
        @yield('content')
    </div>

</div>

@stack('scripts')

</body>
</html>
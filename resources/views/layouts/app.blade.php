<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DreamHome</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<div class="main-layout">

    @include('partials.sidebar')

    <div class="main-content">

        @include('partials.navbar')

        <div class="page-content">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>
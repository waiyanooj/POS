<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('admin_template/img/logo.png') }}">
    <title>Watch Premium</title>
    <link rel="stylesheet" href="{{ asset('admin_template/css/Auth.css') }}">

    <!-- BoxIcon -->
     <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="logo">
                <img src="{{ asset('admin_template/img/logo.png') }}" alt="">
                <div class="logo-text">
                <h1>Watch Premium </h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Ratione, soluta.</p>
            </div>
            </div>

    @yield('content')
</body>
 <!-- Boxicon -->
 <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
</html>
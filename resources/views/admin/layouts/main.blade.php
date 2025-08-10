{{-- @include('admin.layouts.header')
@yield('content')
@include('admin.layouts.footer') --}}

<!doctype html>
<html lang="en">
<head>
        
        <meta charset="utf-8" />
        <title>Checkers Game | Admin Dashboard</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{asset('/images/logo.png')}}">
        <!-- calendar css link-->
        @include('admin.layouts.styles')
       
    </head>

<body data-layout="vertical" data-layout-mode="dark" data-topbar="dark" data-sidebar="dark">
    <div id="layout-wrapper">
@include('admin.layouts.header')

@yield('content')

@include('admin.layouts.script')
@include('admin.layouts.footer')



</body>
</html>
 
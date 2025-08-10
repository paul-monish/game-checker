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
        @include('userDashboard.layouts.styles')
       
    </head>

<body data-layout="vertical" data-layout-mode="dark" data-topbar="dark" data-sidebar="dark">
    <div id="layout-wrapper">
@include('userDashboard.layouts.header')

@yield('content')

@include('userDashboard.layouts.script')
@include('userDashboard.layouts.footer')

<script>
    const linearSlider = document.getElementById("linear-slider");
const linearThumb = document.getElementById("linear-thumb");
const linearValue = document.getElementById("linear-value");

linearThumb.onmousedown = function(event) {
  event.preventDefault();
  
  document.onmousemove = function(e) {
    const rect = linearSlider.getBoundingClientRect();
    let newLeft = e.clientX - rect.left;
    
    if (newLeft < 0) {
      newLeft = 0;
    }
    
    if (newLeft > rect.width) {
      newLeft = rect.width;
    }

    // Move the thumb
    linearThumb.style.left = newLeft + 'px';

    // Update percentage value
    const percentageValue = Math.round((newLeft / rect.width) * 100);
    linearValue.textContent = `${percentageValue}%`;
  };

  document.onmouseup = function() {
    document.onmousemove = null;
    document.onmouseup = null;
  };
};

const wavySlider = document.getElementById("wavy-slider");
const wavyThumb = document.getElementById("wavy-thumb");
const wavyValue = document.getElementById("wavy-value");
const wavyPath = document.querySelector("#wavy-slider path");
const wavyPathLength = wavyPath.getTotalLength();

wavySlider.onmousedown = function(event) {
  const rect = wavySlider.getBoundingClientRect();
  
  document.onmousemove = function(e) {
    let mouseX = e.clientX - rect.left;

    if (mouseX < 0) mouseX = 0;
    if (mouseX > rect.width) mouseX = rect.width;

    const point = wavyPath.getPointAtLength((mouseX / rect.width) * wavyPathLength);
    
    // Move thumb along path
    wavyThumb.setAttribute("cx", point.x);
    wavyThumb.setAttribute("cy", point.y);

    // Update value
    const value = Math.round((mouseX / rect.width) * 100);
    wavyValue.textContent = value;
  };

  document.onmouseup = function() {
    document.onmousemove = null;
    document.onmouseup = null;
  };
};


</script>


</body>
</html>
 
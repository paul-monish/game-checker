	<section class="contact-us-section">

	</section>


	<footer>
		<section class="footer-logo-section">
		<div class="container">
	        <div class="row">
	            <div class="col-md-12 ">
	                <div class="footer-logo-img">
	                    <img src="./images/footer-logo.png" class="img-fluid" alt="">
					</div>
						<div class="my-list-footer py-5">
							<ul class="">
								<li><a href="{{route('home')}}">HOME</a></li>
								<li><a href="{{route('play.Game')}}">Play Game</a></li>
								<li> <a href="{{route('about')}}">ABOUT US</a></li>
								<!--<li><a href="{{route('blog')}}">BLOG</a></li>-->
								<li><a href="{{route('contact')}}">CONTACT US</a></li>
							</ul>
						</div>
						<div class="social-icons">
							<ul>
								<li><a href="javascript:;"><i class="fa-brands fa-facebook-f"></i></a></li>
								<li><a href="javascript:;"><i class="fa-brands fa-square-instagram"></i></a></li>
								<li><a href="javascript:;"><i class="fa-brands fa-pinterest-p"></i></a></li>
								<li><a href="javascript:;"><i class="fa-brands fa-twitter"></i></a></li>
							</ul>
						</div>
						</div>
	            </div>

	        </div>


		</section>
		<div class="footer-bottom">
			<p>COPY RIGHT © 2024 C4CHECKERS ALL RIGHT RESERVED</p>
		</div>

	</footer>
<!-- <span>|</span>
<span>|</span>
<span>|</span>
<span>|</span> -->


	<!-- <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script> -->
	@include('website.layouts.script')
	<script>
        $(document).ready(function () {
            // Show disclaimer modal when the page loads
            $('#disclaimerModal').modal('show');

            // Handle click event for the "Continue" button in the disclaimer modal
            $('#continueButton').click(function () {
                // Perform the action you want here
                // For example, start the game or redirect to another page
                // For demonstration purposes, let's simply close the modal
                $('#disclaimerModal').modal('hide');
                // Here you can proceed with the game or any other action
            });
        });
        
        const linearThumb = document.getElementById("linear-thumb");
        const linearSlider = document.getElementById("linear-slider");
        const linearValue = document.getElementById("linear-value");
        
        linearThumb.onmousedown = function (event) {
          event.preventDefault();
        
          document.onmousemove = function (e) {
            let sliderRect = linearSlider.getBoundingClientRect();
            let newLeft = e.clientX - sliderRect.left;
        
            if (newLeft < 0) {
              newLeft = 0;
            } else if (newLeft > sliderRect.width) {
              newLeft = sliderRect.width;
            }
        
            linearThumb.style.left = newLeft + 'px';
            
            // Calculate percentage value and display it
            const percentageValue = Math.round((newLeft / sliderRect.width) * 100);
            linearValue.textContent = `${percentageValue}%`;
          };
        
          document.onmouseup = function () {
            document.onmousemove = null;
            document.onmouseup = null;
          };
        };

        
        const wavyThumb = document.getElementById("wavy-thumb");
const wavySlider = document.getElementById("wavy-slider");
const wavyValue = document.getElementById("wavy-value");
const path = document.querySelector("#wavy-slider path");
const pathLength = path.getTotalLength();

wavySlider.onmousedown = function (event) {
  const rect = wavySlider.getBoundingClientRect();
  
  document.onmousemove = function (e) {
    let mouseX = e.clientX - rect.left;

    if (mouseX < 0) {
      mouseX = 0;
    } else if (mouseX > rect.width) {
      mouseX = rect.width;
    }

    const point = path.getPointAtLength((mouseX / rect.width) * pathLength);

    // Move the thumb
    wavyThumb.setAttribute("cx", point.x);
    wavyThumb.setAttribute("cy", point.y);

    // Update value
    const value = Math.floor((mouseX / rect.width) * 100);
    wavyValue.textContent = value;
  };

  document.onmouseup = function () {
    document.onmousemove = null;
    document.onmouseup = null;
  };
};

const wavyThumb1 = document.getElementById("wavy-thumb1");
const wavySlider1 = document.getElementById("wavy-slider1");
const wavyValue1 = document.getElementById("wavy-value1");
const path1 = document.querySelector("#wavy-slider1 path");
const pathLength1 = path1.getTotalLength();

wavySlider1.onmousedown = function (event) {
  const rect = wavySlider1.getBoundingClientRect();
  
  document.onmousemove = function (e) {
    let mouseX = e.clientX - rect.left;

    if (mouseX < 0) {
      mouseX = 0;
    } else if (mouseX > rect.width) {
      mouseX = rect.width;
    }

    const point = path1.getPointAtLength((mouseX / rect.width) * pathLength1);

    // Move the thumb
    wavyThumb1.setAttribute("cx", point.x);
    wavyThumb1.setAttribute("cy", point.y);

    // Update value
    const value = Math.floor((mouseX / rect.width) * 100);
    wavyValue1.textContent = value;
  };

  document.onmouseup = function () {
    document.onmousemove = null;
    document.onmouseup = null;
  };
};


    </script>
    

	</body>

	</html>

///////////////*****//////////////////
// RESPONSIVE NAVIGATION
// OPEN BTN
  $(document).ready(function () {
    $("#navbar").on("click", function() {
      $(".nveMenu").addClass("is-opened");
      $(".overlay").addClass("is-on");
    });

    $(".overlay").on("click", function() {
      $(this).removeClass("is-on");
      $(".nveMenu").removeClass("is-opened");
    });
  });
// CLOSE BTN
  $(".overlay").on("click", function() {
    $(this).removeClass("is-on");
    $(".nveMenu").removeClass("is-opened");
  });

  $(".close-btn-nav").click(function(){
  $(".nveMenu").removeClass("is-opened");
  $(".overlay").removeClass("is-on");
  });
  // RESPONSIVE NAVIGATION
  // 
  // ACTIVE JS START
$(document).ready(function(){
  $('ul li span').click(function(){
    $('li span').removeClass("active-class");
    $(this).addClass("active-class");
});
});
  // ACTIVE JS END
  // 
  // PRELOADER START
$(document).ready(function() {
  setTimeout(function() {
  $('.preloader').fadeOut('slow');
            }, 2000);
});
  // PRELOADER END
///////////////*****//////////////////



$('.platform-carousel').owlCarousel({
  loop:true,
  margin:20,
  nav:true,
  responsive:{
      0:{
          items:1
      },
      600:{
          items:2
      },
      1000:{
          items:3
      }
  }
})

var selector = $('.platform-carousel');
$('.my-next-button1').click(function() {
  selector.trigger('next.owl.carousel');
});

$('.my-prev-button1').click(function() {
  selector.trigger('prev.owl.carousel');
});




$('.latest-games').owlCarousel({
  center: true,
  items:2,
  loop:true,
  dots:true,
  margin:20,
  responsive:{
    1000:{
      items:4
  },
      900:{
          items:3
      },
      600:{
        items:3
    }
  }
});



$(document).ready(function(){
  $(".search-btn").click(function(){
    // $(".search-div").toggle().fadeIn();
    $(".search-div").fadeToggle();
    // $(".search-div").fadeToggle("slow");
    // $(".search-div").fadeToggle(1000);
  });
});









// How To Play Tabbing

const tabs = document.querySelectorAll('[data-tab-target]')
const tabContents = document.querySelectorAll('[data-tab-content]')

tabs.forEach(tab => {
  tab.addEventListener('click', () => {
    const target = document.querySelector(tab.dataset.tabTarget)
    tabContents.forEach(tabContent => {
      tabContent.classList.remove('active')
    })
    tabs.forEach(tab => {
      tab.classList.remove('active')
    })
    tab.classList.add('active')
    target.classList.add('active')
  })
})
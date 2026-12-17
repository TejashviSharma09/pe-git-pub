

//Services slider
$('.service-slider').slick({
  infinite: true,
  dots: false,
  autoplay: true,
  centerMode: true,
  centerPadding: '180px',	
  arrows: true,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  responsive: [
   {
      breakpoint: 1025,
      settings: {
        slidesToShow: 3,
		centerPadding: '100px',
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
		centerPadding: '70px',  
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
		centerPadding: '30px', 
		arrows: false,
      }
    }
  ]
});

//Airport slider
$('.airport-slider').slick({
  infinite: true,
  dots: false,
  autoplay: true,
  centerMode: true,
  centerPadding: '180px',	
  arrows: true,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  responsive: [
   {
      breakpoint: 1025,
      settings: {
        slidesToShow: 3,
		centerPadding: '100px',  
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
		centerPadding: '80px',  
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
		arrows: false,
		centerPadding: '30px',  
      }
    }
  ]
});

// Fleet Slider
$('.partner-slider').slick({
  loop: true,
  slidesToShow: 6,
  slidesToScroll: 1,
  autoplay: true,
  dots: false,
  arrows: false,
  margin: 20,
  responsive: [
    {
      breakpoint: 1200,
      settings: {
        arrows: true,
        slidesToShow: 6,
      }
    },
    {
      breakpoint: 1200,
      settings: {
        arrows: true,
        slidesToShow: 5,
      }
    },
    {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 2,
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
		  arrows: false,
		  dots: false
      }
    }
  ]
});

// Fleet Slider
$('.fleet-slider').slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  autoplay: true,
  dots: false,
  arrows: true,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 1,
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 1,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
		  arrows: false,
		  dots: false
      }
    }
  ]
});

// Cities Slider
$('.cities-slider').slick({
  slidesToShow: 3,
  slidesToScroll: 1, 
  autoplay: true,
  dots: false,
  arrows: false,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 3,
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
		  arrows: false,
		  dots: false
      }
    }
  ]
});
// Booking Slider
$('.booking-slider').slick({
  slidesToShow: 3,
  slidesToScroll: 1, 
  autoplay: true,
  dots: false,
  arrows: false,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 3,
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
      arrows: false,
      dots: false
      }
    }
  ]
});

// certificate Slider
$('.slider-certificate').slick({
  slidesToShow: 5,
  slidesToScroll: 1, 
  autoplay: true,
  dots: false,
  arrows: false,
  responsive: [
    {
      breakpoint: 1200,
      settings: {
        arrows: true,
        slidesToShow: 5,
      }
    },
    {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 4,
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 3,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
		  arrows: false,
		  dots: false
      }
    }
  ]
});

// Review Slider
$('.slider-review').slick({
  slidesToShow: 1,
  infinite: true,
  slidesToScroll: 1,
  autoplay: true,
  dots: false,
  arrows: true,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: true, dots: false,
        slidesToShow: 1,
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 1,
        arrows: false, dots: false
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1, arrows: false, dots: false
      }
    }
  ]
});


if($('main-button').length >0){
  $('main-button').on('click', function(){
    this.children.item(0).classList.toggle('fa-times');
    this.classList.toggle('open');
  });  
}


// using jQuery
// var mainDiv =  $('#main-button');
// mainDiv.on('click', function(){
//   $(this).find('i').toggleClass('fa-times');
//   $(this).toggleClass('open');
// });


function toggleIcon(e) {
    $(e.target)
        .prev('.panel-heading')
        .find(".more-less")
        .toggleClass('glyphicon-plus glyphicon-minus');
}
$('.panel-group').on('hidden.bs.collapse', toggleIcon);
$('.panel-group').on('shown.bs.collapse', toggleIcon);

$(window).scroll(function(){
  var sticky = $('header'),
      scroll = $(window).scrollTop();

  if (scroll >= 50) sticky.addClass('fixed');
  else sticky.removeClass('fixed');
});


 
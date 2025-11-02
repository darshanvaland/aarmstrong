
// data aos

   AOS.init({
    duration: 1000,  
    once: false      
  });

// data aos
   

  $('.inds_slider').slick({
    slidesToShow: 4,
    slidesToScroll: 1,
    arrows: false,
    dots: false,
    autoplay: false,
    autoplaySpeed: 2000,
    infinite: false,
    swipe:false,
    swipeToSlide:false,
    responsive: [
      {
        breakpoint: 768, // tablet aur chhoti screen
        settings: {
          slidesToShow: 2,
          infinite: true,
          autoplay: true,
           swipe:true,
           swipeToSlide:true,
        }
      },
      {
        breakpoint: 480, // phone screen
        settings: {
          slidesToShow: 1
        }
      }
    ]
  });



    let lastScrollY = 0;
        let ticking = false;
 
        function updateRotation() {
            const scrollY = window.scrollY;
            const rotateDegree = scrollY * 0.2; // Adjust sensitivity (0.2 gives smoother rotation)
            document.querySelector('.autoRotate').style.transform = `rotate(${rotateDegree}deg)`;
            ticking = false;
        }
 
        window.addEventListener('scroll', () => {
            lastScrollY = window.scrollY;
 
            if (!ticking) {
                window.requestAnimationFrame(updateRotation);
                ticking = true;
            }
        });


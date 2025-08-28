(function ($) {
  "use strict";

  // Preloader (if the #preloader div exists)
  $(window).on('load', function () {
    if ($('#preloader').length) {
      $('#preloader').delay(100).fadeOut('slow', function () {
        $(this).remove();
      });
    }
  });

  // Back to top button
  $(window).scroll(function() {
    if ($(this).scrollTop() > 100) {
      $('.back-to-top').fadeIn('slow');
    } else {
      $('.back-to-top').fadeOut('slow');
    }
  });
  $('.back-to-top').click(function(){
    $('html, body').animate({scrollTop : 0},1500, 'easeInOutExpo');
    return false;
  });

  // Initiate the wowjs animation library
  new WOW().init();

  // Header scroll class
  $(window).scroll(function() {
    if ($(this).scrollTop() > 100) {
      $('#header').addClass('header-scrolled');
    } else {
      $('#header').removeClass('header-scrolled');
    }
  });

  if ($(window).scrollTop() > 100) {
    $('#header').addClass('header-scrolled');
  }

  // Smooth scroll for the navigation and links with .scrollto classes
  $('.main-nav a, .mobile-nav a, .scrollto').on('click', function() {
    if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
      var target = $(this.hash);
      if (target.length) {
        var top_space = 0;

        if ($('#header').length) {
          top_space = $('#header').outerHeight();

          if (! $('#header').hasClass('header-scrolled')) {
            top_space = top_space - 20;
          }
        }

        $('html, body').animate({
          scrollTop: target.offset().top - top_space
        }, 1500, 'easeInOutExpo');

        if ($(this).parents('.main-nav, .mobile-nav').length) {
          $('.main-nav .active, .mobile-nav .active').removeClass('active');
          $(this).closest('li').addClass('active');
        }

        if ($('body').hasClass('mobile-nav-active')) {
          $('body').removeClass('mobile-nav-active');
          $('.mobile-nav-toggle i').toggleClass('fa-times fa-bars');
          $('.mobile-nav-overly').fadeOut();
        }
        return false;
      }
    }
  });

  // Navigation active state on scroll
  var nav_sections = $('section');
  var main_nav = $('.main-nav, .mobile-nav');
  var main_nav_height = $('#header').outerHeight();

  $(window).on('scroll', function () {
    var cur_pos = $(this).scrollTop();

    nav_sections.each(function() {
      var top = $(this).offset().top - main_nav_height,
          bottom = top + $(this).outerHeight();

      if (cur_pos >= top && cur_pos <= bottom) {
        main_nav.find('li').removeClass('active');
        main_nav.find('a[href="#'+$(this).attr('id')+'"]').parent('li').addClass('active');
      }
    });
  });

  // jQuery counterUp (used in Whu Us section)
  $('[data-toggle="counter-up"]').counterUp({
    delay: 10,
    time: 1000
  });

  // Porfolio isotope and filter
  $(window).on('load', function () {
    var portfolioIsotope = $('.portfolio-container').isotope({
      itemSelector: '.portfolio-item'
    });
    $('#portfolio-flters li').on( 'click', function() {
      $("#portfolio-flters li").removeClass('filter-active');
      $(this).addClass('filter-active');

      portfolioIsotope.isotope({ filter: $(this).data('filter') });
    });
  });

  // Testimonials carousel (uses the Owl Carousel library)
  $(".testimonials-carousel").owlCarousel({
    autoplay: true,
    dots: true,
    loop: true,
    items: 1
  });

})(jQuery);


window.addEventListener("load", function () {
    // When the page is fully loaded, add the "loaded" class to the body
    document.body.classList.add("loaded");
});


  document.getElementById("getstarted").addEventListener("click", function(event) {
    event.preventDefault();
    document.getElementById("transactionForm").style.display = "block";

    // Get the amount input value and remove commas
    const amountInput = parseFloat(document.getElementById("amount").value.replace(/,/g, ""));

    // Calculate fees based on the specified rules
    let fees = 0;
    if (amountInput <= 4000) {
      fees = 200;
    } else if (amountInput <= 10000) {
      fees = amountInput * 0.055;
    } else if (amountInput <= 20000) {
      fees = amountInput * 0.045;
    } else if (amountInput <= 80000) {
      fees = amountInput * 0.04;
    } else {
      fees = amountInput * 0.035;
    }

    // Update the fees field with the calculated fees
    document.getElementById("fees").value = parseInt(fees).toLocaleString();
  });

   document.getElementById("amount").addEventListener("mouseleave", function(event)  {
    event.preventDefault();
    document.getElementById("transactionForm").style.display = "block";

    // Get the amount input value and remove commas
    const amountInput = parseFloat(document.getElementById("amount").value.replace(/,/g, ""));

    // Calculate fees based on the specified rules
    let fees = 0;
    if (amountInput <= 4000) {
      fees = 200;
    } else if (amountInput <= 10000) {
      fees = amountInput * 0.055;
    } else if (amountInput <= 20000) {
      fees = amountInput * 0.045;
    } else if (amountInput <= 80000) {
      fees = amountInput * 0.04;
    } else {
      fees = amountInput * 0.035;
    }

    // Update the fees field with the calculated fees
    document.getElementById("fees").value = parseInt(fees).toLocaleString();
  });

  document.getElementById("getstarted").addEventListener("click", function(event) {
    event.preventDefault();
    document.getElementById("transactionForm").style.display = "block";
    document.getElementById("summaryContainer").style.display = "none";
  });

  // Your existing input calculation code
const form = document.getElementById("form1");
  document.getElementById("finish").addEventListener("click", function(event) {
    event.preventDefault();
    document.getElementById("summaryContainer").style.display = "block";
    updateSummary();

  });

  function updateSummary() {
    const formData = {
      item: document.getElementById("item").value,
      fees: document.getElementById("fees").value,
      totalAmount: parseInt(document.getElementById("fees").value.replace(/[^0-9,]/g, '').replace(/,/g, ''),10) + parseInt(document.getElementById("amount").value.replace(/[^0-9,]/g, '').replace(/,/g, ''),10),
      feesPaidBy: document.getElementById("feesPaidBy").value,
      deliveryCharges: document.getElementById("deliveryCharges").value,
      termsAndConditions: document.getElementById("termsAndConditions").value,
      dueDate: document.getElementById("dueDate").value,
      sellerName: document.getElementById("sellerName").value,
      sellerPhoneNumber: document.getElementById("sellerPhoneNumber").value,
      sellerEmail: document.getElementById("sellerEmail").value,
      sellerCountry: document.getElementById("sellerCountry").value,
      acceptTerms: document.getElementById("acceptTerms").checked ? "Yes" : "Yes"
    };
          // Get form values
      const activity = form.activity.value;
      const category = form.category.value;
      const item = form.item.value;

      const amount = form.amount.value;

      // Combine form values from both code snippets
      const formDatatostore = {
        activity,
        category,
        item,

        amount,
        fees: document.getElementById("fees").value,


        termsAndConditions: document.getElementById("termsAndConditions").value,
        dueDate: document.getElementById("dueDate").value,
        sellerName: document.getElementById("sellerName").value,
        sellerPhoneNumber: document.getElementById("sellerPhoneNumber").value,
        sellerEmail: document.getElementById("sellerEmail").value,
        acceptTerms: document.getElementById("acceptTerms").checked ? "Yes" : "No"
      };





    const summaryContent = document.getElementById("summaryContent");
    summaryContent.innerHTML = `
      <p><strong>Item:</strong> ${formData.item}</p>
      <p><strong>Fees:</strong> ${formData.fees.toLocaleString()}</p>
      <p><strong>Total Amount:</strong> ${formData.totalAmount.toLocaleString()}</p>
      <p><strong>Fees Paid By:</strong> ${formData.feesPaidBy}</p>
      <p><strong>Delivery Charges:</strong> ${formData.deliveryCharges}</p>
      <p><strong>Terms and Conditions:</strong> ${formData.termsAndConditions}</p>
      <p><strong>Due Date:</strong> ${formData.dueDate}</p>
      <p><strong>Seller Name:</strong> ${formData.sellerName}</p>
      <p><strong>Seller Phone Number:</strong> ${formData.sellerPhoneNumber}</p>
      <p><strong>Seller Email:</strong> ${formData.sellerEmail}</p>
      <p><strong>Seller Country:</strong> ${formData.sellerCountry}</p>
      <p><strong>Accept Terms:</strong> ${formData.acceptTerms}</p>
    `;

    // Store the form data in localStorage
    localStorage.setItem("formDatatostore", JSON.stringify(formDatatostore));
  }

  function initializeForm() {
  // Retrieve stored form data from localStorage
  const storedFormData = localStorage.getItem("formDatatostore");

  // Check if there is stored data
  if (storedFormData) {
    // Parse the stored data
    const formData = JSON.parse(storedFormData);

    // Set the form fields with the stored values
    // Set the form fields with the stored values
    // form.activity.value = formData.activity || '';
    // form.category.value = formData.category || '';
    // form.item.value = formData.item || '';
    // form.amount.value = formData.amount || '';
    document.getElementById("item").value = formData.item || '';
    document.getElementById("fees").value = formData.fees || '';
    document.getElementById("termsAndConditions").value = formData.termsAndConditions || '';
    document.getElementById("dueDate").value = formData.dueDate || '';
    document.getElementById("sellerName").value = formData.sellerName || '';
    document.getElementById("sellerPhoneNumber").value = formData.sellerPhoneNumber || '';
    document.getElementById("sellerEmail").value = formData.sellerEmail || '';
    document.getElementById("acceptTerms").checked = formData.acceptTerms === "Yes";

  }
}




  document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("form1");

    // Retrieve stored form data from local storage
    const storedData = localStorage.getItem("formDatatostore1");
    if (storedData) {
      const formData = JSON.parse(storedData);
      form.activity.value = formData.activity;
      form.category.value = formData.category;
      form.item.value = formData.item;
      form.price.value = formData.price;
      form.amount.value = formData.amount;
    }
  });



        document.getElementById("loader2").style.display = "none";
        function showPreloader() {
            document.getElementById("loader2").style.display = "";
            // You can perform form submission here
            // For example, you can use AJAX to submit the form data to the server
            // After the form submission is complete, hide the preloader
            // localStorage.clear();


        }



    const submitbtns = document.getElementById('subbuttons');
    submitbtns.style.display = "none";
    function showsubmit(){
      submitbtns.style.display = "";
    }


    function showConfirmation() {
        var isConfirmed = confirm("Are you sure you want to confirm?");

        if (isConfirmed) {
            // If confirmed, submit the form
            showPreloader();
            document.getElementById("confirmationForm").submit();
        } else {
            // If not confirmed, do nothing
        }
    }
    function showConfirmation2() {
           var isConfirmed = confirm("Are you sure you want to finish the payment?");

           if (isConfirmed) {
               // If confirmed, submit the form
               showPreloader();
               document.getElementById("confirmationForm2").submit();
           } else {
               // If not confirmed, do nothing
           }
       }
       function showConfirmationmpesa() {
              var isConfirmed = confirm("Are you sure you want to Complete the payment?");

              if (isConfirmed) {
                  // If confirmed, submit the form
                  showPreloader();
                  document.getElementById("mpesaform").submit();
              } else {
                  // If not confirmed, do nothing
              }
          }
          function confirmbank() {
                 var isConfirmed = confirm("Are you sure you want to Complete the payment?");

                 if (isConfirmed) {
                     // If confirmed, submit the form
                     showPreloader();
                     document.getElementById("bankform").submit();
                 } else {
                     // If not confirmed, do nothing
                 }
             }
             function confirmswift() {
                    var isConfirmed = confirm("Are you sure you want to Complete the payment?");

                    if (isConfirmed) {
                        // If confirmed, submit the form
                        showPreloader();
                        document.getElementById("swiftform").submit();
                    } else {
                        // If not confirmed, do nothing
                    }
                }

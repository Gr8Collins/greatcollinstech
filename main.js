// Preloader
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            preloader.classList.add('fade-out');
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 500);
        });

        // Mobile Menu Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.querySelector('.mobile-menu-btn');
            const navbar = document.querySelector('.navbar');
            
            menuBtn.addEventListener('click', function() {
                navbar.classList.toggle('active');
                menuBtn.querySelector('i').classList.toggle('fa-times');
            });
            
            // Close menu when clicking on a link
            document.querySelectorAll('.navbar ul li a').forEach(link => {
                link.addEventListener('click', function() {
                    navbar.classList.remove('active');
                    menuBtn.querySelector('i').classList.remove('fa-times');
                });
            });
            
            // Sticky Header
            window.addEventListener('scroll', function() {
                const header = document.querySelector('.header');
                header.classList.toggle('scrolled', window.scrollY > 50);
            });
            
            // Back to Top Button
            const backToTopBtn = document.querySelector('.back-to-top');
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.classList.add('active');
                } else {
                    backToTopBtn.classList.remove('active');
                }
            });
            
            backToTopBtn.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({top: 0, behavior: 'smooth'});
            });
            
            // Initialize Testimonial Slider
            $('.testimonial-slider').slick({
                dots: true,
                infinite: true,
                speed: 500,
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 5000,
                arrows: false,
                adaptiveHeight: true
            });
            
            // Contact Form Validation
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const name = document.querySelector('#contactForm input[name="name"]');
                    const email = document.querySelector('#contactForm input[name="email"]');
                    const message = document.querySelector('#contactForm textarea[name="message"]');
                    const formMessages = document.getElementById('form-messages');
                    
                    // Reset messages
                    formMessages.innerHTML = '';
                    formMessages.classList.remove('error', 'success');
                    
                    // Simple validation
                    if (name.value === '' || email.value === '' || message.value === '') {
                        formMessages.innerHTML = 'Please fill in all required fields.';
                        formMessages.classList.add('error');
                        return;
                    }
                    
                    if (!validateEmail(email.value)) {
                        formMessages.innerHTML = 'Please enter a valid email address.';
                        formMessages.classList.add('error');
                        return;
                    }
                    
                    // Form submission (AJAX would go here in a real implementation)
                    formMessages.innerHTML = 'Your message has been sent successfully!';
                    formMessages.classList.add('success');
                    contactForm.reset();
                });
            }
            
            // Email validation helper
            function validateEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
            // Initialize WOW.js for animations
            new WOW().init();
        });

        // Learning Programs Functionality
        $(document).ready(function() {
            // Handle program card clicks
            $('.program-card').click(function() {
                const program = $(this).data('program');
                
                // Hide the grid and show the selected program detail
                $('#programs-grid').hide();
                $('.program-detail').removeClass('active');
                $(`#${program}-detail`).addClass('active').show();
                
                // Scroll to the program details
                $('html, body').animate({
                    scrollTop: $('#learning').offset().top
                }, 500);
            });
            
            // Handle back to programs click
            $(document).on('click', '.back-to-programs', function() {
                $('.program-detail').removeClass('active').hide();
                $('#programs-grid').show();
            });
        });
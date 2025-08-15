<?php
include 'config.php';
include 'blog-functions.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GREAT COLLINS TECHNOLOGIES | Web Design & Software Development</title>
<meta name="description" content="Professional website design, software development, and SEO optimization services">
<meta name="keywords" content="web design, software development, SEO, digital solutions">

<!-- Favicon -->
<link rel="icon" href="images/favicon.png" type="image/png">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

<!-- Slick Slider CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
<!-- <link rel="stylesheet" href="style.css"> -->

</head>
<body>
<!-- Preloader -->
<div id="preloader">
<div class="loader"></div>
</div>

<!-- Header -->
<header class="header">
<div class="container">
<div class="logo">
<a href="#">
<img src="images/logo.jpg" alt="Great Collins Technologies">
<span>GREAT COLLINS TECHNOLOGIES</span>
</a>
</div>

<nav class="navbar">
<ul>
<li><a href="#" class="active">Home</a></li>
<li><a href="#about">About</a></li>
<li><a href="#services">Services</a></li>
<li><a href="#blog">Blog</a></li>
<li><a href="#contact">Contact</a></li>
<li><a href="testimonial.php">Upload Testimony</a></li>
</ul>
</nav>

<div class="mobile-menu-btn">
<i class="fas fa-bars"></i>
</div>
</div>
</header>

<!-- Hero Section -->
<section class="hero">
<div class="container">
<div class="hero-content">
<h1 class="wow fadeInUp">Innovative Digital Solutions For Your Business</h1>
<p class="wow fadeInUp" data-wow-delay="0.2s">We design, develop and deliver high-quality websites, software and digital marketing solutions that drive results.</p>
<div class="hero-btns wow fadeInUp" data-wow-delay="0.4s">
<a href="#contact" class="btn btn-primary">Get Started</a>
<a href="#services" class="btn btn-secondary">Our Services</a>
</div>
</div>
<div class="hero-image wow fadeInRight">
<img src="images/hero-image.png" alt="Digital Solutions">
</div>
</div>
</section>

<!-- Updated Services Section -->
<section id="services" class="services section-padding">
<div class="container">
<div class="section-title">
<h2>Our Services</h2>
<p>We offer comprehensive digital solutions and tech education to help your business grow online</p>
</div>

<div class="services-grid">
<!-- Existing services -->
<div class="service-card wow fadeInUp">
<div class="service-icon">
<i class="fas fa-laptop-code"></i>
</div>
<h3>Web Design & Development</h3>
<p>Custom, responsive websites designed to convert visitors into customers with optimal user experience.</p>
<a href="#services" class="read-more">Learn More <i class="fas fa-arrow-right"></i></a>
</div>

<div class="service-card wow fadeInUp" data-wow-delay="0.2s">
<div class="service-icon">
<i class="fas fa-mobile-alt"></i>
</div>
<h3>Mobile App Development</h3>
<p>Native and cross-platform mobile applications for iOS and Android to engage your customers.</p>
<a href="#services" class="read-more">Learn More <i class="fas fa-arrow-right"></i></a>
</div>

<div class="service-card wow fadeInUp" data-wow-delay="0.4s">
<div class="service-icon">
<i class="fas fa-search-dollar"></i>
</div>
<h3>SEO Optimization</h3>
<p>Improve your search rankings and drive qualified traffic to your website with our SEO strategies.</p>
<a href="#services" class="read-more">Learn More <i class="fas fa-arrow-right"></i></a>
</div>


</section>

<!-- Learning Programs Section -->
<section id="learning" class="learning section-padding bg-light">
<div class="container">
<div class="section-title">
<h2>Tech Learning Programs</h2>
<p>Click on any program to explore our comprehensive training courses</p>
</div>

<!-- Program Cards Grid (Initial View) -->
<div class="program-grid" id="programs-grid">
<div class="program-card" data-program="frontend">
<div class="program-icon">
<i class="fas fa-code"></i>
</div>
<h3>Front-End Development</h3>
<div class="program-arrow">
<i class="fas fa-chevron-right"></i>
</div>
</div>

<div class="program-card" data-program="backend">
<div class="program-icon">
<i class="fas fa-server"></i>
</div>
<h3>Back-End Development</h3>
<div class="program-arrow">
<i class="fas fa-chevron-right"></i>
</div>
</div>

<div class="program-card" data-program="fullstack">
<div class="program-icon">
<i class="fas fa-layer-group"></i>
</div>
<h3>Full-Stack Development</h3>
<div class="program-arrow">
<i class="fas fa-chevron-right"></i>
</div>
</div>

<div class="program-card" data-program="design">
<div class="program-icon">
<i class="fas fa-paint-brush"></i>
</div>
<h3>Graphic Design</h3>
<div class="program-arrow">
<i class="fas fa-chevron-right"></i>
</div>
</div>

<div class="program-card" data-program="marketing">
<div class="program-icon">
<i class="fas fa-bullhorn"></i>
</div>
<h3>Digital Marketing</h3>
<div class="program-arrow">
<i class="fas fa-chevron-right"></i>
</div>
</div>

<div class="program-card" data-program="security">
<div class="program-icon">
<i class="fas fa-shield-alt"></i>
</div>
<h3>Cyber Security</h3>
<div class="program-arrow">
<i class="fas fa-chevron-right"></i>
</div>
</div>
</div>

<!-- Detailed Program Views (Hidden Initially) -->
<div id="program-details-container">
<!-- Front-End Development Detail -->
<div class="program-detail" id="frontend-detail">
<div class="back-to-programs"><i class="fas fa-arrow-left"></i> Back to Programs</div>
<div class="program-header">
<h3>Front-End Development Program</h3>
<div class="program-duration">
<i class="fas fa-clock"></i> Duration: 12 Weeks
</div>
</div>
<p class="program-description">Master the building blocks of web development and create stunning, interactive user interfaces with our comprehensive front-end development program.</p>

<div class="program-details">
<div class="curriculum">
<h4><i class="fas fa-book"></i> Curriculum</h4>
<ul class="learning-topics">
    <li><i class="fas fa-check"></i> HTML5 & CSS3 Fundamentals</li>
    <li><i class="fas fa-check"></i> JavaScript & ES6+</li>
    <li><i class="fas fa-check"></i> Responsive Design & Flexbox/Grid</li>
    <li><i class="fas fa-check"></i> React.js or Vue.js Framework</li>
    <li><i class="fas fa-check"></i> UI/UX Principles</li>
    <li><i class="fas fa-check"></i> Version Control with Git</li>
    <li><i class="fas fa-check"></i> Web Performance Optimization</li>
    <li><i class="fas fa-check"></i> Accessibility Best Practices</li>
</ul>
</div>

<div class="program-outcomes">
<h4><i class="fas fa-trophy"></i> What You'll Achieve</h4>
<ul>
    <li>Build responsive, mobile-first websites</li>
    <li>Create interactive web applications</li>
    <li>Understand modern JavaScript frameworks</li>
    <li>Implement best practices for performance</li>
    <li>Develop portfolio-ready projects</li>
</ul>
</div>
</div>

<div class="program-cta">
<div class="price">
<span class="original-price">₦150,000</span>
<span class="current-price">₦120,000</span>
</div>
<a href="#contact" class="btn btn-primary">Enroll Now</a>
</div>
</div>

<!-- Back-End Development Detail -->
<div class="program-detail" id="backend-detail">
<div class="back-to-programs"><i class="fas fa-arrow-left"></i> Back to Programs</div>
<div class="program-header">
<h3>Back-End Development Program</h3>
<div class="program-duration">
<i class="fas fa-clock"></i> Duration: 14 Weeks
</div>
</div>
<p class="program-description">Learn server-side programming, database management, and API development to power modern web applications.</p>

<div class="program-details">
<div class="curriculum">
<h4><i class="fas fa-book"></i> Curriculum</h4>
<ul class="learning-topics">
    <li><i class="fas fa-check"></i> Node.js/Express or PHP/Laravel</li>
    <li><i class="fas fa-check"></i> Database Design (SQL & NoSQL)</li>
    <li><i class="fas fa-check"></i> RESTful API Development</li>
    <li><i class="fas fa-check"></i> Authentication & Security</li>
    <li><i class="fas fa-check"></i> Server Management Basics</li>
    <li><i class="fas fa-check"></i> Deployment & DevOps</li>
    <li><i class="fas fa-check"></i> Caching Strategies</li>
    <li><i class="fas fa-check"></i> Microservices Architecture</li>
</ul>
</div>

<div class="program-outcomes">
<h4><i class="fas fa-trophy"></i> What You'll Achieve</h4>
<ul>
    <li>Build secure, scalable back-end systems</li>
    <li>Design efficient database structures</li>
    <li>Create robust APIs for web/mobile apps</li>
    <li>Implement authentication systems</li>
    <li>Deploy applications to cloud platforms</li>
</ul>
</div>
</div>

<div class="program-cta">
<div class="price">
<span class="original-price">₦180,000</span>
<span class="current-price">₦150,000</span>
</div>
<a href="#contact" class="btn btn-primary">Enroll Now</a>
</div>
</div>

<!-- Full-Stack Development Detail -->
<div class="program-detail" id="fullstack-detail">
<div class="back-to-programs"><i class="fas fa-arrow-left"></i> Back to Programs</div>
<div class="program-header">
<h3>Full-Stack Development Program</h3>
<div class="program-duration">
<i class="fas fa-clock"></i> Duration: 24 Weeks
</div>
</div>
<p class="program-description">Become a complete developer by mastering both front-end and back-end technologies in our comprehensive full-stack program.</p>

<div class="program-details">
<div class="curriculum">
<h4><i class="fas fa-book"></i> Curriculum</h4>
<ul class="learning-topics">
    <li><i class="fas fa-check"></i> HTML5, CSS3 & JavaScript</li>
    <li><i class="fas fa-check"></i> React.js or Vue.js Framework</li>
    <li><i class="fas fa-check"></i> Node.js/Express or PHP/Laravel</li>
    <li><i class="fas fa-check"></i> Database Design & Management</li>
    <li><i class="fas fa-check"></i> RESTful API Development</li>
    <li><i class="fas fa-check"></i> Authentication & Authorization</li>
    <li><i class="fas fa-check"></i> Deployment & DevOps</li>
    <li><i class="fas fa-check"></i> Project Architecture</li>
</ul>
</div>

<div class="program-outcomes">
<h4><i class="fas fa-trophy"></i> What You'll Achieve</h4>
<ul>
    <li>Build complete web applications from scratch</li>
    <li>Understand the full development lifecycle</li>
    <li>Integrate front-end and back-end systems</li>
    <li>Deploy and maintain production applications</li>
    <li>Develop a professional portfolio</li>
</ul>
</div>
</div>

<div class="program-cta">
<div class="price">
<span class="original-price">₦250,000</span>
<span class="current-price">₦200,000</span>
</div>
<a href="#contact" class="btn btn-primary">Enroll Now</a>
</div>
</div>

<!-- Graphic Design Detail -->
<div class="program-detail" id="design-detail">
<div class="back-to-programs"><i class="fas fa-arrow-left"></i> Back to Programs</div>
<div class="program-header">
<h3>Graphic Design Program</h3>
<div class="program-duration">
<i class="fas fa-clock"></i> Duration: 10 Weeks
</div>
</div>
<p class="program-description">Learn professional design principles and tools to create stunning visual content for print and digital media.</p>

<div class="program-details">
<div class="curriculum">
<h4><i class="fas fa-book"></i> Curriculum</h4>
<ul class="learning-topics">
    <li><i class="fas fa-check"></i> Design Fundamentals & Theory</li>
    <li><i class="fas fa-check"></i> Adobe Photoshop Mastery</li>
    <li><i class="fas fa-check"></i> Adobe Illustrator for Vector Graphics</li>
    <li><i class="fas fa-check"></i> Typography & Color Theory</li>
    <li><i class="fas fa-check"></i> Logo & Brand Identity Design</li>
    <li><i class="fas fa-check"></i> Print vs Digital Design</li>
    <li><i class="fas fa-check"></i> UI/UX Design Principles</li>
    <li><i class="fas fa-check"></i> Portfolio Development</li>
</ul>
</div>

<div class="program-outcomes">
<h4><i class="fas fa-trophy"></i> What You'll Achieve</h4>
<ul>
    <li>Create professional-quality designs</li>
    <li>Master industry-standard design tools</li>
    <li>Develop strong visual communication skills</li>
    <li>Build a professional design portfolio</li>
    <li>Understand design business fundamentals</li>
</ul>
</div>
</div>

<div class="program-cta">
<div class="price">
<span class="original-price">₦120,000</span>
<span class="current-price">₦100,000</span>
</div>
<a href="#contact" class="btn btn-primary">Enroll Now</a>
</div>
</div>

<!-- Digital Marketing Detail -->
<div class="program-detail" id="marketing-detail">
<div class="back-to-programs"><i class="fas fa-arrow-left"></i> Back to Programs</div>
<div class="program-header">
<h3>Digital Marketing Program</h3>
<div class="program-duration">
<i class="fas fa-clock"></i> Duration: 8 Weeks
</div>
</div>
<p class="program-description">Master the strategies and tools needed to create effective digital marketing campaigns that drive results.</p>

<div class="program-details">
<div class="curriculum">
<h4><i class="fas fa-book"></i> Curriculum</h4>
<ul class="learning-topics">
    <li><i class="fas fa-check"></i> Digital Marketing Fundamentals</li>
    <li><i class="fas fa-check"></i> Search Engine Optimization (SEO)</li>
    <li><i class="fas fa-check"></i> Social Media Marketing</li>
    <li><i class="fas fa-check"></i> Content Marketing Strategy</li>
    <li><i class="fas fa-check"></i> Email Marketing & Automation</li>
    <li><i class="fas fa-check"></i> Google Ads & PPC Campaigns</li>
    <li><i class="fas fa-check"></i> Analytics & Performance Tracking</li>
    <li><i class="fas fa-check"></i> Conversion Rate Optimization</li>
</ul>
</div>

<div class="program-outcomes">
<h4><i class="fas fa-trophy"></i> What You'll Achieve</h4>
<ul>
    <li>Develop comprehensive marketing strategies</li>
    <li>Create and optimize digital ad campaigns</li>
    <li>Improve website traffic and conversions</li>
    <li>Analyze and interpret marketing data</li>
    <li>Build a professional marketing portfolio</li>
</ul>
</div>
</div>

<div class="program-cta">
<div class="price">
<span class="original-price">₦100,000</span>
<span class="current-price">₦80,000</span>
</div>
<a href="#contact" class="btn btn-primary">Enroll Now</a>
</div>
</div>

<!-- Cyber Security Detail -->
<div class="program-detail" id="security-detail">
<div class="back-to-programs"><i class="fas fa-arrow-left"></i> Back to Programs</div>
<div class="program-header">
<h3>Cyber Security Program</h3>
<div class="program-duration">
<i class="fas fa-clock"></i> Duration: 16 Weeks
</div>
</div>
<p class="program-description">Learn to protect systems and networks from digital attacks and develop the skills needed for a career in cybersecurity.</p>

<div class="program-details">
<div class="curriculum">
<h4><i class="fas fa-book"></i> Curriculum</h4>
<ul class="learning-topics">
    <li><i class="fas fa-check"></i> Cybersecurity Fundamentals</li>
    <li><i class="fas fa-check"></i> Network Security & Protocols</li>
    <li><i class="fas fa-check"></i> Ethical Hacking & Penetration Testing</li>
    <li><i class="fas fa-check"></i> Cryptography & Encryption</li>
    <li><i class="fas fa-check"></i> System Hardening Techniques</li>
    <li><i class="fas fa-check"></i> Security Risk Assessment</li>
    <li><i class="fas fa-check"></i> Incident Response & Forensics</li>
    <li><i class="fas fa-check"></i> Compliance & Legal Aspects</li>
</ul>
</div>

<div class="program-outcomes">
<h4><i class="fas fa-trophy"></i> What You'll Achieve</h4>
<ul>
    <li>Understand security threats and vulnerabilities</li>
    <li>Implement security measures for networks/systems</li>
    <li>Conduct security assessments and audits</li>
    <li>Respond to security incidents effectively</li>
    <li>Prepare for industry certifications</li>
</ul>
</div>
</div>

<div class="program-cta">
<div class="price">
<span class="original-price">₦200,000</span>
<span class="current-price">₦170,000</span>
</div>
<a href="#contact" class="btn btn-primary">Enroll Now</a>
</div>
</div>
</div>
</div>
</section>

<!-- About Section -->
<section id="about" class="about section-padding bg-light">
<div class="container">
<div class="about-content">
<div class="about-image wow fadeInLeft">
<img src="images/1.png" alt="About Great Collins Technologies">
</div>
<div class="about-text wow fadeInRight">
<h2>Why Choose Great Collins Technologies?</h2>
<p>We are a team of passionate developers, designers, and digital marketers committed to delivering exceptional results for our clients.</p>

<div class="about-features">
<div class="feature">
<i class="fas fa-check-circle"></i>
<span>10+ Years Industry Experience</span>
</div>
<div class="feature">
<i class="fas fa-check-circle"></i>
<span>150+ Successful Projects</span>
</div>
<div class="feature">
<i class="fas fa-check-circle"></i>
<span>Client-Centric Approach</span>
</div>
<div class="feature">
<i class="fas fa-check-circle"></i>
<span>Cutting-Edge Technologies</span>
</div>
</div>

<a href="#about" class="btn btn-primary">More About Us</a>
</div>
</div>
</div>
</section>


<!-- Testimonials Section -->
<section class="testimonials section-padding bg-light">
    <div class="container">
        <div class="section-title">
            <h2>What Our Clients Say</h2>
            <p>Don't just take our word for it - hear from our satisfied clients</p>
        </div>

        <div class="testimonial-slider">
            <?php
             // Ensure this connects to your DB

            $result = mysqli_query($conn, "SELECT * FROM testimonials ORDER BY created_at DESC");

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $name = htmlspecialchars($row['name']);
        $role = htmlspecialchars($row['role']);
        $company = htmlspecialchars($row['company']);
        $image = (!empty($row['image'])) ? 'images/' . $row['image'] : 'images/default-user.png';
        $message = htmlspecialchars($row['message']);
?>
        <div class="testimonial-slide">
            <div class="testimonial-content">
                <div class="quote-icon">
                    <i class="fas fa-quote-left"></i>
                </div>
                <p><?php echo $message; ?></p>
                <div class="client-info">
                    <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" style="width:60px;height:60px;border-radius:50%;">
                    <div>
                        <h4><?php echo $name; ?></h4>
                        <span><?php echo $role . ($company ? ', ' . $company : ''); ?></span>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
} else {
    echo "<p>No testimonials available at the moment.</p>";
}
?>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section id="blog" class="blog section-padding">
<div class="container">
<div class="section-title">
<h2>Latest From Our Blog</h2>
<p>Insights, tips and news about web technologies and digital marketing</p>
</div>

<div class="blog-grid">
<?php renderLatestBlogPosts(); ?>
</div>

<div class="text-center wow fadeInUp">
<a href="article.php" class="btn btn-primary">View All Articles</a>
</div>
</div>
</section>


<!-- CTA Section -->
<section class="cta section-padding bg-primary">
<div class="container">
<div class="cta-content wow fadeInUp">
<h2>Ready to Transform Your Digital Presence?</h2>
<p>Contact us today for a free consultation and let's discuss how we can help your business grow online.</p>
<a href="#contact" class="btn btn-light">Get Free Consultation</a>
</div>
</div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact section-padding">
<div class="container">
<div class="section-title">
<h2>Get In Touch</h2>
<p>Have a project in mind or want to discuss how we can help your business?</p>
</div>

<div class="contact-content">
<!-- Contact Info -->
<div class="contact-info">
<h3>Contact Info</h3>
<ul>
<li><i class="fas fa-map-marker-alt"></i> #50 Ezza Road Abakliki, Nigeria</li>
<li><i class="fas fa-phone"></i> +23481304134798</li>
<li><i class="fas fa-envelope"></i> info@greatcollins.tech</li>
<li><i class="fas fa-clock"></i> Mon-Fri: 9AM - 6PM</li>
</ul>
<div class="social-links">
<a href="#"><i class="fab fa-facebook-f"></i></a>
<a href="#"><i class="fab fa-twitter"></i></a>
<a href="#"><i class="fab fa-linkedin-in"></i></a>
<a href="#"><i class="fab fa-instagram"></i></a>
</div>
</div>

<!-- Contact Form -->
<div class="contact-form">
<form action="send_mail.php" method="POST">
<input type="text" name="name" placeholder="Enter Your Name" required>
<input type="email" name="email" placeholder="Enter Your Email" required>
<input type="text" name="subject" placeholder="Enter Subject of the mail">
<textarea name="message" placeholder="Type Message" required></textarea>
<button type="submit" class="btn">Send Message</button>
</form>
<div id="form-messages"></div>
</div>
</div>
</div>
</section>
<!-- Enrollment Modal -->
<div id="enrollmentModal" class="modal">
<div class="modal-content">
<span class="close-modal">&times;</span>
<h2>Enrollment Form</h2>
<form id="enrollmentForm" action="process-enrollment.php" method="POST">
<input type="hidden" id="programName" name="program_name" value="">

<div class="form-group">
<label for="fullName">Full Name*</label>
<input type="text" id="fullName" name="full_name" required>
</div>

<div class="form-group">
<label for="email">Email*</label>
<input type="email" id="email" name="email" required>
</div>

<div class="form-group">
<label for="phone">Phone Number*</label>
<input type="tel" id="phone" name="phone" required>
</div>

<div class="form-group">
<label for="education">Highest Education Level*</label>
<select id="education" name="education" required>
<option value="">Select education level</option>
<option value="high_school">High School</option>
<option value="diploma">Diploma</option>
<option value="bachelor">Bachelor's Degree</option>
<option value="master">Master's Degree</option>
<option value="phd">PhD</option>
<option value="other">Other</option>
</select>
</div>

<div class="form-group">
<label for="experience">Tech Experience Level*</label>
<select id="experience" name="experience" required>
<option value="">Select experience level</option>
<option value="beginner">Beginner</option>
<option value="intermediate">Intermediate</option>
<option value="advanced">Advanced</option>
</select>
</div>

<div class="form-group">
<label for="goals">What are your learning goals?</label>
<textarea id="goals" name="goals" rows="3"></textarea>
</div>

<div class="form-group">
<label for="payment">Preferred Payment Option*</label>
<select id="payment" name="payment" required>
<option value="">Select payment option</option>
<option value="full">Full Payment</option>
<option value="installment">Installment Plan</option>
</select>
</div>

<button type="submit" class="btn btn-primary">Submit Enrollment</button>
</form>
</div>
</div>
<!-- Footer -->
<footer class="footer">
<div class="container">
<div class="footer-grid">
<div class="footer-col">
<div class="footer-logo">
<img src="images/logo.jpg" alt="Great Collins Technologies">
<span></span>
</div>
<p>Delivering innovative digital solutions to help businesses thrive in the online world.</p>
<div class="social-links">
<a href="#"><i class="fab fa-facebook-f"></i></a>
<a href="#"><i class="fab fa-twitter"></i></a>
<a href="#"><i class="fab fa-linkedin-in"></i></a>
<a href="#"><i class="fab fa-instagram"></i></a>
</div>
</div>

<div class="footer-col">
<h3>Quick Links</h3>
<ul>
<li><a href="#">Home</a></li>
<li><a href="#about">About Us</a></li>
<li><a href="#services">Services</a></li>
<li><a href="#blog">Blog</a></li>
<li><a href="#contact">Contact</a></li>
</ul>
</div>

<div class="footer-col">
<h3>Our Services</h3>
<ul>
<li><a href="#services">Web Design</a></li>
<li><a href="#services">Web Development</a></li>
<li><a href="#services">Mobile Apps</a></li>
<li><a href="#services">SEO Services</a></li>
<li><a href="#learning">Tech Training</a></li>
<li><a href="#learning">Digital Marketing</a></li>
<li><a href="#learning">Cyber Security</a></li>
</ul>
</div>

<div class="footer-col">
<h3>Newsletter</h3>
<p>Subscribe to our newsletter for the latest updates and insights.</p>
<form class="newsletter-form">
<input type="email" placeholder="Your Email" required>
<button type="submit"><i class="fas fa-paper-plane"></i></button>
</form>
</div>
</div>

<div class="footer-bottom">
<p>&copy; 2025 Great Collins Technologies. All Rights Reserved.</p>
<div class="footer-links">
<a href="#">Privacy Policy</a>
<a href="#">Terms of Service</a>
</div>
</div>
</div>
</footer>

<!-- Back to Top Button -->
<a href="#" class="back-to-top"><i class="fas fa-arrow-up"></i></a>

<style>
/* ===== BASE STYLES ===== */
:root {
--primary-color: #2563eb;
--primary-dark: #1d4ed8;
--secondary-color: #10b981;
--dark-color: #1e293b;
--light-color: #f8fafc;
--gray-color: #64748b;
--light-gray: #e2e8f0;
--danger-color: #ef4444;
--warning-color: #f59e0b;
--success-color: #10b981;
--font-primary: 'Poppins', sans-serif;
--font-secondary: 'Montserrat', sans-serif;
--box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
--transition: all 0.3s ease;
}

* {
margin: 0;
padding: 0;
box-sizing: border-box;
}

html {
scroll-behavior: smooth;
}
.testimonial-slide {
    display: none;
}
.testimonial-slide.active {
    display: block;
}

body {
font-family: var(--font-primary);
color: var(--dark-color);
line-height: 1.6;
overflow-x: hidden;
background-color: #ffffff;
}

a {
text-decoration: none;
color: inherit;
transition: var(--transition);
}

ul {
list-style: none;
}

img {
max-width: 100%;
height: auto;
}

.container {
width: 100%;
max-width: 1200px;
margin: 0 auto;
padding: 0 20px;
}

.btn {
display: inline-block;
padding: 12px 24px;
border-radius: 4px;
font-weight: 500;
text-align: center;
cursor: pointer;
transition: var(--transition);
border: none;
font-size: 16px;
}

.btn-primary {
background-color: var(--primary-color);
color: white;
}

.btn-primary:hover {
background-color: var(--primary-dark);
transform: translateY(-2px);
}

.btn-secondary {
background-color: var(--secondary-color);
color: white;
}

.btn-secondary:hover {
background-color: #0d9e6e;
transform: translateY(-2px);
}

.btn-light {
background-color: white;
color: var(--primary-color);
border: 1px solid var(--primary-color);
}

.btn-light:hover {
background-color: var(--primary-color);
color: white;
}

.section-padding {
padding: 80px 0;
}

.bg-light {
background-color: var(--light-gray);
}

.bg-primary {
background-color: var(--primary-color);
color: white;
}

.text-center {
text-align: center;
}

/* ===== PRELOADER ===== */
#preloader {
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
background-color: white;
display: flex;
align-items: center;
justify-content: center;
z-index: 9999;
transition: opacity 0.5s ease;
}

#preloader.fade-out {
opacity: 0;
pointer-events: none;
}

.loader {
width: 50px;
height: 50px;
border: 5px solid #f3f3f3;
border-top-color: #2563eb;
border-radius: 50%;
animation: spin 1s linear infinite;
}

@keyframes spin {
to { transform: rotate(360deg); }
}

/* ===== HEADER ===== */
.header {
position: fixed;
top: 0;
left: 0;
width: 100%;
z-index: 1000;
background-color: white;
box-shadow: var(--box-shadow);
transition: var(--transition);
}

.header.scrolled {
padding: 10px 0;
}

.header .container {
display: flex;
justify-content: space-between;
align-items: center;
padding: 20px;
}

.logo a {
display: flex;
align-items: center;
font-weight: 700;
font-size: 20px;
color: var(--dark-color);
font-family: var(--font-secondary);
}

.logo img {
height: 40px;
margin-right: 10px;
}

.navbar ul {
display: flex;
}

.navbar ul li {
margin-left: 30px;
}

.navbar ul li a {
font-weight: 500;
position: relative;
}

.navbar ul li a::after {
content: '';
position: absolute;
bottom: -5px;
left: 0;
width: 0;
height: 2px;
background-color: var(--primary-color);
transition: var(--transition);
}

.navbar ul li a:hover::after,
.navbar ul li a.active::after {
width: 100%;
}

.mobile-menu-btn {
display: none;
font-size: 24px;
cursor: pointer;
}

/* ===== HERO SECTION ===== */
.hero {
padding: 180px 0 100px;
background-color: #f1f5f9;
}

.hero .container {
display: flex;
align-items: center;
justify-content: space-between;
}

.hero-content {
flex: 1;
max-width: 600px;
}

.hero-content h1 {
font-size: 48px;
font-weight: 700;
margin-bottom: 20px;
line-height: 1.2;
color: var(--dark-color);
}

.hero-content p {
font-size: 18px;
margin-bottom: 30px;
color: var(--gray-color);
}

.hero-btns {
display: flex;
gap: 15px;
}

.hero-image {
flex: 1;
text-align: right;
}

/* ===== SERVICES SECTION ===== */
.section-title {
margin-bottom: 50px;
}

.section-title h2 {
font-size: 36px;
font-weight: 700;
margin-bottom: 15px;
color: var(--dark-color);
position: relative;
display: inline-block;
}

.section-title h2::after {
content: '';
position: absolute;
bottom: -10px;
left: 0;
width: 50px;
height: 3px;
background-color: var(--primary-color);
}

.section-title p {
color: var(--gray-color);
max-width: 700px;
margin: 0 auto;
}

.services-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
gap: 30px;
}

.service-card {
background-color: white;
padding: 30px;
border-radius: 8px;
box-shadow: var(--box-shadow);
transition: var(--transition);
}

.service-card:hover {
transform: translateY(-10px);
}

.service-icon {
width: 70px;
height: 70px;
background-color: rgba(37, 99, 235, 0.1);
border-radius: 50%;
display: flex;
align-items: center;
justify-content: center;
margin-bottom: 20px;
color: var(--primary-color);
font-size: 28px;
}

.service-card h3 {
font-size: 22px;
margin-bottom: 15px;
color: var(--dark-color);
}

.service-card p {
color: var(--gray-color);
margin-bottom: 20px;
}

.read-more {
color: var(--primary-color);
font-weight: 500;
display: inline-flex;
align-items: center;
}

.read-more i {
margin-left: 5px;
font-size: 12px;
}

/* ===== ABOUT SECTION ===== */
.about-content {
display: flex;
align-items: center;
gap: 50px;
}

.about-image {
flex: 1;
border-radius: 8px;
overflow: hidden;
box-shadow: var(--box-shadow);
}

.about-image img {
width: 100%;
height: auto;
display: block;
}

.about-text {
flex: 1;
}

.about-text h2 {
font-size: 36px;
margin-bottom: 20px;
color: var(--dark-color);
}

.about-text p {
color: var(--gray-color);
margin-bottom: 30px;
}

.about-features {
margin-bottom: 30px;
}

.feature {
display: flex;
align-items: center;
margin-bottom: 15px;
}

.feature i {
color: var(--primary-color);
margin-right: 10px;
font-size: 20px;
}

/* ===== TESTIMONIALS SECTION ===== */
.section-padding {
padding: 60px 20px;
}

.section-title {
text-align: center;
margin-bottom: 40px;
}

.section-title h2 {
font-size: 32px;
margin-bottom: 10px;
color: #333;
}

.section-title p {
font-size: 16px;
color: #666;
}

.testimonial-slider {
max-width: 900px;
margin: 0 auto;
}

.testimonial-slide {
background: white;
padding: 30px;
border-radius: 8px;
box-shadow: 0 0 10px rgba(0,0,0,0.05);
text-align: center;
}

.testimonial-content {
max-width: 700px;
margin: auto;
}

.quote-icon {
font-size: 30px;
color: #f39c12;
margin-bottom: 15px;
}

.testimonial-content p {
font-size: 16px;
color: #444;
margin-bottom: 20px;
font-style: italic;
}

.client-info {
display: flex;
align-items: center;
justify-content: center;
gap: 15px;
}

.client-info img {
width: 60px;
height: 60px;
object-fit: cover;
border-radius: 50%;
}

.client-info h4 {
margin: 0;
font-size: 16px;
font-weight: 600;
}

.client-info span {
font-size: 14px;
color: #777;
}

.slick-dots {
margin-top: 30px;
}

.slick-dots li button {
width: 12px;
height: 12px;
border-radius: 50%;
background-color: #ccc;
}

.slick-dots li.slick-active button {
background-color: #f39c12;
}

@media (max-width: 600px) {
.testimonial-slide {
padding: 20px;
}

.section-title h2 {
font-size: 24px;
}

.client-info {
flex-direction: column;
}
}

/* ===== BLOG SECTION ===== */
.blog-grid {
display: grid;
grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
gap: 30px;
margin-bottom: 40px;
}

.blog-card {
background-color: white;
border-radius: 8px;
overflow: hidden;
box-shadow: var(--box-shadow);
transition: var(--transition);
}

.blog-card:hover {
transform: translateY(-10px);
}

.blog-img {
width: 100%;
height: 200px;
object-fit: cover;
}

.blog-content {
padding: 20px;
}

.blog-meta {
display: flex;
align-items: center;
margin-bottom: 15px;
font-size: 14px;
color: var(--gray-color);
}

.blog-meta span {
display: flex;
align-items: center;
margin-right: 15px;
}

.blog-meta i {
margin-right: 5px;
font-size: 12px;
}

.blog-content h3 {
font-size: 20px;
margin-bottom: 15px;
color: var(--dark-color);
}

.blog-content p {
color: var(--gray-color);
margin-bottom: 20px;
}

.blog-link {
color: var(--primary-color);
font-weight: 500;
display: inline-flex;
align-items: center;
}

.blog-link i {
margin-left: 5px;
font-size: 12px;
}

/* ===== CTA SECTION ===== */
.cta {
text-align: center;
}

.cta h2 {
font-size: 36px;
margin-bottom: 20px;
}

.cta p {
font-size: 18px;
max-width: 700px;
margin: 0 auto 30px;
opacity: 0.9;
}

/* ===== CONTACT SECTION ===== */
.contact.section-padding {
padding: 60px 20px;
background: #f9f9f9;
}

.contact-content {
display: flex;
gap: 40px;
flex-wrap: wrap;
justify-content: space-between;
}

.contact-info {
flex: 1 1 300px;
}

.contact-info h3 {
font-size: 20px;
margin-bottom: 20px;
color: #222;
}

.contact-info ul {
list-style: none;
padding: 0;
}

.contact-info ul li {
margin-bottom: 12px;
font-size: 15px;
color: #555;
}

.contact-info ul li i {
margin-right: 10px;
color:rgb(14, 18, 70);
}

.contact-form {
flex: 1 1 300px;
}

.contact-form form {
display: flex;
flex-direction: column;
}

.contact-form input,
.contact-form textarea {
margin-bottom: 15px;
padding: 12px;
font-size: 15px;
border: 1px solid #ddd;
border-radius: 4px;
width: 100%;
resize: vertical;
}

.contact-form textarea {
height: 120px;
}

.contact-form .btn {
background:rgb(14, 18, 70);
color: #fff;
border: none;
padding: 12px;
font-size: 16px;
cursor: pointer;
transition: 0.3s;
border-radius: 4px;
}

.contact-form .btn:hover {
background:rgb(226, 96, 10);
}

/* ===== FOOTER ===== */
.footer {
background-color: var(--dark-color);
color: white;
padding: 80px 0 0;
}

.footer-grid {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
gap: 40px;
margin-bottom: 60px;
}

.footer-logo {
display: flex;
align-items: center;
margin-bottom: 20px;
font-weight: 700;
font-size: 20px;
font-family: var(--font-secondary);
}

.footer-logo img {
height: 40px;
margin-right: 10px;
}

.footer p {
opacity: 0.8;
margin-bottom: 20px;
}

.social-links {
display: flex;
gap: 15px;
}

.social-links a {
width: 40px;
height: 40px;
border-radius: 50%;
background-color: rgba(255, 255, 255, 0.1);
display: flex;
align-items: center;
justify-content: center;
transition: var(--transition);
}

.social-links a:hover {
background-color: var(--primary-color);
transform: translateY(-3px);
}

.footer-col h3 {
font-size: 20px;
margin-bottom: 25px;
position: relative;
padding-bottom: 10px;
}

.footer-col h3::after {
content: '';
position: absolute;
bottom: 0;
left: 0;
width: 40px;
height: 2px;
background-color: var(--primary-color);
}

.footer-col ul li {
margin-bottom: 15px;
}

.footer-col ul li a {
opacity: 0.8;
transition: var(--transition);
}

.footer-col ul li a:hover {
opacity: 1;
color: var(--primary-color);
padding-left: 5px;
}

.contact-info li {
display: flex;
align-items: flex-start;
margin-bottom: 15px;
opacity: 0.8;
}

.contact-info i {
margin-right: 10px;
color: var(--primary-color);
font-size: 18px;
margin-top: 3px;
}

.footer-bottom {
border-top: 1px solid rgba(255, 255, 255, 0.1);
padding: 20px 0;
display: flex;
justify-content: space-between;
align-items: center;
flex-wrap: wrap;
}

.footer-bottom p {
margin-bottom: 0;
}

.footer-links {
display: flex;
gap: 20px;
}

.footer-links a:hover {
color: var(--primary-color);
}

/* ===== BACK TO TOP BUTTON ===== */
.back-to-top {
position: fixed;
bottom: 30px;
right: 30px;
width: 50px;
height: 50px;
background-color: var(--primary-color);
color: white;
border-radius: 50%;
display: flex;
align-items: center;
justify-content: center;
font-size: 20px;
opacity: 0;
visibility: hidden;
transition: var(--transition);
z-index: 999;
}

.back-to-top.active {
opacity: 1;
visibility: visible;
}

.back-to-top:hover {
background-color: var(--primary-dark);
transform: translateY(-3px);
}


/* ===== RESPONSIVE STYLES ===== */
@media (max-width: 1200px) {
.hero-content h1 {
font-size: 42px;
}
}

@media (max-width: 992px) {
.hero .container {
flex-direction: column;
text-align: center;
}

.hero-content {
max-width: 100%;
margin-bottom: 50px;
}

.hero-image {
text-align: center;
}

.hero-btns {
justify-content: center;
}

.about-content {
flex-direction: column;
}

.about-image,
.about-text {
flex: none;
width: 100%;
}

.about-image {
margin-bottom: 40px;
}
}

@media (max-width: 768px) {
.section-padding {
padding: 60px 0;
}

.section-title h2 {
font-size: 32px;
}

.hero-content h1 {
font-size: 36px;
}

.navbar {
position: fixed;
top: 80px;
left: -100%;
width: 100%;
background-color: white;
box-shadow: var(--box-shadow);
transition: var(--transition);
padding: 20px 0;
}

.navbar.active {
left: 0;
}

.navbar ul {
flex-direction: column;
}

.navbar ul li {
margin: 0;
text-align: center;
padding: 10px 0;
}

.mobile-menu-btn {
display: block;
}

.blog-grid {
grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
}

.footer-bottom {
flex-direction: column;
text-align: center;
gap: 15px;
}

.footer-links {
justify-content: center;
}
}

@media (max-width: 576px) {
.hero {
padding: 150px 0 80px;
}

.hero-content h1 {
font-size: 30px;
}

.hero-btns {
flex-direction: column;
gap: 15px;
}

.btn {
width: 100%;
}

.services-grid {
grid-template-columns: 1fr;
}

.blog-grid {
grid-template-columns: 1fr;
}

.cta h2 {
font-size: 28px;
}

.back-to-top {
width: 40px;
height: 40px;
font-size: 16px;
bottom: 20px;
right: 20px;
}
}

/* Learning Programs Section - Minimal View */
.program-grid {
display: grid;
grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
gap: 20px;
margin-top: 30px;
}

.program-card {
background: white;
border-radius: 10px;
padding: 25px;
box-shadow: 0 5px 15px rgba(0,0,0,0.05);
transition: all 0.3s ease;
cursor: pointer;
display: flex;
flex-direction: column;
align-items: center;
text-align: center;
position: relative;
overflow: hidden;
border: 1px solid #eee;
}

.program-card:hover {
transform: translateY(-5px);
box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.program-icon {
width: 70px;
height: 70px;
background: #f1f8fe;
border-radius: 50%;
display: flex;
align-items: center;
justify-content: center;
margin-bottom: 20px;
color: var(--primary-color);
font-size: 28px;
}

.program-card h3 {
margin: 0 0 15px;
color: #2c3e50;
}

.program-arrow {
color: var(--primary-color);
font-size: 18px;
transition: all 0.3s ease;
}

.program-card:hover .program-arrow {
transform: translateX(5px);
}

/* Detailed Program View (hidden initially) */
.program-detail {
display: none;
padding: 30px;
background: white;
border-radius: 10px;
margin-top: 30px;
box-shadow: 0 5px 30px rgba(0,0,0,0.1);
animation: fadeIn 0.5s ease;
}

.program-detail.active {
display: block;
}

.program-header {
display: flex;
justify-content: space-between;
align-items: center;
margin-bottom: 20px;
flex-wrap: wrap;
}

.program-header h3 {
margin: 0;
color: #2c3e50;
}

.program-duration {
background: #f1f8fe;
color: var(--primary-color);
padding: 8px 15px;
border-radius: 20px;
font-size: 14px;
font-weight: 500;
}

.program-description {
font-size: 16px;
line-height: 1.6;
color: #555;
margin-bottom: 25px;
}

.program-details {
display: grid;
grid-template-columns: 1fr 1fr;
gap: 30px;
margin-bottom: 30px;
}

.curriculum, .program-outcomes {
background: #f9f9f9;
padding: 20px;
border-radius: 8px;
}

.curriculum h4, .program-outcomes h4 {
margin-top: 0;
margin-bottom: 15px;
color: #2c3e50;
display: flex;
align-items: center;
}

.curriculum h4 i, .program-outcomes h4 i {
margin-right: 10px;
color: var(--primary-color);
}

.learning-topics {
columns: 1;
column-gap: 20px;
margin: 0;
padding: 0;
}

.learning-topics li {
margin-bottom: 12px;
list-style: none;
position: relative;
padding-left: 25px;
break-inside: avoid;
page-break-inside: avoid;
}

.learning-topics i {
color: var(--primary-color);
position: absolute;
left: 0;
top: 5px;
}

.program-outcomes ul {
padding-left: 20px;
}

.program-outcomes li {
margin-bottom: 10px;
position: relative;
padding-left: 20px;
}

.program-outcomes li:before {
content: "•";
color: var(--primary-color);
position: absolute;
left: 0;
}

.program-cta {
display: flex;
justify-content: space-between;
align-items: center;
padding-top: 20px;
border-top: 1px dashed #ddd;
}

.price {
font-weight: 600;
}

.original-price {
text-decoration: line-through;
color: #999;
margin-right: 10px;
}

.current-price {
color: var(--primary-color);
font-size: 20px;
}

.back-to-programs {
display: inline-block;
margin-bottom: 20px;
color: var(--primary-color);
font-weight: 500;
cursor: pointer;
}

.back-to-programs i {
margin-right: 5px;
}

@keyframes fadeIn {
from { opacity: 0; transform: translateY(10px); }
to { opacity: 1; transform: translateY(0); }
}
/* Modal Styles */
.modal {
display: none;
position: fixed;
z-index: 1001;
left: 0;
top: 0;
width: 100%;
height: 100%;
overflow: auto;
background-color: rgba(0,0,0,0.5);
}

.modal-content {
background-color: #fefefe;
margin: 10% auto;
padding: 30px;
border-radius: 8px;
box-shadow: 0 5px 15px rgba(0,0,0,0.3);
width: 90%;
max-width: 600px;
position: relative;
animation: modalFadeIn 0.3s;
}

@keyframes modalFadeIn {
from {opacity: 0; transform: translateY(-50px);}
to {opacity: 1; transform: translateY(0);}
}

.close-modal {
position: absolute;
right: 20px;
top: 15px;
color: #aaa;
font-size: 28px;
font-weight: bold;
cursor: pointer;
}

.close-modal:hover {
color: #333;
}

.form-group {
margin-bottom: 20px;
}

.form-group label {
display: block;
margin-bottom: 8px;
font-weight: 500;
color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
width: 100%;
padding: 12px;
border: 1px solid #ddd;
border-radius: 4px;
font-size: 16px;
}

.form-group textarea {
resize: vertical;
min-height: 100px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
.program-details {
grid-template-columns: 1fr;
}

.program-header {
flex-direction: column;
align-items: flex-start;
}

.program-duration {
margin-top: 10px;
}

.program-cta {
flex-direction: column;
align-items: flex-start;
}

.btn-primary {
margin-top: 15px;
width: 100%;
}
}
</style>

<!-- JavaScript Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>

<!-- Main JavaScript -->
<script>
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


// Add this to your existing JavaScript
$(document).ready(function() {
// Enrollment Modal Functionality
const modal = document.getElementById('enrollmentModal');
const closeModal = document.querySelector('.close-modal');

// Handle enroll now button clicks
$(document).on('click', '.program-cta .btn-primary', function(e) {
e.preventDefault();
const programName = $(this).closest('.program-detail').find('h3').text();
$('#programName').val(programName.replace(' Program', ''));
modal.style.display = 'block';
document.body.style.overflow = 'hidden'; // Prevent scrolling
});

// Close modal when X is clicked
closeModal.addEventListener('click', function() {
modal.style.display = 'none';
document.body.style.overflow = 'auto';
});

// Close modal when clicking outside
window.addEventListener('click', function(event) {
if (event.target === modal) {
modal.style.display = 'none';
document.body.style.overflow = 'auto';
}
});

});

$(document).ready(function() {
$('#enrollmentForm').submit(function(e) {
e.preventDefault();

console.log("Form submission initiated"); // Debug log

var form = $(this);
var formData = form.serialize();

console.log("Form data being sent:", formData); // Debug log

$.ajax({
url: form.attr('action'),
type: 'POST',
data: formData,
dataType: 'json',
success: function(response) {
console.log("Server response:", response); // Debug log
if (response.success) {
alert(response.message);
$('#enrollmentModal').hide();
form[0].reset();
} else {
alert('Error: ' + response.message);
if (response.error) {
console.error('Detailed error:', response.error);
}
}
},
error: function(xhr, status, error) {
console.error("AJAX Error Details:", {
status: status,
error: error,
responseText: xhr.responseText
});
alert('An error occurred. Please check console for details.');
}
});
});
});
let currentIndex = 0;
const slides = document.querySelectorAll('.testimonial-slide');

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
}

function nextSlide() {
    currentIndex = (currentIndex + 1) % slides.length;
    showSlide(currentIndex);
}

if (slides.length > 0) {
    showSlide(currentIndex);
    setInterval(nextSlide, 5000); // Change every 5 seconds
}
</script>
</body>
</html>
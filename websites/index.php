<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="header-container">
        <div class="menu-container">
            <span class="menu-text">Menu</span>
            <div class="hamburger">
                <div></div>
                <div></div>
                <div></div>
            </div>
            <div class="dropdown">
                <a href="service.html">Service</a>
                <a href="contact.html">Contact</a>
                <a href="gallery.html">Gallery</a>
            </div>
        </div>
    </div>
    <div class="logo">
        <img src="gwakavilla.png" alt="logo">
    </div>
    <!-- Add this below the logo div and above center-content -->
<div class="slider">
    <img src="slide1.jpg" alt="Slide 1" class="slide active">
    <img src="slide2.jpg" alt="Slide 2" class="slide">
    <img src="slide3.jpg" alt="Slide 3" class="slide">
    <!-- Slider dots navigation -->
    <div class="slider-dots">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
    </div>
</div>
    <div class="center-content">

        <h2>company profile</h2>
        <p>Gwakavilla Digital Printing is a creative and innovative printing solutions company dedicated to bringing your ideas to life with precision,
          quality, and style. Based in [Your Location], we serve individuals, businesses, and organizations with professional printing and custom fabrication services.
We combine cutting-edge printing technologies with skilled craftsmanship to deliver products that stand out and meet the highest standards. Whether you need large-scale advertising, personalized designs, or functional office furniture,
 we have got you covered.
        </p>
    </div>
 <script>
// Slider with dots navigation
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
}

dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
        currentSlide = i;
        showSlide(currentSlide);
    });
});

setInterval(nextSlide, 3000);
showSlide(currentSlide);
</script>
    <footer>
        <p>&copy; 2023 Gwakavilla Digital Printing. All rights reserved.</p>
    </footer>
</body>
</html>
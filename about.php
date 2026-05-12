<?php
require_once 'config.php';
$page_title = 'About Us';
include 'includes/header.php';
?>

<section class="about-page">
    <div class="container">

        <!-- HERO SECTION -->
        <div class="page-hero">
            <h1>About Pottery Haven</h1>
            <p>Handcrafted. Timeless. Made with love.</p>
        </div>

        <!-- INTRO TEXT -->
        <div class="about-intro">
            <p>
                At Pottery Haven, we blend generations of craftsmanship with modern artistry.  
                Each piece is handmade by skilled Nepali artisans using traditional techniques.
            </p>
        </div>

        <!-- GALLERY GRID -->
        <div class="about-gallery">
            <div class="gallery-item"><img src="assets/images/pic1.png" alt="Pottery Making"></div>
            <div class="gallery-item"><img src="assets/images/pic2.png" alt="Pottery Wheel"></div>
            <div class="gallery-item"><img src="assets/images/pic3.png" alt="Clay Work"></div>
            <div class="gallery-item"><img src="assets/images/pic4.png  " alt="Pottery Glazing"></div>
            <div class="gallery-item"><img src="assets/images/pic5.png" alt="Pottery Firing"></div>
            <div class="gallery-item"><img src="assets/images/pic6.png" alt="Finished Pottery"></div>
        </div>

        <!-- CONTENT SECTIONS -->
        <div class="about-sections">

               <h2>Our Story</h2>
                <p>For over three generations, our family has been dedicated to the art of pottery making. What started as a small workshop in the heart of Kathmandu has grown into a beloved pottery studio, serving customers across Nepal and beyond.</p>
                
                <p>Each piece we create is handcrafted using traditional techniques passed down through generations. We believe in preserving the authentic methods while incorporating contemporary designs that fit modern lifestyles.</p>
        
                <h2>Our Craft</h2>
                <p>Every item in our collection begins with carefully selected clay. Our artisans shape, fire, and glaze each piece with meticulous attention to detail. The result is pottery that's not just functional, but a work of art that brings warmth and character to your home.</p>

                <h2>Our Values</h2>
                  <ul class="values-list">
                    <li><i class="fas fa-check-circle"></i> <strong>Quality:</strong> We never compromise on the quality of our materials or craftsmanship</li>
                    <li><i class="fas fa-check-circle"></i> <strong>Tradition:</strong> We honor traditional pottery techniques while embracing innovation</li>
                    <li><i class="fas fa-check-circle"></i> <strong>Sustainability:</strong> We use locally sourced materials and eco-friendly practices</li>
                    <li><i class="fas fa-check-circle"></i> <strong>Community:</strong> We support local artisans and contribute to our community</li>
                </ul>
 <h2>Why Choose Us?</h2>
                <p>When you purchase from Pottery Haven, you're not just buying pottery – you're investing in handcrafted art, supporting local artisans, and bringing a piece of Nepali heritage into your home. Each item is unique, made with love and care by skilled craftspeople.</p>

        </div>

    </div>
</section>

<style>
.about-page {
    padding: 50px 0;
}

.page-hero {
    text-align: center;
    padding: 50px 0 20px;
}

.page-hero h1 {
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.page-hero p {
    font-size: 1.2rem;
    color: #555;
}

.about-intro {
    max-width: 750px;
    margin: 0 auto 50px;
    text-align: center;
}

.about-intro p {
    font-size: 1.2rem;
    line-height: 1.8;
    color: #333;
}

/* --- GALLERY GRID --- */
.about-gallery {
    display: grid;
    gap: 20px;
    grid-template-columns: repeat(3, 1fr);
    margin-bottom: 60px;
}

.gallery-item {
    overflow: hidden;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.gallery-item img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: 0.4s ease;
}

.gallery-item img:hover {
    transform: scale(1.06);
}

/* --- CONTENT SECTIONS --- */
.about-sections {
    max-width: 800px;
    margin: 0 auto;
}

.about-sections section {
    margin-bottom: 50px;
}

.about-sections h2 {
    color: var(--primary-color);
    font-size: 2rem;
    margin-bottom: 15px;
}

.about-sections p {
    font-size: 1.15rem;
    line-height: 1.8;
}

.values-list {
    list-style: none;
    margin-top: 10px;
}

.values-list li {
    margin-bottom: 12px;
    font-size: 1.1rem;
}

.values-list i {
    color: var(--success);
    margin-right: 10px;
}

/* --- RESPONSIVE --- */
@media (max-width: 992px) {
    .about-gallery {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .about-gallery {
        grid-template-columns: 1fr;
    }

    .gallery-item img {
        height: 200px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>

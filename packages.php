<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Our Services</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="./headerfooter/header.css">
    <link rel="stylesheet" href="./headerfooter/footer.css">

     <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>

<body>

 <?php include './headerfooter/header.php'; ?>

    <main class="services-page">

        <!-- HERO BANNER -->

        <section class="hero-banner">

            <div class="hero-content">


                <h1>Our Services</h1>

                <p>
                    Discover our exclusive beauty treatments
                    designed to make you look and feel beautiful.
                    Experience luxury hair styling, skincare,
                    makeup and bridal services with us.
                </p>

            </div>

        </section>

        <!-- CATEGORY FILTERS -->

        <div class="category-nav">

            <button class="active" data-filter="all">All Services</button>
            <button data-filter="hair">Hair</button>
            <button data-filter="skin">Skin & Facial</button>
            <button data-filter="makeup">Makeup</button>
            <button data-filter="nails">Nails</button>
            <button data-filter="bridal">Bridal</button>

        </div>

        <!-- SERVICES CARDS -->

        <div class="services-grid">

            <!-- HAIR STYLING -->

            <div class="service-card" data-category="hair">
                <img src="https://purespadirect.com/cdn/shop/articles/Special-Hair-Occasions_20241121-ai.jpg?v=1780888472&width=1060"
                    alt="Hair Styling">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Hair Styling</h2>
                    <p>Professional hair styling and beautiful looks for every occasion.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 1,500+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- HAIR SPA -->

            <div class="service-card" data-category="hair">
                <img src=https://www.playsalon.in/wp-content/uploads/2026/04/Korean-Hair-Spa.jpg alt="Hair Spa">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Hair Spa</h2>
                    <p>Relaxing hair spa treatment to nourish your hair, restore moisture and leave it soft, smooth and
                        healthy-looking.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 2,500+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- SCALP DETOX -->

            <div class="service-card" data-category="hair">
                <img src=https://thecleanbeautylab.com/cdn/shop/files/CBL_-_Imagenes_cuadradas_servicios.jpg?v=1781636876&width=493 alt="Scalp Detox">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Scalp Detox</h2>
                    <p>A refreshing scalp cleansing treatment that removes product buildup, excess oil and impurities,
                        leaving your scalp feeling clean and refreshed.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 2,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- HAIR EXTENSIONS -->

            <div class="service-card" data-category="hair">
                <img src=https://www.luxsalonllc.com/static/025f80af8bb40874bd940464f841f45d/f0a0a/2.webp alt="Hair Extensions">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Hair Extensions</h2>
                    <p>Add length and volume to your hair with beautiful, natural-looking hair extensions for a
                        glamorous transformation.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 8,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- BRIDAL HAIR -->

            <div class="service-card" data-category="hair">
                <img src="https://assets.nichedirectories.nz/Articles/2395/pdbzuikf.jpeg" alt="Bridal Hair Styling">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Bridal Hair Styling</h2>
                    <p>Elegant bridal hairstyles with beautiful finishing, designed to complement your wedding dress and
                        special day.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 5,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- PARTY HAIRSTYLE -->

            <div class="service-card" data-category="hair">
                <img src=https://femina.wwmindia.com/content/2023/may/wavy-chignon-party-hairstyle-for-long-hair.jpg
                    alt="Party Hairstyle">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Party Hairstyle</h2>
                    <p>Beautiful and trendy hairstyles for parties, birthdays, engagements and special occasions.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 2,500+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- CURLS AND WAVES -->

            <div class="service-card" data-category="hair">
                <img src=https://www.curlyhair.com/img/posts/wavy-hair-1.jpg alt="Curls and Waves">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Curls & Waves</h2>
                    <p>Get gorgeous curls and soft waves with professional styling for an elegant and glamorous look.
                    </p>

                    <div class="service-bottom">
                        <span class="price">Rs. 2,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- HAIR COLORING -->

            <div class="service-card" data-category="hair">
                <img src="https://media.voguearabia.com/photos/691aefb16b5ed41f3ba12746/4:3/w_1280,c_limit/1305824214"
                    alt="Hair Coloring">

                <div class="service-content">
                    <small>Hair Collection</small>
                    <h2>Hair Coloring</h2>
                    <p>Refresh your look with stunning hair colors and highlights.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 3,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- FACIAL -->

            <div class="service-card" data-category="skin">
                <img src=https://www.feeling-fabulous.co.uk/s/cc_images/teaserbox_8784654.jpg?t=1509374150
                    alt="Luxury Facial">

                <div class="service-content">
                    <small>Skin Collection</small>
                    <h2>Luxury Facial</h2>
                    <p>Relaxing facial treatments for refreshed and glowing skin.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 2,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- PARTY MAKEUP -->

            <div class="service-card" data-category="makeup">
                <img src="https://i.pinimg.com/236x/ac/65/0a/ac650acce5cdef7ea8368fee935deee6.jpg" alt="Party Makeup">

                <div class="service-content">
                    <small>Makeup Collection</small>
                    <h2>Party Makeup</h2>
                    <p>Elegant and glamorous makeup for parties and special occasions.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 3,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- NAIL ART -->

            <div class="service-card" data-category="nails">
                <img src=https://thepinkissue.com/wp-content/uploads/2025/04/Pink-cat-eye-nails-with-accent-tulip-art.jpg
                    alt="Nail Art">

                <div class="service-content">
                    <small>Nail Collection</small>
                    <h2>Nail Art</h2>
                    <p>Beautiful nail designs, manicure and elegant nail treatments.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 1,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

            <!-- BRIDAL MAKEUP -->

            <div class="service-card" data-category="bridal">
                <img src="https://www.geetanjalisalon.com/wp-content/uploads/2025/08/advanced-makeup.jpg"
                    alt="Bridal Makeup">

                <div class="service-content">
                    <small>Bridal Collection</small>
                    <h2>Bridal Makeup</h2>
                    <p>Beautiful bridal makeup for your most memorable day.</p>

                    <div class="service-bottom">
                        <span class="price">Rs. 15,000+</span>
                        <a href="https://wa.me/923001234567" class="book-btn">BOOK NOW</a>
                    </div>
                </div>
            </div>

        </div>

    </main>



    <!-- ===== FILTER JAVASCRIPT ===== -->

    <script>
        const filterButtons = document.querySelectorAll('.category-nav button');
        const cards = document.querySelectorAll('.service-card');

        filterButtons.forEach(button => {

            button.addEventListener('click', () => {

                filterButtons.forEach(btn => {
                    btn.classList.remove('active');
                });

                button.classList.add('active');

                const filter = button.dataset.filter;

                cards.forEach(card => {

                    if (
                        filter === 'all' ||
                        card.dataset.category === filter
                    ) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }

                });

            });

        });
    </script>
     <?php include './headerfooter/footer.php'; ?>

</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Website</title>

    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="./headerfooter/header.css">
    <link rel="stylesheet" href="./headerfooter/footer.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<body>

<?php include './headerfooter/header.php'; ?>

    <!-- banner -->

    <div id="carouselExampleControlsNoTouching" class="carousel slide" data-bs-touch="false" data-bs-interval="false">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="./assets/b1.jpeg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="./assets/banner1.png" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="./assets/banner2.png" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- end banner -->

    <!-- services -->

    <main class="services-page">

        <div class="section-heading">
            <span>Blush Beauty Studio</span>
            <h1>Our Services</h1>
            <p>
                Discover our exclusive beauty treatments
                designed to make you look and feel beautiful.
            </p>
        </div>


        <div class="services-grid">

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

            <div class="service-card" data-category="makeup">
                <img src="https://i.pinimg.com/236x/ac/65/0a/ac650acce5cdef7ea8368fee935deee6.jpg" alt="Makeup">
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

            <div class="service-card" data-category="nails">
                <img src="https://www.byrdie.com/thmb/r7tufxmgJ1HMVtHHeUuwwUjVd7A=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/heygreatnails-20250518_145422-498121704_18081239806814029_3453852820157933777_n-171013ebb9274211b8536dc60031a5aa.jpeg"
                    alt="Nail art">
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

    <!-- end services -->

    <!-- products -->

    <main class="products-page">

        <div class="section-heading">
            <span>Blush Beauty Studio</span>
            <h1>Our Products</h1>
            <p>
                Explore our exclusive beauty collection
                crafted to enhance your natural beauty.
            </p>
        </div>

        <div class="products-grid">

            <!-- Product 1 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800" alt="Skincare Serum">

                <div class="product-content">
                    <small>Skincare Collection</small>
                    <h2>Glow Face Serum</h2>
                    <p>
                        A nourishing face serum that helps hydrate
                        your skin and gives it a radiant glow.
                    </p>

                    <div class="product-bottom">
                        <span class="price">Rs. 2,500</span>
                        <a href="./products.php" class="cart-btn">SHOP PRODUCTS</a>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=800" alt="Makeup Collection">

                <div class="product-content">
                    <small>Makeup Collection</small>
                    <h2>Luxury Makeup Kit</h2>
                    <p>
                        A beautiful makeup collection for creating
                        flawless and glamorous everyday looks.
                    </p>

                    <div class="product-bottom">
                        <span class="price">Rs. 4,500</span>
                        <a href="./products.php" class="cart-btn">SHOP PRODUCTS</a>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?w=800" alt="Nail Polish">

                <div class="product-content">
                    <small>Nail Collection</small>
                    <h2>Premium Nail Polish</h2>
                    <p>
                        Gorgeous shades with a smooth finish
                        for beautiful and elegant nails.
                    </p>

                    <div class="product-bottom">
                        <span class="price">Rs. 850</span>
                        <a href="./products.php" class="cart-btn">SHOP PRODUCTS</a>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?w=800" alt="Luxury Perfume">

                <div class="product-content">
                    <small>Fragrance Collection</small>
                    <h2>Luxury Rose Perfume</h2>
                    <p>
                        A beautiful floral fragrance with an
                        elegant and long-lasting scent.
                    </p>

                    <div class="product-bottom">
                        <span class="price">Rs. 3,500</span>
                        <a href="./products.php" class="cart-btn">SHOP PRODUCTS</a>
                    </div>
                </div>
            </div>

        </div>
    </main>
    <!-- end products -->

    <!-- testimonials -->

    <section class="testimonials-section">

        <div class="testimonial-heading">
            <span>LOVE & BEAUTY</span>
            <h1>What Our Clients Say</h1>
            <p>
                Real experiences from our beautiful clients.
                Your love and trust inspire us every day.
            </p>
        </div>

        <div class="testimonial-slider">

            <div class="testimonial-track">

                <!-- Testimonial 1 -->
                <div class="testimonial-card">
                    <div class="quote-icon">“</div>

                    <div class="stars">★★★★★</div>

                    <p class="testimonial-text">
                        I absolutely loved my experience at Blush Beauty Studio.
                        The staff was so professional and welcoming.
                        My makeup looked stunning and lasted all day.
                    </p>

                    <div class="client-info">
                        <div class="client-avatar">A</div>
                        <div>
                            <h3>Ayesha Khan</h3>
                            <span>Makeup Client</span>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card">
                    <div class="quote-icon">“</div>

                    <div class="stars">★★★★★</div>

                    <p class="testimonial-text">
                        Such a beautiful salon with excellent services.
                        I got my hair styled here and the results were
                        even better than I expected. Highly recommended!
                    </p>

                    <div class="client-info">
                        <div class="client-avatar">S</div>
                        <div>
                            <h3>Sana Ahmed</h3>
                            <span>Hair Styling Client</span>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="testimonial-card">
                    <div class="quote-icon">“</div>

                    <div class="stars">★★★★★</div>

                    <p class="testimonial-text">
                        The nail art was absolutely gorgeous.
                        Everything was clean, beautiful and perfectly done.
                        I will definitely visit again!
                    </p>

                    <div class="client-info">
                        <div class="client-avatar">M</div>
                        <div>
                            <h3>Maryam Ali</h3>
                            <span>Nail Art Client</span>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 4 -->
                <div class="testimonial-card">
                    <div class="quote-icon">“</div>

                    <div class="stars">★★★★★</div>

                    <p class="testimonial-text">
                        My bridal makeup was absolutely beautiful.
                        The team understood exactly what I wanted
                        and made my special day even more memorable.
                    </p>

                    <div class="client-info">
                        <div class="client-avatar">H</div>
                        <div>
                            <h3>Hira Malik</h3>
                            <span>Bridal Client</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Slider Controls -->
            <div class="testimonial-controls">
                <button class="testimonial-prev" aria-label="Previous testimonial">
                    &#8592;
                </button>

                <div class="testimonial-dots"></div>

                <button class="testimonial-next" aria-label="Next testimonial">
                    &#8594;
                </button>
            </div>

        </div>

    </section>

    <!-- end testimonials -->


    <!-- YOUTUBE VIDEO SECTION -->

    <section class="youtube-section">

        <div class="youtube-heading">
            <span>OUR BEAUTY WORLD</span>
            <h1>Watch Our Beauty Moments</h1>
            <p>
                Explore our beauty transformations, expert treatments
                and special moments at Blush Beauty Studio.
            </p>
        </div>

        <div class="youtube-container">

            <div class="youtube-video">

                <iframe
                    src="https://www.youtube.com/embed/Hf6abfL1la4"
                    title="Blush Beauty Studio YouTube Video"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>

            </div>

            <div class="youtube-content">

                <span class="video-label">BLUSH BEAUTY STUDIO</span>

                <h2>Beauty Begins With Confidence</h2>

                <p>
                    Discover our exclusive beauty services,
                    professional makeup looks, gorgeous hairstyles
                    and luxurious beauty treatments.
                </p>

                <a href="https://www.youtube.com/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="youtube-btn">
                    VISIT OUR CHANNEL
                </a>

            </div>

        </div>

    </section>





    <script>
        const filterButtons = document.querySelectorAll('.category-nav button');
        const cards = document.querySelectorAll('.service-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {

                filterButtons.forEach(btn =>
                    btn.classList.remove('active')
                );

                button.classList.add('active');

                const filter = button.dataset.filter;

                cards.forEach(card => {
                    if (filter === 'all' ||
                        card.dataset.category === filter) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                });
            });
        });

        // testimonials//


        document.querySelectorAll('.testimonial-slider').forEach(slider => {

            const track = slider.querySelector('.testimonial-track');
            const cards = [...slider.querySelectorAll('.testimonial-card')];

            const prev = slider.querySelector('.testimonial-prev');
            const next = slider.querySelector('.testimonial-next');
            const dotsContainer = slider.querySelector('.testimonial-dots');

            let currentIndex = 0;
            let autoSlide;

            function getVisibleCards() {
                if (window.innerWidth <= 600) return 1;
                if (window.innerWidth <= 950) return 2;
                return 3;
            }

            function getMaxIndex() {
                return Math.max(0, cards.length - getVisibleCards());
            }

            // Create dots
            cards.forEach((card, index) => {
                const dot = document.createElement('button');

                dot.setAttribute('aria-label', `Go to testimonial ${index + 1}`);

                dot.addEventListener('click', () => {
                    currentIndex = Math.min(index, getMaxIndex());
                    updateSlider();
                    restartAutoSlide();
                });

                dotsContainer.appendChild(dot);
            });

            const dots = [...dotsContainer.querySelectorAll('button')];

            function updateSlider() {

                currentIndex = Math.min(currentIndex, getMaxIndex());

                const cardWidth = cards[0].getBoundingClientRect().width;
                const gap = parseFloat(getComputedStyle(track).columnGap) || 0;

                track.style.transform =
                    `translateX(-${currentIndex * (cardWidth + gap)}px)`;

                dots.forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentIndex);
                });
            }

            function moveNext() {
                currentIndex =
                    currentIndex >= getMaxIndex() ? 0 : currentIndex + 1;

                updateSlider();
            }

            function movePrev() {
                currentIndex =
                    currentIndex <= 0 ? getMaxIndex() : currentIndex - 1;

                updateSlider();
            }

            function startAutoSlide() {
                stopAutoSlide();

                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    autoSlide = setInterval(moveNext, 4000);
                }
            }

            function stopAutoSlide() {
                clearInterval(autoSlide);
            }

            function restartAutoSlide() {
                startAutoSlide();
            }

            next.addEventListener('click', () => {
                moveNext();
                restartAutoSlide();
            });

            prev.addEventListener('click', () => {
                movePrev();
                restartAutoSlide();
            });

            slider.addEventListener('mouseenter', stopAutoSlide);
            slider.addEventListener('mouseleave', startAutoSlide);

            slider.addEventListener('focusin', stopAutoSlide);
            slider.addEventListener('focusout', startAutoSlide);

            window.addEventListener('resize', updateSlider);

            updateSlider();
            startAutoSlide();

        });
    </script>







    <!-- JAVASCRIPT FOR MOBILE MENU -->

    <script>
        const menuToggle = document.getElementById("menuToggle");

        const navLinks = document.getElementById("navLinks");

        menuToggle.addEventListener("click", function() {

            navLinks.classList.toggle("active");

            const isOpen = navLinks.classList.contains("active");

            menuToggle.innerHTML = isOpen ?
                '<i class="fa-solid fa-xmark"></i>' :
                '<i class="fa-solid fa-bars"></i>';

            menuToggle.setAttribute("aria-expanded", isOpen);

        });
    </script>

    <?php include './headerfooter/footer.php'; ?>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>
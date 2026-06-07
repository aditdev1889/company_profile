<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <title>PT. Prima Kreasi Framedia | {{ __('hero_badge') }}</title>
    
    <!-- Meta SEO -->
    <meta name="description" content="PT. Prima Kreasi Framedia (CV Prima Framedia) adalah percetakan profesional terpercaya di Jakarta Timur sejak 2013. Melayani cetak buku, brosur, kalender, packaging, spanduk dengan kualitas offset Heidelberg.">
    <meta name="keywords" content="percetakan jakarta timur, cetak buku, custom packaging, offset printing, digital printing, spanduk, brosur, prima kreasi framedia">
    
    <!-- Google Fonts & FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Header Section -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="#home" class="logo">
                    <div class="logo-icon">P</div>
                    <div class="logo-text">PRIMA <span>KREASI</span></div>
                </a>

                <ul class="nav-menu">
                    <li><a href="#home" class="nav-link active">{{ __('nav_home') }}</a></li>
                    <li><a href="#about" class="nav-link">{{ __('nav_about') }}</a></li>
                    <li><a href="#products" class="nav-link">{{ __('nav_products') }}</a></li>
                    <li><a href="#contact" class="nav-link">{{ __('nav_contact') }}</a></li>
                </ul>

                <div class="nav-actions">
                    <!-- Language Switcher -->
                    <div class="lang-switcher">
                        <a href="{{ route('lang', 'id') }}" class="lang-btn {{ app()->getLocale() == 'id' ? 'active' : '' }}">ID</a>
                        <a href="{{ route('lang', 'en') }}" class="lang-btn {{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
                    </div>

                    <!-- Burger Menu for Mobile -->
                    <button class="burger" aria-label="Toggle navigation">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        
        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="container">
                <div class="hero-grid">
                    <div class="hero-content">
                        <span class="section-badge">{{ __('hero_badge') }}</span>
                        <h1 class="hero-title">{!! str_replace(['Cetak', 'Prints'], ['<span>Cetak</span>', '<span>Prints</span>'], __('hero_title')) !!}</h1>
                        <p class="hero-subtitle">{{ __('hero_subtitle') }}</p>
                        <div class="hero-buttons">
                            <a href="#contact" class="btn btn-primary">
                                <i class="fab fa-whatsapp"></i> {{ __('hero_cta_contact') }}
                            </a>
                            <a href="#products" class="btn btn-secondary">
                                <i class="fas fa-print"></i> {{ __('hero_cta_products') }}
                            </a>
                        </div>
                    </div>
                    <div class="hero-visual">
                        <div class="hero-image-wrapper">
                            <img src="{{ asset('images/hero_printing.webp') }}" alt="Printing Press Machine" class="hero-image">
                        </div>
                        <div class="hero-shape-1"></div>
                        <div class="hero-shape-2"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about">
            <div class="container">
                <div class="about-grid">
                    <div class="about-visual reveal">
                        <div class="about-box">
                            <img src="{{ asset('images/about_1.webp') }}" alt="Offset Press Operator">
                        </div>
                        <div class="about-box">
                            <img src="{{ asset('images/about_2.webp') }}" alt="Quality Control Paper">
                        </div>
                        <div class="about-box">
                            <img src="{{ asset('images/about_3.webp') }}" alt="Digital Printing Machine">
                        </div>
                        <div class="about-box">
                            <img src="{{ asset('images/about_4.webp') }}" alt="Finished Book Binding">
                        </div>
                        <div class="about-experience-badge">
                            <h3>13+</h3>
                            <p>Tahun Pengalaman</p>
                        </div>
                    </div>
                    
                    <div class="about-content reveal">
                        <span class="section-badge">{{ __('about_badge') }}</span>
                        <h2 class="section-title">{{ __('about_title') }}</h2>
                        <p class="about-desc-text">{{ __('about_text_1') }}</p>
                        <p class="about-desc-text">{{ __('about_text_2') }}</p>
                        
                        <div class="about-features">
                            <div class="about-feature-card">
                                <h3><i class="fas fa-eye text-cyan"></i> {{ __('about_vision_title') }}</h3>
                                <p>{{ __('about_vision_desc') }}</p>
                            </div>
                            <div class="about-feature-card">
                                <h3><i class="fas fa-bullseye text-cyan"></i> {{ __('about_mission_title') }}</h3>
                                <p>{{ __('about_mission_desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Product Section -->
        <section id="products" class="products">
            <div class="container">
                <div class="text-center" style="text-align: center; display: flex; flex-direction: column; align-items: center;">
                    <span class="section-badge">{{ __('product_badge') }}</span>
                    <h2 class="section-title">{{ __('product_title') }}</h2>
                    <p class="section-subtitle">{{ __('product_subtitle') }}</p>
                </div>

                <!-- Product Filters -->
                <div class="product-filters reveal">
                    <button class="filter-btn active" data-filter="all">{{ __('product_cat_all') }}</button>
                    <button class="filter-btn" data-filter="offset">{{ __('product_cat_offset') }}</button>
                    <button class="filter-btn" data-filter="digital">{{ __('product_cat_digital') }}</button>
                    <button class="filter-btn" data-filter="packaging">{{ __('product_cat_packaging') }}</button>
                </div>

                <!-- Products Grid -->
                <div class="products-grid reveal">
                    
                    <!-- Product 1: Books -->
                    <div class="product-card" data-category="offset">
                        <div class="product-img-wrapper">
                            <img src="{{ asset('images/product_book.webp') }}" alt="Cetak Buku & Majalah" class="product-img">
                            <span class="product-tag">{{ __('product_cat_offset') }}</span>
                        </div>
                        <div class="product-body">
                            <h3 class="product-card-title">{{ __('product_item_book_title') }}</h3>
                            <p class="product-card-desc">{{ __('product_item_book_desc') }}</p>
                            <a href="#contact" class="product-card-action">
                                {{ __('hero_cta_contact') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Product 2: Packaging -->
                    <div class="product-card" data-category="packaging">
                        <div class="product-img-wrapper">
                            <img src="{{ asset('images/product_packaging.webp') }}" alt="Kemasan Produk (Box)" class="product-img">
                            <span class="product-tag">{{ __('product_cat_packaging') }}</span>
                        </div>
                        <div class="product-body">
                            <h3 class="product-card-title">{{ __('product_item_packaging_title') }}</h3>
                            <p class="product-card-desc">{{ __('product_item_packaging_desc') }}</p>
                            <a href="#contact" class="product-card-action">
                                {{ __('hero_cta_contact') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Product 3: Brochures -->
                    <div class="product-card" data-category="digital">
                        <div class="product-img-wrapper">
                            <img src="{{ asset('images/product_brochure.webp') }}" alt="Brosur & Flyer" class="product-img">
                            <span class="product-tag">{{ __('product_cat_digital') }}</span>
                        </div>
                        <div class="product-body">
                            <h3 class="product-card-title">{{ __('product_item_brochure_title') }}</h3>
                            <p class="product-card-desc">{{ __('product_item_brochure_desc') }}</p>
                            <a href="#contact" class="product-card-action">
                                {{ __('hero_cta_contact') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Product 4: Calendar -->
                    <div class="product-card" data-category="offset">
                        <div class="product-img-wrapper">
                            <img src="{{ asset('images/product_calendar.webp') }}" alt="Kalender" class="product-img">
                            <span class="product-tag">{{ __('product_cat_offset') }}</span>
                        </div>
                        <div class="product-body">
                            <h3 class="product-card-title">{{ __('product_item_calendar_title') }}</h3>
                            <p class="product-card-desc">{{ __('product_item_calendar_desc') }}</p>
                            <a href="#contact" class="product-card-action">
                                {{ __('hero_cta_contact') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Product 5: Banners -->
                    <div class="product-card" data-category="digital">
                        <div class="product-img-wrapper">
                            <img src="{{ asset('images/product_banner.webp') }}" alt="Spanduk & Banner" class="product-img">
                            <span class="product-tag">{{ __('product_cat_digital') }}</span>
                        </div>
                        <div class="product-body">
                            <h3 class="product-card-title">{{ __('product_item_banner_title') }}</h3>
                            <p class="product-card-desc">{{ __('product_item_banner_desc') }}</p>
                            <a href="#contact" class="product-card-action">
                                {{ __('hero_cta_contact') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Product 6: Stationery -->
                    <div class="product-card" data-category="offset">
                        <div class="product-img-wrapper">
                            <img src="{{ asset('images/product_stationery.webp') }}" alt="Atribut Kantor (Stationery)" class="product-img">
                            <span class="product-tag">{{ __('product_cat_offset') }}</span>
                        </div>
                        <div class="product-body">
                            <h3 class="product-card-title">{{ __('product_item_stationery_title') }}</h3>
                            <p class="product-card-desc">{{ __('product_item_stationery_desc') }}</p>
                            <a href="#contact" class="product-card-action">
                                {{ __('hero_cta_contact') }} <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact">
            <div class="container">
                <div class="contact-grid">
                    
                    <div class="contact-info reveal">
                        <span class="section-badge">{{ __('contact_badge') }}</span>
                        <h2 class="section-title">{{ __('contact_title') }}</h2>
                        <p class="section-subtitle" style="margin-bottom: 24px;">{{ __('contact_subtitle') }}</p>
                        
                        <div class="contact-info-list">
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-info-content">
                                    <h4>{{ __('contact_info_address_title') }}</h4>
                                    <p>{{ __('contact_info_address_desc') }}</p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div class="contact-info-content">
                                    <h4>{{ __('contact_info_phone_title') }}</h4>
                                    <a href="https://wa.me/6281212345678" target="_blank">+62 812-1234-5678 (WhatsApp)</a>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="contact-info-content">
                                    <h4>{{ __('contact_info_hours_title') }}</h4>
                                    <p>{{ __('contact_info_hours_desc') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Embed Interactive Map Placeholder (PT. Prima Kreasi Framedia, Jakarta Timur Area) -->
                        <div class="contact-map-wrapper">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15865.050478065056!2d106.89063229712104!3d-6.229068019349887!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f36f6d0f6229%3A0xe54e6faec7d1e847!2sPondok%20Bambu%2C%20Duren%20Sawit%2C%20East%20Jakarta%20City%2C%20Jakarta!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid" 
                                width="100%" 
                                height="100%" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    </div>

                    <div class="contact-form-wrapper reveal">
                        <form id="contactForm" action="#" method="POST">
                            <div class="contact-form-group">
                                <label for="name" class="contact-form-label">{{ __('contact_form_name') }} *</label>
                                <input type="text" id="name" name="name" class="contact-form-input" required placeholder="John Doe">
                            </div>

                            <div class="contact-form-group">
                                <label for="email" class="contact-form-label">{{ __('contact_form_email') }}</label>
                                <input type="email" id="email" name="email" class="contact-form-input" placeholder="johndoe@example.com">
                            </div>

                            <div class="contact-form-group">
                                <label for="phone" class="contact-form-label">{{ __('contact_form_phone') }} *</label>
                                <input type="tel" id="phone" name="phone" class="contact-form-input" required placeholder="0812xxxxxxxx">
                            </div>

                            <div class="contact-form-group">
                                <label for="message" class="contact-form-label">{{ __('contact_form_message') }} *</label>
                                <textarea id="message" name="message" class="contact-form-input" required placeholder="Saya ingin cetak brosur lipat 3 sebanyak 1000 pcs..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-form">
                                <i class="fab fa-whatsapp"></i> {{ __('contact_form_submit') }}
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Footer Section -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <a href="#home" class="logo">
                    <div class="logo-icon">P</div>
                    <div class="logo-text">PRIMA <span>KREASI</span></div>
                </a>
                
                <div class="footer-socials">
                    <a href="https://instagram.com" target="_blank" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" class="social-link" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" class="social-link" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
            
            <div class="footer-divider"></div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} PT. Prima Kreasi Framedia. All rights reserved.</p>
                <p>Designed with <i class="fas fa-heart text-cyan" style="color: var(--accent);"></i> for high-quality printing.</p>
            </div>
        </div>
    </footer>

    <!-- Custom Javascript -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>

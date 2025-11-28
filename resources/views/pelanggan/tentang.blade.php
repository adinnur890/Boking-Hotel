@extends('layouts.pelanggan')

@section('title', 'Tentang Augusta Hotels - Luxury Experience')

@section('content')
<div class="container-fluid px-0">
    <!-- Hero Section Premium -->
    <section class="hero-premium position-relative overflow-hidden">
        <div class="hero-background">
            <div class="hero-slide active" style="background-image: url('https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1400&h=700&fit=crop&auto=format')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1564501049412-61c2a3083791?w=1400&h=700&fit=crop&auto=format')"></div>
            <div class="hero-slide" style="background-image: url('https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=1400&h=700&fit=crop&auto=format')"></div>
        </div>

        <div class="hero-overlay"></div>

        <div class="hero-content position-relative">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <div class="hero-badges mb-4">
                            <span class="hero-badge">
                                <i class="bi bi-award-fill"></i>
                                World Luxury Hotel Awards
                            </span>
                            <span class="hero-badge">
                                <i class="bi bi-star-fill"></i>
                                5-Star Excellence
                            </span>
                        </div>
                        <h1 class="hero-title animate-typing">
                            <span class="text-warning">Augusta</span> Hotels
                        </h1>
                        <p class="hero-subtitle">
                            Where Luxury Meets Indonesian Hospitality
                        </p>
                        <p class="hero-description">
                            Sejak 2010, kami telah menciptakan pengalaman menginap tak terlupakan
                            dengan menggabungkan kemewahan internasional dan kehangatan keramahan lokal
                        </p>
                        <div class="hero-stats">
                            <div class="stat-item">
                                <h3>25+</h3>
                                <span>Luxury Properties</span>
                            </div>
                            <div class="stat-item">
                                <h3>12</h3>
                                <span>Countries</span>
                            </div>
                            <div class="stat-item">
                                <h3>98%</h3>
                                <span>Guest Satisfaction</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-scroll">
            <div class="scroll-indicator">
                <span>Explore More</span>
                <div class="scroll-arrow"></div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="vision-section py-6">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="vision-content">
                        <span class="section-label">Our Philosophy</span>
                        <h2 class="section-title">Redefining <span class="text-warning">Luxury</span> Hospitality</h2>
                        <p class="vision-text">
                            Di Augusta Hotels, kami percaya bahwa kemewahan sejati terletak pada perhatian
                            terhadap detail dan pelayanan yang personal. Setiap properti kami dirancang
                            untuk memberikan pengalaman yang mengangkat jiwa dan memanjakan indera.
                        </p>

                        <div class="vision-points">
                            <div class="vision-point">
                                <div class="point-icon">
                                    <i class="bi bi-heart-fill"></i>
                                </div>
                                <div class="point-content">
                                    <h5>Personalized Service</h5>
                                    <p>Setiap tamu mendapatkan perhatian dan pelayanan yang spesial</p>
                                </div>
                            </div>
                            <div class="vision-point">
                                <div class="point-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div class="point-content">
                                    <h5>Uncompromised Quality</h5>
                                    <p>Standar tertinggi dalam setiap aspek pelayanan dan fasilitas</p>
                                </div>
                            </div>
                            <div class="vision-point">
                                <div class="point-icon">
                                    <i class="bi bi-globe2"></i>
                                </div>
                                <div class="point-content">
                                    <h5>Sustainable Luxury</h5>
                                    <p>Kemewahan yang bertanggung jawab terhadap lingkungan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="vision-gallery">
                        <div class="gallery-main">
                            <img src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?w=600&h=400&fit=crop&auto=format"
                                 alt="Luxury Suite" class="img-fluid rounded-3">
                        </div>
                        <div class="gallery-thumbs">
                            <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=200&h=150&fit=crop&auto=format"
                                 alt="Infinity Pool" class="thumb active">
                            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=200&h=150&fit=crop&auto=format"
                                 alt="Fine Dining" class="thumb">
                            <img src="https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=200&h=150&fit=crop&auto=format"
                                 alt="Spa" class="thumb">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Luxury Features -->
    <section class="features-section py-6 bg-light">
        <div class="container">
            <div class="text-center mb-6">
                <span class="section-label">Signature Experience</span>
                <h2 class="section-title">The Augusta <span class="text-warning">Difference</span></h2>
                <p class="section-subtitle">Apa yang membuat pengalaman Augusta Hotels begitu spesial</p>
            </div>

            <div class="features-grid">
                <div class="feature-card luxury">
                    <div class="feature-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <h4>Butler Service</h4>
                    <p>Pelayanan pribadi 24 jam untuk memenuhi setiap kebutuhan Anda</p>
                    <div class="feature-image">
                        <img src="https://images.unsplash.com/photo-1581985673473-0784a7a44e39?w=300&h=200&fit=crop&auto=format"
                             alt="Butler Service">
                    </div>
                </div>

                <div class="feature-card dining">
                    <div class="feature-icon">
                        <i class="bi bi-egg-fried"></i>
                    </div>
                    <h4>Michelin-star Dining</h4>
                    <p>Pengalaman kuliner kelas dunia dengan chef internasional</p>
                    <div class="feature-image">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=300&h=200&fit=crop&auto=format"
                             alt="Fine Dining">
                    </div>
                </div>

                <div class="feature-card wellness">
                    <div class="feature-icon">
                        <i class="bi bi-flower1"></i>
                    </div>
                    <h4>Holistic Wellness</h4>
                    <p>Spa dan wellness center dengan treatment tradisional dan modern</p>
                    <div class="feature-image">
                        <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=300&h=200&fit=crop&auto=format"
                             alt="Wellness">
                    </div>
                </div>

                <div class="feature-card technology">
                    <div class="feature-icon">
                        <i class="bi bi-cpu-fill"></i>
                    </div>
                    <h4>Smart Room</h4>
                    <p>Kamar dengan teknologi canggih untuk kenyamanan maksimal</p>
                    <div class="feature-image">
                        <img src="https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=300&h=200&fit=crop&auto=format"
                             alt="Smart Room Technology" class="img-fluid">
                    </div>
                </div>
            </div>
    </section>

    <!-- Global Presence -->
    <section class="global-section py-6">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <span class="section-label">Global Network</span>
                    <h2 class="section-title">Worldwide <span class="text-warning">Presence</span></h2>
                    <p class="global-text">
                        Dari Bali hingga Barcelona, Augusta Hotels hadir di destinasi paling eksklusif
                        di seluruh dunia, membawa standar kemewahan yang konsisten.
                    </p>

                    <div class="location-stats">
                        <div class="location-stat">
                            <h4>Asia Pacific</h4>
                            <p>15 Luxury Properties</p>
                        </div>
                        <div class="location-stat">
                            <h4>Europe</h4>
                            <p>6 Historic Palaces</p>
                        </div>
                        <div class="location-stat">
                            <h4>Middle East</h4>
                            <p>4 Desert Oasis</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="world-map">
                        <div class="map-point bali" data-city="Bali, Indonesia">
                            <div class="point-pulse"></div>
                            <div class="point-info">
                                <h6>Augusta Bali</h6>
                                <span>Beachfront Resort</span>
                            </div>
                        </div>
                        <div class="map-point singapore" data-city="Singapore">
                            <div class="point-pulse"></div>
                            <div class="point-info">
                                <h6>Augusta Singapore</h6>
                                <span>City Center</span>
                            </div>
                        </div>
                        <div class="map-point tokyo" data-city="Tokyo, Japan">
                            <div class="point-pulse"></div>
                            <div class="point-info">
                                <h6>Augusta Tokyo</h6>
                                <span>Skyline View</span>
                            </div>
                        </div>
                        <div class="map-point paris" data-city="Paris, France">
                            <div class="point-pulse"></div>
                            <div class="point-info">
                                <h6>Augusta Paris</h6>
                                <span>Champs-Élysées</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Premium -->
    <section class="testimonials-section py-6 bg-dark text-white">
        <div class="container">
            <div class="text-center mb-6">
                <span class="section-label">Guest Stories</span>
                <h2 class="section-title">Experiences That <span class="text-warning">Inspire</span></h2>
            </div>

            <div class="testimonials-slider">
                <div class="testimonial-slide active">
                    <div class="testimonial-content">
                        <div class="quote-icon">
                            <i class="bi bi-quote"></i>
                        </div>
                        <p class="testimonial-text">
                            "Augusta Hotels tidak hanya menyediakan akomodasi, mereka menciptakan kenangan.
                            Dari perhatian detail staf hingga keindahan setiap sudut properti, pengalaman
                            ini benar-benar mengubah cara saya memandang kemewahan."
                        </p>
                        <div class="testimonial-author">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face&auto=format"
                                 alt="Alexander Mitchell">
                            <div>
                                <h5>Alexander Mitchell</h5>
                                <span>Luxury Travel Blogger</span>
                                <div class="rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-6">
        <div class="container">
            <div class="cta-card">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="cta-title">Siap Merasakan Kemewahan Augusta?</h2>
                        <p class="cta-text">Pesan menginap Anda sekarang dan temukan mengapa kami menjadi pilihan traveler berpengalaman di seluruh dunia.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('pelanggan.kamar') }}" class="btn btn-warning btn-lg px-5 py-3">
                            <i class="bi bi-calendar-check me-2"></i>
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* Hero Section */
.hero-premium {
    height: 100vh;
    min-height: 800px;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
}

.hero-slide.active {
    opacity: 1;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);
}

.hero-content {
    height: 100vh;
    display: flex;
    align-items: center;
    min-height: 800px;
}

.hero-badges {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.hero-badge {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    padding: 0.5rem 1.5rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
}

.hero-title {
    font-size: 5rem;
    font-weight: 800;
    color: white;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-subtitle {
    font-size: 1.5rem;
    color: #f8f9fa;
    margin-bottom: 2rem;
    font-weight: 300;
}

.hero-description {
    font-size: 1.2rem;
    color: rgba(255,255,255,0.8);
    max-width: 600px;
    margin: 0 auto 3rem;
    line-height: 1.6;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
    color: white;
}

.stat-item h3 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #ffc107;
}

.stat-item span {
    font-size: 0.9rem;
    opacity: 0.8;
}

.hero-scroll {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
}

.scroll-indicator {
    text-align: center;
    color: white;
    cursor: pointer;
}

.scroll-arrow {
    width: 2px;
    height: 30px;
    background: white;
    margin: 0.5rem auto 0;
    position: relative;
    animation: scrollBounce 2s infinite;
}

@keyframes scrollBounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(10px); }
}

/* Sections */
.py-6 {
    padding: 6rem 0;
}

.section-label {
    color: #6c757d;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    font-size: 0.8rem;
    margin-bottom: 1rem;
    display: block;
}

.section-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.section-subtitle {
    font-size: 1.2rem;
    color: #6c757d;
    max-width: 500px;
    margin: 0 auto;
}

/* Vision Section */
.vision-section {
    background: white;
}

.vision-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #6c757d;
    margin-bottom: 3rem;
}

.vision-points {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.vision-point {
    display: flex;
    align-items: flex-start;
    gap: 1.5rem;
}

.point-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #ffc107, #ffb300);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.point-content h5 {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #2c3e50;
}

.point-content p {
    color: #6c757d;
    margin: 0;
}

.vision-gallery {
    position: relative;
}

.gallery-main {
    margin-bottom: 1rem;
}

.gallery-thumbs {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.gallery-thumbs .thumb {
    width: 100px;
    height: 75px;
    border-radius: 10px;
    cursor: pointer;
    opacity: 0.6;
    transition: all 0.3s ease;
}

.gallery-thumbs .thumb.active,
.gallery-thumbs .thumb:hover {
    opacity: 1;
    transform: scale(1.05);
}

/* Features Section */
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
    margin-top: 3rem;
}

.feature-card {
    background: white;
    padding: 2.5rem 2rem;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(135deg, #ffc107, #ffb300);
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #ffc107, #ffb300);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white;
    font-size: 2rem;
}

.feature-card h4 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.feature-card p {
    color: #6c757d;
    margin-bottom: 1.5rem;
}

.feature-image {
    width: 100%;
    height: 120px;
    border-radius: 10px;
    overflow: hidden;
}

.feature-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Smart Room Detail Section */
.smart-room-detail {
    background: white;
    padding: 4rem;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin-top: 4rem;
}

.tech-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
}

.tech-feature {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.tech-feature:hover {
    background: #e9ecef;
    transform: translateX(5px);
}

.tech-feature i {
    font-size: 1.5rem;
}

.tech-feature span {
    font-weight: 600;
    color: #2c3e50;
}

.smart-room-gallery {
    position: relative;
}

.main-tech-image {
    margin-bottom: 1rem;
}

.tech-thumbnails {
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.tech-thumb {
    width: 80px;
    height: 60px;
    border-radius: 8px;
    cursor: pointer;
    opacity: 0.6;
    transition: all 0.3s ease;
}

.tech-thumb.active,
.tech-thumb:hover {
    opacity: 1;
    transform: scale(1.1);
}

/* Global Section */
.global-section {
    background: white;
}

.global-text {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #6c757d;
    margin-bottom: 3rem;
}

.location-stats {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.location-stat h4 {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.location-stat p {
    color: #6c757d;
    margin: 0;
}

.world-map {
    position: relative;
    height: 400px;
    background: url('https://images.unsplash.com/photo-1536922246289-88c42f957773?w=800&h=400&fit=crop&auto=format') center/cover;
    border-radius: 20px;
    overflow: hidden;
}

.map-point {
    position: absolute;
    cursor: pointer;
}

.map-point::before {
    content: attr(data-city);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    font-size: 0.8rem;
    white-space: nowrap;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.map-point:hover::before {
    opacity: 1;
}

.point-pulse {
    width: 12px;
    height: 12px;
    background: #ffc107;
    border-radius: 50%;
    position: relative;
}

.point-pulse::after {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    border: 2px solid #ffc107;
    border-radius: 50%;
    top: -4px;
    left: -4px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(0.8); opacity: 1; }
    100% { transform: scale(2); opacity: 0; }
}

.map-point.bali { top: 65%; left: 75%; }
.map-point.singapore { top: 60%; left: 72%; }
.map-point.tokyo { top: 45%; left: 85%; }
.map-point.paris { top: 35%; left: 48%; }

.point-info {
    position: absolute;
    top: 100%;
    left: 50%;
    transform: translateX(-50%);
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    white-space: nowrap;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.map-point:hover .point-info {
    opacity: 1;
}

.point-info h6 {
    margin: 0;
    font-size: 0.8rem;
    font-weight: 600;
}

.point-info span {
    font-size: 0.7rem;
    color: #6c757d;
}

/* Testimonials */
.testimonials-section {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
}

.testimonials-slider {
    max-width: 800px;
    margin: 0 auto;
}

.testimonial-slide {
    text-align: center;
}

.quote-icon {
    font-size: 3rem;
    color: #ffc107;
    margin-bottom: 2rem;
}

.testimonial-text {
    font-size: 1.3rem;
    line-height: 1.8;
    color: rgba(255,255,255,0.9);
    font-style: italic;
    margin-bottom: 2rem;
}

.testimonial-author {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}

.testimonial-author img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
}

.testimonial-author h5 {
    margin: 0;
    color: white;
}

.testimonial-author span {
    color: rgba(255,255,255,0.7);
    font-size: 0.9rem;
}

.rating {
    color: #ffc107;
    margin-top: 0.5rem;
}

/* CTA Section */
.cta-card {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    padding: 4rem;
    border-radius: 20px;
    color: white;
}

.cta-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.cta-text {
    font-size: 1.2rem;
    opacity: 0.9;
    margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 3rem;
    }

    .hero-stats {
        gap: 1.5rem;
    }

    .section-title {
        font-size: 2rem;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }

    .cta-card {
        padding: 2rem;
        text-align: center;
    }

    .cta-title {
        font-size: 2rem;
    }

    .smart-room-detail {
        padding: 2rem;
    }

    .tech-features {
        grid-template-columns: 1fr;
    }
}

/* Animations */
@keyframes typing {
    from { width: 0 }
    to { width: 100% }
}

.animate-typing {
    overflow: hidden;
    border-right: 3px solid #ffc107;
    white-space: nowrap;
    animation: typing 3.5s steps(40, end), blink-caret 0.75s step-end infinite;
}

@keyframes blink-caret {
    from, to { border-color: transparent }
    50% { border-color: #ffc107 }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Hero Slider
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');

    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }

    setInterval(nextSlide, 5000);

    // Gallery Thumbnails
    const thumbs = document.querySelectorAll('.gallery-thumbs .thumb');
    const mainImage = document.querySelector('.gallery-main img');

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            thumbs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            mainImage.src = this.src.replace('w=200&h=150', 'w=600&h=400');
        });
    });

    // Tech Thumbnails
    const techThumbs = document.querySelectorAll('.tech-thumb');
    const mainTechImage = document.querySelector('.main-tech-image img');

    techThumbs.forEach(thumb => {
        thumb.addEventListener('click', function() {
            techThumbs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            mainTechImage.src = this.src.replace('w=150&h=100', 'w=500&h=350');
        });
    });

    // Smooth Scroll
    document.querySelector('.scroll-indicator').addEventListener('click', function() {
        document.querySelector('.vision-section').scrollIntoView({
            behavior: 'smooth'
        });
    });

    // Map Points Interaction
    const mapPoints = document.querySelectorAll('.map-point');
    mapPoints.forEach(point => {
        point.addEventListener('click', function() {
            const city = this.getAttribute('data-city');
            // Here you can add functionality to show more info about the location
            console.log('Selected city:', city);
        });
    });

    // Intersection Observer for Animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe elements for animation
    const animatedElements = document.querySelectorAll('.feature-card, .vision-point, .testimonial-slide, .tech-feature');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
});
</script>
@endsection

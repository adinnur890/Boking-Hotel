@extends('layouts.pelanggan')

@section('title', 'Kontak Kami - Augusta Hotels')

@section('content')
<div class="container-fluid px-0">
    <!-- Hero Section -->
    <section class="contact-hero position-relative overflow-hidden">
        <div class="hero-background" style="background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1400&h=600&fit=crop&auto=format')"></div>
        <div class="hero-overlay"></div>
        <div class="hero-content position-relative">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1 class="hero-title">Hubungi Kami</h1>
                        <p class="hero-subtitle">
                            Kami siap membantu Anda dengan layanan terbaik
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="contact-info-section py-6">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center mb-6">
                        <span class="section-label">Get In Touch</span>
                        <h2 class="section-title">Informasi <span class="text-warning">Kontak</span></h2>
                        <p class="section-subtitle">Tim kami siap memberikan pelayanan terbaik untuk Anda</p>
                    </div>

                    <div class="row g-4">
                        <!-- Phone -->
                        <div class="col-md-4">
                            <div class="contact-card text-center">
                                <div class="contact-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>
                                <h4>Telepon</h4>
                                <p>+62 812-3456-7890</p>
                                <small>Available 24/7</small>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4">
                            <div class="contact-card text-center">
                                <div class="contact-icon">
                                    <i class="bi bi-envelope-fill"></i>
                                </div>
                                <h4>Email</h4>
                                <p>kontak@augustahotels.com</p>
                                <small>Response within 24 hours</small>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="col-md-4">
                            <div class="contact-card text-center">
                                <div class="contact-icon">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <h4>Alamat</h4>
                                <p>Jl. Merdeka No. 123<br>Jakarta, Indonesia</p>
                                <small>Visit Our Office</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map -->
    <section class="contact-form-section py-6 bg-light">
        <div class="container">
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-6">
                    <div class="contact-form-card">
                        <h3 class="mb-4">Kirim Pesan</h3>
                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Nama Lengkap *</label>
                                        <input type="text" class="form-control" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Email *</label>
                                        <input type="email" class="form-control" placeholder="nama@email.com" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Subjek *</label>
                                        <input type="text" class="form-control" placeholder="Subjek pesan" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="form-label">Pesan *</label>
                                        <textarea class="form-control" rows="6" placeholder="Tulis pesan Anda di sini..." required></textarea>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-warning btn-lg w-100">
                                        <i class="bi bi-send-fill me-2"></i>
                                        Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Map & Business Hours -->
                <div class="col-lg-6">
                    <!-- Real Google Maps -->
                    <div class="map-card mb-4">
                        <div class="map-container">
                            <!-- Google Maps Embed -->
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.86501707583244!3d-6.175161793788785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sMonumen%20Nasional!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                                width="100%"
                                height="300"
                                style="border:0; border-radius: 15px 15px 0 0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                        <div class="map-info p-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                <strong>Augusta Hotels Headquarters</strong>
                            </div>
                            <p class="mb-2">Jl. Merdeka No. 123, Jakarta Pusat</p>
                            <p class="text-muted small mb-3">Dekat dengan Monas dan pusat kota Jakarta</p>
                            <div class="d-grid">
                                <a href="https://maps.google.com/?q=Jl.+Merdeka+No.+123,+Jakarta+Pusat"
                                   target="_blank"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-geo-alt me-1"></i> Buka di Google Maps
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Business Hours -->
                    <div class="hours-card">
                        <h4 class="mb-4">Jam Operasional</h4>
                        <div class="hours-list">
                            <div class="hour-item">
                                <span>Senin - Jumat</span>
                                <span>08:00 - 17:00</span>
                            </div>
                            <div class="hour-item">
                                <span>Sabtu</span>
                                <span>09:00 - 12:00</span>
                            </div>
                            <div class="hour-item">
                                <span>Minggu</span>
                                <span class="text-muted">Libur</span>
                            </div>
                            <div class="hour-item">
                                <span>Layanan Darurat</span>
                                <span class="text-success">24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section py-6">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-6">
                        <span class="section-label">Help Center</span>
                        <h2 class="section-title">Pertanyaan <span class="text-warning">Umum</span></h2>
                    </div>

                    <div class="accordion" id="faqAccordion">
                        <!-- FAQ 1 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Bagaimana cara melakukan reservasi?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Anda dapat melakukan reservasi melalui website kami, aplikasi mobile, atau menghubungi langsung ke nomor telepon kami. Proses reservasi online hanya membutuhkan beberapa menit.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Apakah ada fasilitas parkir?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Ya, kami menyediakan area parkir yang luas dan aman untuk tamu hotel. Parkir tersedia secara gratis selama masa menginap.
                                </div>
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Bagaimana kebijakan pembatalan?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Pembatalan dapat dilakukan 24 jam sebelum check-in tanpa biaya. Untuk pembatalan dalam waktu 24 jam, akan dikenakan biaya sebesar 50% dari total reservasi.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
/* Hero Section */
.contact-hero {
    height: 400px;
    background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
    position: relative;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.4) 100%);
}

.hero-content {
    height: 400px;
    display: flex;
    align-items: center;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    color: white;
    margin-bottom: 1rem;
}

.hero-subtitle {
    font-size: 1.3rem;
    color: rgba(255,255,255,0.9);
    font-weight: 300;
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
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #6c757d;
    max-width: 500px;
    margin: 0 auto;
}

/* Contact Cards */
.contact-card {
    background: white;
    padding: 3rem 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.contact-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.contact-icon {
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

.contact-card h4 {
    font-weight: 600;
    margin-bottom: 1rem;
    color: #2c3e50;
}

.contact-card p {
    color: #495057;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.contact-card small {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Contact Form */
.contact-form-card {
    background: white;
    padding: 3rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    height: 100%;
}

.contact-form-card h3 {
    color: #2c3e50;
    font-weight: 600;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
}

/* Map Card */
.map-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.map-container {
    position: relative;
}

.map-info {
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
}

/* Hours Card */
.hours-card {
    background: white;
    padding: 2.5rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.hours-card h4 {
    color: #2c3e50;
    font-weight: 600;
}

.hours-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.hour-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #e9ecef;
}

.hour-item:last-child {
    border-bottom: none;
}

.hour-item span:first-child {
    font-weight: 500;
    color: #495057;
}

.hour-item span:last-child {
    font-weight: 600;
    color: #2c3e50;
}

/* FAQ Section */
.faq-section {
    background: white;
}

.accordion-button {
    font-weight: 600;
    color: #2c3e50;
    padding: 1.5rem;
    border: none;
    background: #f8f9fa;
    border-radius: 10px !important;
    margin-bottom: 0.5rem;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #ffc107, #ffb300);
    color: white;
    box-shadow: none;
}

.accordion-body {
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 0 0 10px 10px;
    color: #495057;
    line-height: 1.6;
}

/* Google Maps Embed */
.map-container iframe {
    border-radius: 15px 15px 0 0 !important;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }

    .section-title {
        font-size: 2rem;
    }

    .contact-form-card {
        padding: 2rem;
    }

    .hours-card {
        padding: 2rem;
    }

    .py-6 {
        padding: 4rem 0;
    }

    .map-container iframe {
        height: 250px;
    }
}
</style>

<script>
// Form submission
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Simple form validation
            const inputs = contactForm.querySelectorAll('input[required], textarea[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (isValid) {
                // Simulate form submission
                const submitBtn = contactForm.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;

                submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Mengirim...';
                submitBtn.disabled = true;

                setTimeout(() => {
                    submitBtn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Pesan Terkirim!';
                    submitBtn.classList.remove('btn-warning');
                    submitBtn.classList.add('btn-success');

                    // Reset form after 2 seconds
                    setTimeout(() => {
                        contactForm.reset();
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('btn-success');
                        submitBtn.classList.add('btn-warning');
                    }, 2000);
                }, 1500);
            }
        });
    }

    // Add smooth animations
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
    const animatedElements = document.querySelectorAll('.contact-card, .contact-form-card, .map-card, .hours-card');
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
});
</script>
@endsection

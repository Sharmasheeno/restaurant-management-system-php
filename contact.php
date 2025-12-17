<?php
include 'includes/header.php';
?>

<div class="container mt-5">
    <!-- Hero Banner for Contact -->
    <div class="text-center mb-5">
        <h5 class="text-primary text-uppercase letter-spacing-2">Get in Touch</h5>
        <h1 class="display-4 fw-bold">Contact Us</h1>
        <p class="lead text-muted mx-auto" style="max-width: 600px;">Have a question or just want to say hi? We'd love to hear from you.</p>
    </div>

    <div class="row g-5">
        <!-- Contact Form -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form>
                    <div class="row g-3">
                         <div class="col-md-6">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control bg-light border-0" placeholder="Your Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control bg-light border-0" placeholder="name@example.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control bg-light border-0" placeholder="How can we help?">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea class="form-control bg-light border-0" rows="5" placeholder="Write your message here..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 w-100">Send Message</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Contact Info & Map -->
        <div class="col-lg-5">
            <div class="card bg-secondary text-white border-0 rounded-4 p-4 mb-4 position-relative overflow-hidden">
                <div class="position-relative z-1">
                    <h4 class="fw-bold mb-4">Contact Information</h4>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Our Location</h6>
                            <p class="text-white-50 mb-0">123 Culinary Avenue,<br>Food District, London, UK</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start mb-4">
                        <div class="bg-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Phone Number</h6>
                            <p class="text-white-50 mb-0">+44 123 456 7890</p>
                            <small class="text-white-50">Mon-Fri 9am-6pm</small>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start">
                        <div class="bg-primary rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Address</h6>
                            <p class="text-white-50 mb-0">support@order.uk</p>
                        </div>
                    </div>
                </div>
                
                <!-- Decorative Circle -->
                <div class="position-absolute bg-primary rounded-circle" style="width: 200px; height: 200px; top: -50px; right: -50px; opacity: 0.1;"></div>
            </div>
            
            <!-- Map Placeholder -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="height: 300px;">
                 <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?w=800&q=80" class="w-100 h-100" style="object-fit: cover;">
                 <div class="card-img-overlay d-flex align-items-center justify-content-center bg-dark bg-opacity-25">
                     <a href="#" class="btn btn-light rounded-pill px-4 shadow"><i class="fas fa-map"></i> Open in Maps</a>
                 </div>
            </div>
        </div>
    </div>
    
    <!-- FAQ Section -->
    <div class="mt-5 pt-5">
        <h2 class="text-center fw-bold mb-5">Frequently Asked Questions</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion accordion-flush" id="faqAccordion">
                    <div class="accordion-item bg-transparent border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How long does delivery take?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Typically delivery takes between 30-45 minutes depending on your location and store traffic.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-transparent border-bottom">
                         <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Can I track my order?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                Yes! Go to the "Track Order" link in the navigation to see live updates on your food status.
                            </div>
                        </div>
                    </div>
                     <div class="accordion-item bg-transparent border-bottom">
                         <h2 class="accordion-header">
                            <button class="accordion-button collapsed bg-transparent shadow-none fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Do you offer refunds?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                If there is an issue with your order, please contact our support team immediately for a resolution.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

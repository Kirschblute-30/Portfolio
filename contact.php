<?php include 'includes/header.php'; ?>

<div class="container py-4 mt-0">
    <div class="row align-items-center justify-content-center g-5 py-3">
        <div class="col-lg-6" data-aos="fade-up">
            <h1 class="mb-4 fw-bold">Contact Me</h1>
            <form action="https://formspree.io/f/xgonlkpo" method="POST">
                <div class="mb-4">
                    <label class="form-label text-secondary small text-uppercase fw-bold">Name</label>
                    <input type="text" name="name" class="form-control bg-white text-dark py-3" placeholder="Your Name"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small text-uppercase fw-bold">Email</label>
                    <input type="email" name="email" class="form-control bg-white text-dark py-3"
                        placeholder="your@email.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small text-uppercase fw-bold">Message</label>
                    <textarea name="message" class="form-control bg-white text-dark py-3" rows="5"
                        placeholder="How can I help?" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                    Send Message <i class="fas fa-paper-plane ms-2"></i>
                </button>
            </form>
        </div>

        <div class="col-lg-4 text-center d-none d-lg-block" data-aos="zoom-in-left" data-aos-delay="300">
            <!-- User's Paper Plane Image without container -->
            <img src="assets/images/vecteezy_paper-airplane-toy-flying-icon_2733738.jpg" alt="Paper Plane"
                class="img-fluid rounded-4" style="max-height: 380px; mix-blend-mode: multiply;">
        </div>
    </div>

    <!-- Social Links -->
    <div class="text-center mt-5">
        <p class="text-secondary mb-3">Or find me on</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="https://www.facebook.com/Kirschblute.30" target="_blank" rel="noopener noreferrer"
                class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center"
                style="width: 48px; height: 48px;" title="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://github.com/Kirschblute-30" target="_blank" rel="noopener noreferrer"
                class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center"
                style="width: 48px; height: 48px;" title="GitHub">
                <i class="fab fa-github"></i>
            </a>
            <a href="https://www.linkedin.com/in/uy-felix-martin-n-undefined-25642b3b7/" target="_blank"
                rel="noopener noreferrer"
                class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center"
                style="width: 48px; height: 48px;" title="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
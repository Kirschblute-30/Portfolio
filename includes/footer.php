<footer class="portfolio-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4 align-items-start">

            <!-- Brand Column -->
            <div class="col-md-4">
                <h5 class="fw-bold text-light mb-2 portfolio-brand">Felix Martin N. Uy</h5>
                <p class="text-secondary small">Web Developer & Designer crafting clean, modern digital experiences. Based in the Philippines.</p>
            </div>

            <!-- Quick Links Column -->
            <div class="col-md-4 text-md-center">
                <h6 class="fw-semibold text-light mb-3 text-uppercase" style="letter-spacing: 1px;">Quick Links</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="index.php" class="footer-link">Home</a></li>
                    <li><a href="about.php" class="footer-link">About</a></li>
                    <li><a href="projects.php" class="footer-link">Projects</a></li>
                    <li><a href="contact.php" class="footer-link">Contact</a></li>
                </ul>
            </div>

            <!-- Social Column -->
            <div class="col-md-4 text-md-end">
                <h6 class="fw-semibold text-light mb-3 text-uppercase" style="letter-spacing: 1px;">Find Me On</h6>
                <div class="d-flex gap-3 justify-content-md-end">
                    <a href="https://www.facebook.com/Kirschblute.30" target="_blank" rel="noopener noreferrer" class="footer-social-btn" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://github.com/Kirschblute-30" target="_blank" rel="noopener noreferrer" class="footer-social-btn" title="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/uy-felix-martin-n-undefined-25642b3b7/" target="_blank" rel="noopener noreferrer" class="footer-social-btn" title="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Divider + Copyright -->
        <hr class="border-secondary mt-5 mb-3">
        <p class="text-secondary text-center small mb-0">&copy; <?php echo date("Y"); ?> Felix Martin N. Uy. All rights reserved.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS Animation JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800, // values from 0 to 3000, with step 50ms
        once: true, // whether animation should happen only once - while scrolling down
        offset: 100, // offset (in px) from the original trigger point
    });
</script>

</body>

</html>
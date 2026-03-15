<?php include 'includes/header.php'; ?>

<!-- About Hero Section -->
<section class="py-4 mt-0 bg-black bg-opacity-25" id="about-hero">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold mb-4" data-aos="zoom-in">About Me</h1>
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="200">
            <div class="col-lg-8">
                <p class="text-secondary fs-5 lh-lg">
                    Hi, I'm Felix Uy. I'm a Web Developer specializing in PHP, JavaScript, and MySQL. I build clean,
                    modern, and sturdy applications tailored to user needs. Welcome to my creative corner!
                </p>
                <div class="mt-4 d-flex justify-content-center gap-3" data-aos="fade-up" data-aos-delay="400">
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
    </div>
</section>

<!-- My Journey Section -->
<section class="py-5" id="journey">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-md-6" data-aos="fade-right">
                <h2 class="fw-bold mb-4">My Journey</h2>
                <p class="text-secondary fs-5 lh-lg mb-4">
                    My coding journey started with a curiosity about how the web works. Over time, that curiosity
                    evolved into a professional passion. I've spent years honing my skills in backend logic, database
                    management, and creating intuitive frontend designs.
                </p>
                <p class="text-secondary fs-5 lh-lg">
                    Whether it's building complex inventory systems like StockWise from scratch or designing responsive
                    e-commerce interfaces, I approach every project with dedication and a problem-solving mindset.
                </p>
                <a href="projects.php" class="btn btn-outline-primary mt-3 rounded-pill px-4 py-2">See My Work</a>
            </div>

            <div class="col-md-6 text-center" data-aos="fade-left" data-aos-delay="200">
                <img src="assets/images/2x2pic.png" alt="Profile Picture of Felix Uy"
                    class="img-fluid rounded-circle shadow-lg"
                    style="width: 300px; height: 300px; object-fit: cover; border: 5px solid #0d6efd;">
            </div>
        </div>
    </div>
</section>

<!-- What I Do Section -->
<section class="py-5 bg-black bg-opacity-25" id="services">
    <div class="container py-5">
        <h2 class="text-center fw-bold mb-5 display-6" data-aos="fade-down">What I Do</h2>
        <div class="row g-4 justify-content-center mt-3">

            <!-- Service 1 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card bg-dark text-light border-0 shadow h-100 p-3 text-center">
                    <div class="card-body">
                        <div class="mb-4 text-primary">
                            <!-- Simple icon placeholder using a bold character -->
                            <h2 class="display-4 fw-bold bg-black rounded-circle d-inline-block p-3">⚙️</h2>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Backend Development</h4>
                        <p class="card-text text-secondary">
                            Building secure, scalable server-side systems using PHP and interacting with intricate MySQL
                            databases to handle and process complex data dynamically.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card bg-dark text-light border-0 shadow h-100 p-3 text-center">
                    <div class="card-body">
                        <div class="mb-4 text-primary">
                            <h2 class="display-4 fw-bold bg-black rounded-circle d-inline-block p-3">🎨</h2>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Frontend Interfaces</h4>
                        <p class="card-text text-secondary">
                            Crafting engaging, responsive, and accessible user interfaces utilizing HTML, CSS,
                            JavaScript, and Bootstrap 5 to bring polished designs to life.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="card bg-dark text-light border-0 shadow h-100 p-3 text-center">
                    <div class="card-body">
                        <div class="mb-4 text-primary">
                            <h2 class="display-4 fw-bold bg-black rounded-circle d-inline-block p-3">📱</h2>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Mobile & App Dev</h4>
                        <p class="card-text text-secondary">
                            Translating robust logic into native applications using Java and Android Studio, ensuring
                            seamless functionality on mobile platforms.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Call To Action -->
<section class="py-5 text-center mt-5 mb-3">
    <div class="container" data-aos="zoom-in">
        <h3 class="fw-bold mb-4">Let's talk about your next project!</h3>
        <a href="contact.php" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow">Contact Me Today</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
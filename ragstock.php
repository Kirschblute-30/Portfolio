<?php include 'includes/header.php'; ?>

<!-- Project Hero Section -->
<section class="py-4 mt-0 bg-black bg-opacity-25" id="project-hero">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold mb-3" data-aos="zoom-in">Mobile Inventory (Ragstock)</h1>
        <p class="lead text-secondary mb-4" data-aos="fade-up" data-aos-delay="200">A high-performance Android
            application for on-the-go warehouse management and stock tracking.</p>
        <div class="mb-4" data-aos="fade-up" data-aos-delay="300">
            <span class="badge rounded-pill px-3 py-2 me-2 mb-2" style="background-color: #f89820;">Java</span>
            <span class="badge bg-success rounded-pill px-3 py-2 me-2 mb-2">Android Studio</span>
            <span class="badge bg-secondary rounded-pill px-3 py-2 me-2 mb-2">SQLite</span>
            <span class="badge bg-primary rounded-pill px-3 py-2 mb-2">XML Layouts</span>
        </div>
    </div>
</section>

<!-- Project Details Sections -->
<section class="py-5" id="project-details">
    <div class="container py-4">

        <!-- Section 1: Mobility & Speed -->
        <div class="row g-5 align-items-center mb-5 pb-5 border-bottom border-dark">
            <div class="col-lg-4 d-flex justify-content-center" data-aos="fade-right">
                <img src="assets/images/MobInventory1.jpg" alt="Mobile Catalog"
                    class="img-fluid rounded shadow-lg border border-secondary" style="max-height: 500px; width: auto;">
            </div>
            <div class="col-lg-8" data-aos="fade-left" data-aos-delay="200">
                <h3 class="fw-bold mb-4" style="color: #f89820;">Warehouse Mobility</h3>
                <p class="text-secondary fs-5 lh-base">
                    Ragstock was designed to solve the problem of tethered inventory management. Built natively for
                    Android using Java, the application provides a fluid, responsive interface that allows warehouse
                    staff to update stock levels, check product locations, and verify SKUs while physically standing in
                    the aisles.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    The core focus was on reducing friction during high-frequency tasks. Every button and navigation
                    element is optimized for thumb-reach, ensuring that even in a fast-paced environment, data entry
                    remains accurate and efficient.
                </p>
            </div>
        </div>

        <!-- Section 2: Offline-First Data -->
        <div class="row g-5 align-items-center mb-5 pb-5 border-bottom border-dark">
            <div class="col-lg-4 order-lg-2 d-flex justify-content-center" data-aos="fade-left">
                <img src="assets/images/MobInventory2.jpg" alt="Local Database Management"
                    class="img-fluid rounded shadow-lg border border-secondary" style="max-height: 500px; width: auto;">
            </div>
            <div class="col-lg-8 order-lg-1" data-aos="fade-right" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-success">SQLite Architecture</h3>
                <p class="text-secondary fs-5 lh-base">
                    Connectivity in large warehouses can be inconsistent. To tackle this, Ragstock utilizes a robust
                    SQLite database for local persistence. This "offline-first" approach means that data can be logged
                    even without a live connection, with changes synced seamlessly when connectivity is restored.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    I implemented optimized SQL queries to handle complex filtering and search operations locally,
                    ensuring that the catalog remains snappy even when dealing with thousands of product entries.
                </p>
            </div>
        </div>

        <!-- Section 3: User Interaction -->
        <div class="row g-5 align-items-center mb-5 pb-5">
            <div class="col-lg-4 d-flex justify-content-center" data-aos="fade-right">
                <img src="assets/images/MobInventory3.jpg" alt="Stock Update Flow"
                    class="img-fluid rounded shadow-lg border border-secondary" style="max-height: 500px; width: auto;">
            </div>
            <div class="col-lg-8" data-aos="fade-left" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-secondary">Advanced Stock Tracking</h3>
                <p class="text-secondary fs-5 lh-base">
                    The application features a granular stock update flow, allowing users to increment, decrement, or
                    bulk-adjust quantities with a single tap. Visual cues and input validation prevent accidental
                    errors, such as negative stock values or invalid SKU entries.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    By combining Java's Object-Oriented principles with the Android Lifecycle, I ensured that the
                    application remains stable and memory-efficient during long work shifts, providing a reliable tool
                    for professional inventory management.
                </p>

                <div class="mt-5">
                    <a href="projects.php" class="btn btn-outline-light rounded-pill px-4 me-3">Back to Projects</a>
                    <a href="https://github.com/Kirschblute-30/Ragstock.git" target="_blank" rel="noopener noreferrer"
                        class="btn btn-primary rounded-pill px-4"><i class="fab fa-github me-2"></i>View on GitHub</a>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
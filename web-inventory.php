<?php include 'includes/header.php'; ?>

<!-- Project Hero Section -->
<section class="py-4 mt-0 bg-black bg-opacity-25" id="project-hero">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold mb-3" data-aos="zoom-in">Web Inventory System</h1>
        <p class="lead text-secondary mb-4" data-aos="fade-up" data-aos-delay="200">A robust PHP & MySQL solution for
            managing stock and roles.</p>
        <div class="mb-4" data-aos="fade-up" data-aos-delay="300">
            <span class="badge bg-primary rounded-pill px-3 py-2 me-2 mb-2">PHP</span>
            <span class="badge bg-secondary rounded-pill px-3 py-2 me-2 mb-2">MySQL</span>
            <span class="badge bg-info text-dark rounded-pill px-3 py-2 me-2 mb-2">Bootstrap 5</span>
            <span class="badge bg-dark border border-secondary rounded-pill px-3 py-2 mb-2">Vanilla JS</span>
        </div>
    </div>
</section>

<!-- Project Details Sections -->
<section class="py-5" id="project-details">
    <div class="container py-4">

        <!-- Section 1: Dashboard Analytics -->
        <div class="row g-5 align-items-center mb-5 pb-5 border-bottom border-dark">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="assets/images/WebInventory1.png" alt="Dashboard View"
                    class="img-fluid rounded shadow-lg border border-secondary">
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-primary">Real-Time Dashboard Analytics</h3>
                <p class="text-secondary fs-5 lh-base">
                    The heart of StockWise is its central dashboard. Built to give administrators an immediate top-down
                    view of warehouse operations, this dashboard dynamically visualizes low stock alerts, recent
                    activity, and overall inventory valuation. By pulling live data from MySQL using optimized query
                    structures, the system ensures that decisions are made on up-to-the-minute information.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    A key challenge in building this was ensuring the dashboard loaded instantly even with thousands of
                    item records. This was solved by implementing efficient database indexing and server-side pagination
                    for the recent activity feeds.
                </p>
            </div>
        </div>

        <!-- Section 2: Data Management & Roles -->
        <div class="row g-5 align-items-center mb-5 pb-5 border-bottom border-dark">
            <div class="col-lg-6 order-lg-2" data-aos="fade-left">
                <img src="assets/images/WebInventory2.png" alt="Data Management View"
                    class="img-fluid rounded shadow-lg border border-secondary">
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-info">Secure Data Management & Roles</h3>
                <p class="text-secondary fs-5 lh-base">
                    Not every employee needs the same level of access. StockWise implements a strict Role-Based Access
                    Control (RBAC) architecture. While standard floor workers can only view item locations and log stock
                    movements, administrators have full CRUD (Create, Read, Update, Delete) privileges over the backend
                    catalogs and user profiles.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    The data tables themselves are completely sortable and searchable, powered by asynchronous
                    JavaScript requests to the PHP backend. This allows users to find a specific SKU out of a massive
                    list almost instantly without suffering full page reloads.
                </p>
            </div>
        </div>

        <!-- Section 3: Feature Expansions -->
        <div class="row g-5 align-items-center mb-5 pb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="assets/images/WebInventory3.png" alt="Feature Management View"
                    class="img-fluid rounded shadow-lg border border-secondary">
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-success">Stock Tracking & Audit Trails</h3>
                <p class="text-secondary fs-5 lh-base">
                    Accountability is vital in warehouse management. Therefore, every single action taken within the
                    system—from receiving a new shipment to dispatching an order—is logged in a secure, immutable
                    history table. This audit trail tracks the timestamp, the exact quantity changes, and the user who
                    authorized the movement.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    Combining this granular tracking with the fully responsive Bootstrap 5 interface means that managers
                    can pull up the audit trail on a tablet while standing exactly where the discrepancy occurred on the
                    warehouse floor.
                </p>

                <div class="mt-5">
                    <a href="projects.php" class="btn btn-outline-light rounded-pill px-4 me-3">Back to Projects</a>
                    <a href="https://github.com/Kirschblute-30/StockWise.git" target="_blank" rel="noopener noreferrer"
                        class="btn btn-primary rounded-pill px-4"><i class="fab fa-github me-2"></i>View on GitHub</a>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
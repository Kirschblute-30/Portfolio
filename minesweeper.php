<?php include 'includes/header.php'; ?>

<!-- Project Hero Section -->
<section class="py-4 mt-0 bg-black bg-opacity-25" id="project-hero">
    <div class="container text-center py-4">
        <h1 class="display-5 fw-bold mb-3" data-aos="zoom-in">Java GUI Minesweeper Game</h1>
        <p class="lead text-secondary mb-4" data-aos="fade-up" data-aos-delay="200">A classic desktop puzzle game remade
            with modern Object-Oriented Java.</p>
        <div class="mb-4" data-aos="fade-up" data-aos-delay="300">
            <span class="badge rounded-pill px-3 py-2 me-2 mb-2" style="background-color: #f89820;">Java</span>
            <span class="badge bg-secondary rounded-pill px-3 py-2 me-2 mb-2">Swing</span>
            <span class="badge bg-secondary rounded-pill px-3 py-2 me-2 mb-2">AWT</span>
            <span class="badge bg-dark border border-secondary rounded-pill px-3 py-2 mb-2">Object-Oriented
                Design</span>
        </div>
    </div>
</section>

<!-- Project Details Sections -->
<section class="py-5" id="project-details">
    <div class="container py-4">

        <!-- Section 1: Classic Interface -->
        <div class="row g-5 align-items-center mb-5 pb-5 border-bottom border-dark">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="assets/images/Minesweeper1.png" alt="Minesweeper Game Interface"
                    class="img-fluid rounded shadow-lg border border-secondary">
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-primary">Classic Desktop Interface</h3>
                <p class="text-secondary fs-5 lh-base">
                    This project accurately recreates the feel of the legendary Windows Minesweeper game using Java's
                    Swing and AWT libraries. The main game board is dynamically generated using a customized
                    <code>GridLayout</code> populated with interactive <code>JButton</code> objects.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    Every visual element, from the iconic smiley face reset button to the segmented digital timer and
                    mine counter displays, was carefully built to mimic the nostalgic layout while maintaining clean,
                    modern code separation beneath the surface.
                </p>
            </div>
        </div>

        <!-- Section 2: Game Logic & Algorithms -->
        <div class="row g-5 align-items-center mb-5 pb-5 border-bottom border-dark">
            <div class="col-lg-6 order-lg-2" data-aos="fade-left">
                <img src="assets/images/Minesweeper2.png" alt="Minesweeper Revealed Board"
                    class="img-fluid rounded shadow-lg border border-secondary">
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-info">Core Game Logic & Algorithms</h3>
                <p class="text-secondary fs-5 lh-base">
                    Behind the UI lies a robust, event-driven architecture. The game relies heavily on
                    <code>MouseListeners</code> to differentiate between left-clicks (revealing a tile) and right-clicks
                    (planting a flag).
                </p>
                <p class="text-secondary fs-5 lh-base">
                    A major technical highlight of this build is the <strong>recursive flood-fill algorithm</strong>.
                    When a player clicks an empty tile (one with zero adjacent mines), the program uses recursion to
                    automatically fan out and reveal all connected empty tiles instantaneously, exactly behaving like
                    the original game mechanics.
                </p>
            </div>
        </div>

        <!-- Section 3: Customization -->
        <div class="row g-5 align-items-center mb-5 pb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <img src="assets/images/Minesweeper3.png" alt="Minesweeper Game Menu"
                    class="img-fluid rounded shadow-lg border border-secondary">
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                <h3 class="fw-bold mb-4 text-success">Difficulty & Customization</h3>
                <p class="text-secondary fs-5 lh-base">
                    The desktop application comes fully equipped with the standard difficulty presets: Beginner (9x9),
                    Intermediate (16x16), and Expert (30x16), along with dynamic menu dropdowns mapped to action
                    listeners to rebuild the board on the fly.
                </p>
                <p class="text-secondary fs-5 lh-base">
                    The game maintains strict state control—managing game over (hitting a mine) versus game won
                    (flagging all mines successfully) gracefully, pausing the timer thread securely without leaking
                    memory.
                </p>

                <div class="mt-5">
                    <a href="projects.php" class="btn btn-outline-light rounded-pill px-4 me-3">Back to Projects</a>
                    <a href="https://github.com/Kirschblute-30/Minesweeper.git" target="_blank" rel="noopener noreferrer"
                        class="btn btn-primary rounded-pill px-4"><i class="fab fa-github me-2"></i>View on GitHub</a>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
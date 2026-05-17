<section class="hero-panel">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge text-bg-dark mb-3">Fresh Brewed MVC</span>
            <h1 class="display-5 fw-bold mb-3">Welcome to PHPEX</h1>
            <p class="lead text-secondary mb-4">A lightweight PHP app with user authentication, user listing and edit, and a clean Bootstrap 5 design.</p>
            <?php if (isset($message)): ?>
                <p class="text-body-secondary mb-4"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <?php if (empty($_SESSION['user'])): ?>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-dark" href="/signin">Login</a>
                    <a class="btn btn-outline-secondary" href="/signup">Create account</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-lg-5">
            <div class="content-card p-4 h-100">
                <h2 class="h4 mb-3">What is included</h2>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0">Bootstrap 5 layout and responsive navigation</li>
                    <li class="list-group-item px-0">Simple authentication flow</li>
                    <li class="list-group-item px-0">User listing and detail pages</li>
                </ul>
            </div>
        </div>
    </div>
</section>
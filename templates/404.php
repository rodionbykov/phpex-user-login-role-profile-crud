<div class="row justify-content-center text-center">
    <div class="col-lg-6">
        <div class="content-card p-4 p-md-5">
            <span class="badge text-bg-danger mb-3">404</span>
            <h1 class="h2 mb-3">Template Not Found</h1>
            <p class="text-secondary">The requested template could not be found.</p>
            <?php if (isset($missingTemplate)): ?>
                <p class="small text-secondary">Missing template: <?php echo htmlspecialchars($missingTemplate, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <a class="btn btn-dark" href="/">Go back home</a>
        </div>
    </div>
</div>
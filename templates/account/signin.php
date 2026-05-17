<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5">
        <div class="content-card p-4 p-md-5">
            <h1 class="h2 mb-3">Sign In</h1>
            <p class="text-secondary mb-4">Access your PHPEX account.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/signin" method="post" class="d-grid gap-3">
                <div>
                    <label class="form-label" for="email">Email (test@example.com)</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div>
                    <label class="form-label" for="password">Password (12345678)</label>
                    <input class="form-control" type="password" id="password" name="password" required>
                </div>

                <button class="btn btn-dark" type="submit">Sign In</button>
            </form>

            <p class="mt-4 mb-0 text-secondary">Don't have an account? <a href="/signup">Sign up</a></p>
        </div>
    </div>
</div>

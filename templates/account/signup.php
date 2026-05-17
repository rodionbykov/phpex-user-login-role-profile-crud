<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="content-card p-4 p-md-5">
            <h1 class="h2 mb-3">Create Account</h1>
            <p class="text-secondary mb-4">Join PHPEX and start using the app.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/signup" method="post" class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="name">Name</label>
                    <input class="form-control" type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <div class="col-12">
                    <button class="btn btn-dark" type="submit">Sign Up</button>
                </div>
            </form>

            <p class="mt-4 mb-0 text-secondary">Already have an account? <a href="/signin">Sign in</a></p>
        </div>
    </div>
</div>

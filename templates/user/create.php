<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="content-card p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h2 mb-1">Create New User</h1>
                    <p class="text-secondary mb-0">Create a new non-admin user account.</p>
                </div>
                <a class="btn btn-outline-secondary" href="/users">Back to user list</a>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/user/create" method="post" class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="name">Name</label>
                    <input class="form-control" type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="col-12">
                    <label class="form-label" for="email">Email Address</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" autocomplete="new-password" required>
                    <small class="text-secondary">Minimum 6 characters.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-dark" type="submit">Create User</button>
                    <a class="btn btn-outline-secondary" href="/users">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

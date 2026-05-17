<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="content-card p-4 p-md-5">
            <h1 class="h2 mb-3">Edit User Profile</h1>
            <p class="text-secondary mb-4">Update user name and password.</p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="/user/<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>/edit" method="post" class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="name">Name</label>
                    <input class="form-control" type="text" id="name" name="name" value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="password">New Password</label>
                    <input class="form-control" type="password" id="password" name="password" autocomplete="new-password">
                    <small class="text-secondary">Leave blank to keep current password.</small>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="confirm_password">Confirm New Password</label>
                    <input class="form-control" type="password" id="confirm_password" name="confirm_password" autocomplete="new-password">
                </div>

                <?php if (empty($isEditingSelf)): ?>
                    <div class="col-12">
                        <div class="border rounded p-3">
                            <p class="fw-semibold mb-2">Roles</p>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="role_admin" name="role_admin" value="1"
                                    <?= in_array('admin', $user['roles'] ?? [], true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="role_admin">
                                    Admin
                                    <small class="text-secondary d-block">Grants full administrative privileges.</small>
                                </label>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-dark" type="submit">Save Changes</button>
                    <a class="btn btn-outline-secondary" href="/user/<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="content-card p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <h1 class="h2 mb-0">User Details</h1>
                <div class="d-flex gap-2">
                    <?php if (!empty($canEdit) && isset($user) && $user): ?>
                        <a class="btn btn-dark" href="/user/<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>/edit">Edit User</a>
                    <?php endif; ?>
                    <a class="btn btn-outline-secondary" href="/users">Back to user list</a>
                </div>
            </div>

            <?php if (isset($user) && $user): ?>
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0"><strong>ID:</strong> <?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="list-group-item px-0"><strong>Name:</strong> <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="list-group-item px-0"><strong>Email:</strong> <?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="list-group-item px-0"><strong>Roles:</strong> <?php echo htmlspecialchars(implode(', ', $user['roles'] ?? ['user']), ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning mb-0">User not found.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
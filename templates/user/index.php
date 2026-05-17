<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="content-card p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h2 mb-1">User List</h1>
                    <p class="text-secondary mb-0">Browse registered users.</p>
                </div>
                <?php if (!empty($_SESSION['user']) && in_array('admin', $_SESSION['user']['roles'] ?? [], true)): ?>
                    <a class="btn btn-dark" href="/user/create">Create User</a>
                <?php endif; ?>
            </div>

            <div class="list-group">
                <?php if (isset($users) && is_array($users) && $users !== []): ?>
                    <?php foreach ($users as $user): ?>
                        <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="/user/<?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <span>
                                
                            <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>

    						<?php foreach ($user['roles'] ?? ['user'] as $role): ?>
	    						<span class="badge <?= $role === 'admin' ? 'bg-danger' : 'bg-secondary' ?> me-1">
		    						<?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?>
			    				</span>
				    		<?php endforeach; ?>

                            </span>

                            <span class="badge text-bg-light">ID: <?php echo htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="list-group-item text-secondary">No users found.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
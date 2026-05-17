<div class="row justify-content-center">
	<div class="col-lg-8">
		<div class="content-card p-4 p-md-5">
			<div class="mb-4">
				<h1 class="h2 mb-2">Account Dashboard</h1>
				<p class="text-secondary mb-0">Welcome back, <?= htmlspecialchars($user['name'] ?? 'User', ENT_QUOTES, 'UTF-8') ?>.</p>
				<div class="mt-3">
					<a class="btn btn-dark" href="/account/edit">Edit Profile</a>
				</div>
			</div>

			<div class="list-group list-group-flush">
				<div class="list-group-item px-0">
					<span class="text-secondary d-block small">Name</span>
					<strong><?= htmlspecialchars($user['name'] ?? 'User', ENT_QUOTES, 'UTF-8') ?></strong>
				</div>
				<div class="list-group-item px-0">
					<span class="text-secondary d-block small">Email</span>
					<strong><?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
				</div>
				<div class="list-group-item px-0">
						<span class="text-secondary d-block small">Roles</span>
						<?php foreach ($user['roles'] ?? ['user'] as $role): ?>
							<span class="badge <?= $role === 'admin' ? 'bg-danger' : 'bg-secondary' ?> me-1">
								<?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?>
							</span>
						<?php endforeach; ?>
					</div>			
				</div>
		</div>
	</div>
</div>

<?php
	require_once __DIR__ . '/init.php';
	$pdo = get_pdo();
	$stmt = $pdo->query('SELECT j.id, j.company_id, j.title, j.description, j.location, u.name AS company_name FROM jobs j JOIN users u ON u.id = j.company_id ORDER BY j.created_at DESC');
	$jobs = $stmt->fetchAll();
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Jobs</h2>
		<?php if (has_role('company')): ?>
			<p><a href="job_create.php"><button>Create Job</button></a></p>
		<?php endif; ?>
		<?php foreach ($jobs as $job): ?>
			<div class="card">
				<h3><?php echo htmlspecialchars($job['title']); ?></h3>
				<p><strong>Company:</strong> <?php echo htmlspecialchars($job['company_name']); ?></p>
				<?php if (!empty($job['location'])): ?><p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p><?php endif; ?>
				<p><?php echo nl2br(htmlspecialchars(substr($job['description'], 0, 300))); ?>...</p>
				<p>
					<a href="apply.php?job_id=<?php echo (int)$job['id']; ?>"><button>Apply</button></a>
					<?php if (has_role('company') && (int)$job['company_id'] === (int)current_user()['id']): ?>
						<a href="job_edit.php?id=<?php echo (int)$job['id']; ?>"><button class="secondary">Edit</button></a>
						<a href="job_delete.php?id=<?php echo (int)$job['id']; ?>" onclick="return confirm('Delete this job?');"><button class="secondary">Delete</button></a>
					<?php endif; ?>
				</p>
			</div>
		<?php endforeach; ?>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>

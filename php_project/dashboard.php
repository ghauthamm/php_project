<?php
	require_once __DIR__ . '/init.php';
	require_login();
	$user = current_user();
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Dashboard</h2>
		<p>Hello, <?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['role']); ?>)</p>
		<?php if (has_role('company')): ?>
			<p><a href="job_create.php"><button>Create Job</button></a></p>
		<?php endif; ?>
		<p><a href="jobs.php">Browse Jobs</a></p>
		<p><a href="applications.php">View Applications</a></p>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>

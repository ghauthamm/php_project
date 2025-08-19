<?php
	require_once __DIR__ . '/init.php';
	require_login();
	if (!has_role('student')) {
		header('HTTP/1.1 403 Forbidden');
		echo 'Forbidden';
		exit;
	}
	$pdo = get_pdo();
	$jobId = (int)($_GET['job_id'] ?? 0);
	if ($jobId <= 0) {
		header('Location: jobs.php');
		exit;
	}
	$error = '';
	$success = '';
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$cover = trim($_POST['cover_letter'] ?? '');
		try {
			$stmt = $pdo->prepare('INSERT INTO applications (job_id, student_id, cover_letter) VALUES (?, ?, ?)');
			$stmt->execute([$jobId, current_user()['id'], $cover]);
			$success = 'Application submitted.';
		} catch (PDOException $e) {
			$error = 'You may have already applied to this job.';
		}
	}
	$jstmt = $pdo->prepare('SELECT j.id, j.title, u.name AS company_name FROM jobs j JOIN users u ON u.id = j.company_id WHERE j.id = ?');
	$jstmt->execute([$jobId]);
	$job = $jstmt->fetch();
	if (!$job) { echo 'Job not found'; exit; }
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Apply: <?php echo htmlspecialchars($job['title']); ?> at <?php echo htmlspecialchars($job['company_name']); ?></h2>
		<?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
		<?php if ($success): ?><div class="alert success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
		<form method="post">
			<div class="field"><label>Cover Letter</label><textarea name="cover_letter" rows="8"></textarea></div>
			<button type="submit">Submit Application</button>
			<a href="jobs.php"><button type="button" class="secondary">Back</button></a>
		</form>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>

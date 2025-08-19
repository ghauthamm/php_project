<?php
	require_once __DIR__ . '/init.php';
	require_login();
	if (!has_role('company')) {
		header('HTTP/1.1 403 Forbidden');
		echo 'Forbidden';
		exit;
	}
	$pdo = get_pdo();
	$id = (int)($_GET['id'] ?? 0);
	$stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ? AND company_id = ?');
	$stmt->execute([$id, current_user()['id']]);
	$job = $stmt->fetch();
	if (!$job) {
		header('HTTP/1.1 404 Not Found');
		echo 'Job not found';
		exit;
	}
	$error = '';
	$success = '';
	if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$title = trim($_POST['title'] ?? '');
		$description = trim($_POST['description'] ?? '');
		$location = trim($_POST['location'] ?? '');
		$salary = trim($_POST['salary'] ?? '');
		if ($title === '' || $description === '') {
			$error = 'Title and description are required.';
		} else {
			$upd = $pdo->prepare('UPDATE jobs SET title = ?, description = ?, location = ?, salary_range = ? WHERE id = ? AND company_id = ?');
			$upd->execute([$title, $description, $location, $salary, $id, current_user()['id']]);
			$success = 'Job updated.';
			$stmt->execute([$id, current_user()['id']]);
			$job = $stmt->fetch();
		}
	}
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Edit Job</h2>
		<?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
		<?php if ($success): ?><div class="alert success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
		<form method="post">
			<div class="field"><label>Title</label><input type="text" name="title" value="<?php echo htmlspecialchars($job['title']); ?>" required></div>
			<div class="field"><label>Description</label><textarea name="description" rows="6" required><?php echo htmlspecialchars($job['description']); ?></textarea></div>
			<div class="field"><label>Location</label><input type="text" name="location" value="<?php echo htmlspecialchars($job['location'] ?? ''); ?>"></div>
			<div class="field"><label>Salary Range</label><input type="text" name="salary" value="<?php echo htmlspecialchars($job['salary_range'] ?? ''); ?>"></div>
			<button type="submit">Save</button>
			<a href="jobs.php"><button type="button" class="secondary">Back</button></a>
		</form>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>

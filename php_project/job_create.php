<?php
	require_once __DIR__ . '/init.php';
	require_login();
	if (!has_role('company')) {
		header('HTTP/1.1 403 Forbidden');
		echo 'Forbidden';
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
			$pdo = get_pdo();
			$stmt = $pdo->prepare('INSERT INTO jobs (company_id, title, description, location, salary_range) VALUES (?, ?, ?, ?, ?)');
			$stmt->execute([current_user()['id'], $title, $description, $location, $salary]);
			$success = 'Job created.';
		}
	}
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Create Job</h2>
		<?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
		<?php if ($success): ?><div class="alert success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
		<form method="post">
			<div class="field"><label>Title</label><input type="text" name="title" required></div>
			<div class="field"><label>Description</label><textarea name="description" rows="6" required></textarea></div>
			<div class="field"><label>Location</label><input type="text" name="location"></div>
			<div class="field"><label>Salary Range</label><input type="text" name="salary"></div>
			<button type="submit">Create</button>
		</form>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>

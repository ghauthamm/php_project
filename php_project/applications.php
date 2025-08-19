<?php
	require_once __DIR__ . '/init.php';
	require_login();
	$pdo = get_pdo();
	$user = current_user();
	if (has_role('student')) {
		$stmt = $pdo->prepare('SELECT a.id, a.status, a.created_at, j.title, u.name AS company_name FROM applications a JOIN jobs j ON j.id = a.job_id JOIN users u ON u.id = j.company_id WHERE a.student_id = ? ORDER BY a.created_at DESC');
		$stmt->execute([$user['id']]);
		$rows = $stmt->fetchAll();
	} elseif (has_role('company')) {
		$stmt = $pdo->prepare('SELECT a.id, a.status, a.created_at, j.title, su.name AS student_name FROM applications a JOIN jobs j ON j.id = a.job_id JOIN users su ON su.id = a.student_id WHERE j.company_id = ? ORDER BY a.created_at DESC');
		$stmt->execute([$user['id']]);
		$rows = $stmt->fetchAll();
	} else { // admin sees all
		$rows = $pdo->query('SELECT a.id, a.status, a.created_at, j.title, su.name AS student_name, cu.name AS company_name FROM applications a JOIN jobs j ON j.id = a.job_id JOIN users su ON su.id = a.student_id JOIN users cu ON cu.id = j.company_id ORDER BY a.created_at DESC')->fetchAll();
	}
?>
<?php require_once __DIR__ . '/header.php'; ?>
	<div class="card">
		<h2>Applications</h2>
		<table class="table">
			<thead>
				<tr>
					<th>ID</th>
					<th>Job</th>
					<?php if (has_role('student')): ?><th>Company</th><?php endif; ?>
					<?php if (has_role('company') || has_role('admin')): ?><th>Student</th><?php endif; ?>
					<th>Status</th>
					<th>Date</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($rows as $r): ?>
					<tr>
						<td><?php echo (int)$r['id']; ?></td>
						<td><?php echo htmlspecialchars($r['title']); ?></td>
						<?php if (has_role('student')): ?><td><?php echo htmlspecialchars($r['company_name']); ?></td><?php endif; ?>
						<?php if (has_role('company') || has_role('admin')): ?><td><?php echo htmlspecialchars($r['student_name']); ?></td><?php endif; ?>
						<td><?php echo htmlspecialchars($r['status']); ?></td>
						<td><?php echo htmlspecialchars($r['created_at']); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
<?php require_once __DIR__ . '/footer.php'; ?>

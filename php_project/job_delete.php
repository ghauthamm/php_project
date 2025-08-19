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
	if ($id > 0) {
		$stmt = $pdo->prepare('DELETE FROM jobs WHERE id = ? AND company_id = ?');
		$stmt->execute([$id, current_user()['id']]);
	}
	header('Location: jobs.php');
	exit;
?>

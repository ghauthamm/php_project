<?php
	function current_user(): ?array {
		return isset($_SESSION['user']) ? $_SESSION['user'] : null;
	}

	function is_logged_in(): bool {
		return current_user() !== null;
	}

	function require_login(): void {
		if (!is_logged_in()) {
			header('Location: login.php');
			exit;
		}
	}

	function has_role(string $role): bool {
		$user = current_user();
		return $user && isset($user['role']) && $user['role'] === $role;
	}

	function require_role(string $role): void {
		if (!has_role($role)) {
			header('HTTP/1.1 403 Forbidden');
			echo 'Forbidden';
			exit;
		}
	}

	function login_user(string $email, string $password): bool {
		$pdo = get_pdo();
		$stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
		$stmt->execute([$email]);
		$user = $stmt->fetch();
		if ($user && password_verify($password, $user['password_hash'])) {
			unset($user['password_hash']);
			$_SESSION['user'] = $user;
			return true;
		}
		return false;
	}

	function logout_user(): void {
		$_SESSION = [];
		if (ini_get('session.use_cookies')) {
			$params = session_get_cookie_params();
			setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
		}
		session_destroy();
	}

	function register_user(string $name, string $email, string $password, string $role = 'student'): array {
		$allowed_roles = ['student', 'company', 'admin'];
		if (!in_array($role, $allowed_roles, true)) {
			$role = 'student';
		}

		$pdo = get_pdo();
		$exists = $pdo->prepare('SELECT id FROM users WHERE email = ?');
		$exists->execute([$email]);
		if ($exists->fetch()) {
			return ['ok' => false, 'error' => 'Email already registered'];
		}

		$hash = password_hash($password, PASSWORD_DEFAULT);
		$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
		$stmt->execute([$name, $email, $hash, $role]);
		return ['ok' => true];
	}
?>

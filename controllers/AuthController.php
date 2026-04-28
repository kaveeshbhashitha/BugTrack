<?php
declare(strict_types=1);

class AuthController extends BaseController
{
    public function showLogin(): void
    {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function login(string $method): void
    {
        if ($method !== 'POST') {
            $this->redirect('login');
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = (new User())->findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $_SESSION['flash_error'] = 'Invalid credentials';
            $this->redirect('login');
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?route=login');
        exit;
    }
}

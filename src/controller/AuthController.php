<?php

class AuthController extends BaseController
{
    public function register(): void
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if ($name === '' || $email === '' || $password === '') {
                $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
            } elseif (strlen($password) < 6) {
                $error = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
            } elseif ($this->userModel->findByEmail($email)) {
                $error = 'อีเมลนี้มีผู้ใช้งานแล้ว';
            } elseif ($this->userModel->create($name, $email, $password)) {
                $this->flash('success', 'สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ');
                $this->redirect('login');
            } else {
                $error = 'ไม่สามารถสมัครสมาชิกได้';
            }
        }
        $this->render(__DIR__ . '/../view/public/auth/register.php', ['error' => $error]);
    }

    public function login(): void
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $account = $this->userModel->findByEmail($email);
            if ($account && password_verify($password, $account['password'])) {
                $_SESSION['user'] = [
                    'id' => (int) $account['id'],
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'role' => $account['role'],
                ];
                $this->flash('success', 'เข้าสู่ระบบสำเร็จ');
                if ($this->isAdmin()) {
                    header('Location: /admin/');
                    exit;
                }
                $this->redirect('home');
            }
            $error = 'อีเมลหรือรหัสผ่านไม่ถูกต้อง';
        }
        $this->render(__DIR__ . '/../view/public/auth/login.php', ['error' => $error]);
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ?r=home');
        exit;
    }

    public function profile(): void
    {
        $this->requireLogin();
        $id = (int) $_SESSION['user']['id'];
        $profile = $this->userModel->findById($id);
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            if ($name === '' || $email === '') {
                $error = 'กรุณากรอกชื่อและอีเมล';
            } else {
                $existing = $this->userModel->findByEmail($email);
                if ($existing && (int) $existing['id'] !== $id) {
                    $error = 'อีเมลนี้ถูกใช้งานแล้ว';
                } else {
                    $this->userModel->updateProfile($id, $name, $email);
                    if ($newPassword !== '') {
                        if (!password_verify($currentPassword, $profile['password'])) {
                            $error = 'รหัสผ่านเดิมไม่ถูกต้อง';
                        } elseif (strlen($newPassword) < 6) {
                            $error = 'รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร';
                        } else {
                            $this->userModel->changePassword($id, $newPassword);
                            $this->flash('success', 'แก้ไขโปรไฟล์และรหัสผ่านสำเร็จ');
                            $this->redirect('profile');
                        }
                    } else {
                        $_SESSION['user']['name'] = $name;
                        $_SESSION['user']['email'] = $email;
                        $this->flash('success', 'แก้ไขโปรไฟล์สำเร็จ');
                        $this->redirect('profile');
                    }
                    $profile = $this->userModel->findById($id);
                }
            }
        }

        $this->render(__DIR__ . '/../view/public/user/profile.php', [
            'profile' => $profile,
            'error' => $error,
        ]);
    }
}

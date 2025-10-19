<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
    private $maxLoginAttempts = 5;
    private $lockoutDuration = 900; // 15 minutes in seconds

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getUserById($id) {
    $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


    public function register($username, $email, $fullname, $password, $role = 'user') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, fullname, password, role) VALUES (:username, :email, :fullname, :password, :role)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        return $stmt->execute();
    }

    public function login($identifier, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :identifier OR email = :identifier");
        $stmt->bindParam(':identifier', $identifier);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user) {
            if ($user['login_attempts'] >= $this->maxLoginAttempts && $user['lockout_time'] > date('Y-m-d H:i:s')) {
                return ['error' => 'Tài khoản bị khóa. Thử lại sau ' . ceil((strtotime($user['lockout_time']) - time()) / 60) . ' phút.'];
            }
            if (password_verify($password, $user['password'])) {
                $stmt = $this->db->prepare("UPDATE users SET login_attempts = 0, lockout_time = NULL WHERE id = :id");
                $stmt->bindParam(':id', $user['id']);
                $stmt->execute();
                return $user;
            } else {
                $attempts = $user['login_attempts'] + 1;
                $lockoutTime = ($attempts >= $this->maxLoginAttempts) ? date('Y-m-d H:i:s', time() + $this->lockoutDuration) : null;
                $stmt = $this->db->prepare("UPDATE users SET login_attempts = :attempts, lockout_time = :lockout_time WHERE id = :id");
                $stmt->bindParam(':attempts', $attempts);
                $stmt->bindParam(':lockout_time', $lockoutTime);
                $stmt->bindParam(':id', $user['id']);
                $stmt->execute();
                return ['error' => 'Mật khẩu không đúng.'];
            }
        }
        return ['error' => 'Tài khoản không tồn tại.'];
    }

    // public function setRememberToken($userId, $token) {
    //     $hashedToken = password_hash($token, PASSWORD_BCRYPT);
    //     $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
    //     $stmt->bindParam(':token', $hashedToken);
    //     $stmt->bindParam(':id', $userId);
    //     return $stmt->execute();
    // }

    // public function getUserByRememberToken($token) {
    //     $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token IS NOT NULL");
    //     $stmt->execute();
    //     $users = $stmt->fetchAll();
    //     foreach ($users as $user) {
    //         if (password_verify($token, $user['remember_token'])) {
    //             return $user;
    //         }
    //     }
    //     return false;
    // }

    // public function setRememberToken($userId, $token) {
    //     // Lưu token gốc dạng hash SHA256 ổn định
    //     $hashedToken = hash('sha256', $token);

    //     $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
    //     $stmt->bindParam(':token', $hashedToken);
    //     $stmt->bindParam(':id', $userId);
    //     return $stmt->execute();
    // }
    public function setRememberToken($userId, $token) {
    $stmt = $this->db->prepare("UPDATE users SET remember_token = :token WHERE id = :id");
    return $stmt->execute([
        ':token' => $token, // lưu thẳng token chưa hash
        ':id' => $userId
    ]);
}

    public function getUserByRememberToken($token) {
        $hashedToken = hash('sha256', $token);

        $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token = :token LIMIT 1");
        $stmt->bindParam(':token', $hashedToken);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function generateResetToken($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", time() + 3600); // 1 hour expiry
            $stmt = $this->db->prepare("UPDATE users SET reset_token = :token, reset_expiry = :expiry WHERE email = :email");
            $stmt->bindParam(':token', $token);
            $stmt->bindParam(':expiry', $expiry);
            $stmt->bindParam(':email', $email);
            if ($stmt->execute()) {
                $link = "http://localhost/QLBDS/account/reset?token=" . $token;
                mail($email, "Reset Password", "Click here to reset your password: " . $link, "From: no-reply@yourdomain.com");
                return true;
            }
        }
        return false;
    }

    public function clearRememberToken($userId) {
    $stmt = $this->db->prepare("UPDATE users SET remember_token = NULL WHERE id = ?");
    return $stmt->execute([$userId]);
    }

    public function resetPassword($token, $newPassword) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE reset_token = :token AND reset_expiry > NOW()");
        $stmt->bindParam(':token', $token);
        $stmt->execute();
        $user = $stmt->fetch();
        if ($user) {
            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
            $stmt = $this->db->prepare("UPDATE users SET password = :password, reset_token = NULL, reset_expiry = NULL WHERE id = :id");
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':id', $user['id']);
            return $stmt->execute();
        }
        return false;
    }

    public function updatePassword($userId, $hashedPassword) {
    $sql = "UPDATE users SET password = :password WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':password' => $hashedPassword,
        ':id' => $userId
    ]);
}


    public function getAllAdminManager() {
        $stmt = $this->db->prepare("SELECT fullname FROM users WHERE role IN ('admin', 'manager') ORDER BY fullname ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getAllAdmin() {
        $stmt = $this->db->prepare("SELECT fullname FROM users WHERE role = 'admin' ORDER BY fullname ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
?>
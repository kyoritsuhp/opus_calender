<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => '不正なリクエストです']);
    exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'ユーザー名とパスワードを入力してください']);
    exit;
}

try {
    $pdo = getDbConnection();
    
    // 管理者アカウントを確認
    $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    // パスワードを平文で比較
    if ($admin && $password === $admin['password']) {
        // ログイン成功
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        
        echo json_encode(['success' => true, 'message' => 'ログインに成功しました']);
    } else {
        // ログイン失敗
        echo json_encode(['success' => false, 'message' => 'ユーザー名またはパスワードが正しくありません']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました']);
}
?>
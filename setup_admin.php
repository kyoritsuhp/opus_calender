<?php
// 初期管理者アカウントを設定するスクリプト
// ブラウザからアクセスして実行してください

require_once 'config.php';

// 設定したい管理者情報
$username = 'admin';  // ユーザー名
$password = 'admin123';  // パスワード

try {
    $pdo = getDbConnection();
    
    // パスワードをハッシュ化
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // 既存のユーザーをチェック
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        // 既存のユーザーのパスワードを更新
        $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
        $result = $stmt->execute([$hashedPassword, $username]);
        $message = "管理者アカウントのパスワードを更新しました。";
    } else {
        // 新規ユーザーを作成
        $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $result = $stmt->execute([$username, $hashedPassword]);
        $message = "管理者アカウントを作成しました。";
    }
    
    if ($result) {
        echo "<h2>セットアップ完了</h2>";
        echo "<p>{$message}</p>";
        echo "<p>ユーザー名: <strong>{$username}</strong></p>";
        echo "<p>パスワード: <strong>{$password}</strong></p>";
        echo "<p><a href='index.php'>カレンダーアプリへ移動</a></p>";
        echo "<hr>";
        echo "<p style='color: red;'>セキュリティ上の理由から、このファイルは使用後に削除することをお勧めします。</p>";
    } else {
        echo "エラー: アカウントの作成/更新に失敗しました。";
    }
    
} catch (Exception $e) {
    echo "エラー: " . $e->getMessage();
}
?>
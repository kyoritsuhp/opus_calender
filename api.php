<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

try {
    $pdo = getDbConnection();
    
    switch ($action) {
        case 'list':
            // イベント一覧取得
            $stmt = $pdo->query("SELECT * FROM events ORDER BY start_date, start_time");
            $events = $stmt->fetchAll();
            echo json_encode(['success' => true, 'events' => $events]);
            break;
            
        case 'create':
            // 管理者のみ
            if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
                echo json_encode(['success' => false, 'message' => '権限がありません']);
                exit;
            }
            
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $start_date = $_POST['start_date'] ?? '';
            $end_date = $_POST['end_date'] ?? '';
            $start_time = !empty($_POST['start_time']) ? $_POST['start_time'] : null;
            $end_time = !empty($_POST['end_time']) ? $_POST['end_time'] : null;
            $color = $_POST['color'] ?? '#4285f4';
            
            if (empty($title) || empty($start_date) || empty($end_date)) {
                echo json_encode(['success' => false, 'message' => '必須項目を入力してください']);
                exit;
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO events (title, description, start_date, end_date, start_time, end_time, color, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $result = $stmt->execute([
                $title, $description, $start_date, $end_date, 
                $start_time, $end_time, $color, $_SESSION['admin_id']
            ]);
            
            echo json_encode(['success' => $result]);
            break;
            
        case 'update':
            // 管理者のみ
            if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
                echo json_encode(['success' => false, 'message' => '権限がありません']);
                exit;
            }
            
            $id = $_GET['id'] ?? 0;
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $start_date = $_POST['start_date'] ?? '';
            $end_date = $_POST['end_date'] ?? '';
            $start_time = !empty($_POST['start_time']) ? $_POST['start_time'] : null;
            $end_time = !empty($_POST['end_time']) ? $_POST['end_time'] : null;
            $color = $_POST['color'] ?? '#4285f4';
            
            if (empty($id) || empty($title) || empty($start_date) || empty($end_date)) {
                echo json_encode(['success' => false, 'message' => '必須項目を入力してください']);
                exit;
            }
            
            $stmt = $pdo->prepare("
                UPDATE events 
                SET title = ?, description = ?, start_date = ?, end_date = ?, 
                    start_time = ?, end_time = ?, color = ?
                WHERE id = ?
            ");
            
            $result = $stmt->execute([
                $title, $description, $start_date, $end_date, 
                $start_time, $end_time, $color, $id
            ]);
            
            echo json_encode(['success' => $result]);
            break;
            
        case 'updateDate':
            // 管理者のみ（ドラッグ&ドロップ用）
            if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
                echo json_encode(['success' => false, 'message' => '権限がありません']);
                exit;
            }
            
            $id = $_GET['id'] ?? 0;
            $start_date = $_POST['start_date'] ?? '';
            $end_date = $_POST['end_date'] ?? '';
            
            if (empty($id) || empty($start_date) || empty($end_date)) {
                echo json_encode(['success' => false, 'message' => '必須項目が不足しています']);
                exit;
            }
            
            $stmt = $pdo->prepare("
                UPDATE events 
                SET start_date = ?, end_date = ?
                WHERE id = ?
            ");
            
            $result = $stmt->execute([$start_date, $end_date, $id]);
            
            echo json_encode(['success' => $result]);
            break;
            
        case 'delete':
            // 管理者のみ
            if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
                echo json_encode(['success' => false, 'message' => '権限がありません']);
                exit;
            }
            
            $id = $_GET['id'] ?? 0;
            
            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'IDが指定されていません']);
                exit;
            }
            
            $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            echo json_encode(['success' => $result]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => '不正なアクションです']);
            break;
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'エラーが発生しました: ' . $e->getMessage()]);
}
?>
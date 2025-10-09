<?php
require_once 'config.php';

$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$event = null;

if ($event_id > 0) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$event_id]);
        $event = $stmt->fetch();
    } catch (Exception $e) {
        // エラー処理
    }
}

if (!$event) {
    echo "<p>予定が見つかりませんでした。</p>";
    exit;
}
?>
<form onsubmit="saveEvent(event)">
    <input type="hidden" id="eventId" value="<?php echo htmlspecialchars($event['id']); ?>">
    <div class="form-group">
        <label for="eventTitle">タイトル</label>
        <input type="text" id="eventTitle" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
    </div>
    <div class="form-group">
        <label for="eventDescription">説明</label>
        <textarea id="eventDescription" name="description"><?php echo htmlspecialchars($event['description']); ?></textarea>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="startDate">開始日</label>
            <input type="date" id="startDate" name="start_date" value="<?php echo htmlspecialchars($event['start_date']); ?>" required>
        </div>
        <div class="form-group">
            <label for="endDate">終了日</label>
            <input type="date" id="endDate" name="end_date" value="<?php echo htmlspecialchars($event['end_date']); ?>" required>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="startTime">開始時刻（任意）</label>
            <input type="time" id="startTime" name="start_time" value="<?php echo htmlspecialchars($event['start_time'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="endTime">終了時刻（任意）</label>
            <input type="time" id="endTime" name="end_time" value="<?php echo htmlspecialchars($event['end_time'] ?? ''); ?>">
        </div>
    </div>
<div class="form-group">
        <label>色</label>
        <?php
        // 色とラベルを対応させる連想配列
        $colors = [
            '#2980b9' => '医師',
            '#27ae60' => '会議',
            '#d35400' => '委員会',
            '#c0392b' => 'その他'
        ];
        ?>
        <div class="color-picker">
            <?php foreach ($colors as $color => $label): ?>
                <div class="color-option <?php echo ($event['color'] == $color) ? 'selected' : ''; ?>" 
                     style="background: <?php echo $color; ?>;" 
                     data-color="<?php echo $color; ?>"><?php echo htmlspecialchars($label); ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</form>

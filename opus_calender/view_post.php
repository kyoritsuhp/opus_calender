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

// 日本語の曜日を含む日付をフォーマットする関数
function formatJapaneseDate(DateTime $date) {
    $week = ['日', '月', '火', '水', '木', '金', '土'];
    return $date->format('Y年n月j日') . ' (' . $week[$date->format('w')] . ')';
}

// 日付と時刻のフォーマット
$startDate = new DateTime($event['start_date']);
$endDate = new DateTime($event['end_date']);

$period = '';
if ($startDate->format('Y-m-d') === $endDate->format('Y-m-d')) {
    $period = formatJapaneseDate($startDate);
} else {
    $period = formatJapaneseDate($startDate) . ' - ' . formatJapaneseDate($endDate);
}

$time = '';
if (!empty($event['start_time']) && !empty($event['end_time'])) {
    $startTime = new DateTime($event['start_time']);
    $endTime = new DateTime($event['end_time']);
    $time = $startTime->format('H:i') . ' - ' . $endTime->format('H:i');
} elseif (!empty($event['start_time'])) {
    $startTime = new DateTime($event['start_time']);
    $time = $startTime->format('H:i') . ' 開始';
}

?>
<div class="view-event-details">
    <style>
        .view-event-details {
            padding: 10px;
        }
        .view-event-details h3 {
            font-size: 22px;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 3px solid <?php echo htmlspecialchars($event['color']); ?>;
            color: var(--font-color);
            line-height: 1.4;
        }
        .view-event-details .detail-item {
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 15px;
            color: #555;
            display: flex;
            align-items: flex-start;
        }
        .view-event-details .detail-item strong {
            font-weight: 600;
            margin-right: 10px;
            color: var(--font-color);
            min-width: 60px;
            display: inline-block;
        }
        .view-event-details .description {
            background-color: #f9fafb;
            border-left: 4px solid var(--border-color);
            padding: 15px;
            border-radius: 4px;
            white-space: pre-wrap; /* 改行を反映させる */
            word-wrap: break-word; /* 長い単語を折り返す */
        }
    </style>
    
    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
    
    <div class="detail-item">
        <strong>期間:</strong>
        <span><?php echo $period; ?></span>
    </div>
    
    <?php if (!empty($time)): ?>
    <div class="detail-item">
        <strong>時間:</strong>
        <span><?php echo $time; ?></span>
    </div>
    <?php endif; ?>
    
    <?php if (!empty($event['description'])): ?>
    <div class="detail-item">
        <strong>詳細:</strong>
        <div class="description">
            <?php echo nl2br(htmlspecialchars($event['description'])); ?>
        </div>
    </div>
    <?php endif; ?>
</div>

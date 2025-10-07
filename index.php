<?php
session_start();
require_once 'config.php';

// 現在の年月を取得（URLパラメータがあれば使用）
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
$month = isset($_GET['month']) ? intval($_GET['month']) : date('n');

// 月の調整
if ($month > 12) {
    $month = 1;
    $year++;
} elseif ($month < 1) {
    $month = 12;
    $year--;
}

// カレンダーに必要な情報を計算
$firstDay = mktime(0, 0, 0, $month, 1, $year);
$daysInMonth = date('t', $firstDay);
$dayOfWeek = date('w', $firstDay);
$monthName = date('F', $firstDay);

// 前月と次月の計算
$prevMonth = $month - 1;
$prevYear = $year;
$nextMonth = $month + 1;
$nextYear = $year;

if ($prevMonth < 1) {
    $prevMonth = 12;
    $prevYear--;
}
if ($nextMonth > 12) {
    $nextMonth = 1;
    $nextYear++;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>モダンカレンダーアプリ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-controls {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .month-year-display {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            min-width: 200px;
            text-align: center;
        }

        .nav-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            font-size: 18px;
        }

        .nav-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .today-btn {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .today-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        }

        .login-btn {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
        }

        .calendar-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .calendar {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px;
        }

        .calendar th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: 600;
            border-radius: 10px;
        }

        .calendar td {
            background: #f8f9fa;
            height: 120px;
            vertical-align: top;
            padding: 10px;
            border-radius: 10px;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .calendar td:hover {
            background: #e9ecef;
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .day-number {
            font-weight: 600;
            color: #495057;
            margin-bottom: 5px;
        }

        .today {
            background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%) !important;
        }

        .today .day-number {
            color: #2d3436;
            font-weight: 700;
        }

        .other-month {
            background: #fff !important;
            opacity: 0.5;
        }

        .event {
            background: linear-gradient(135deg, #4285f4 0%, #1a73e8 100%);
            color: white;
            padding: 2px 6px;
            border-radius: 5px;
            margin: 2px 0;
            font-size: 12px;
            cursor: move;
            transition: all 0.3s ease;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .event:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(66, 133, 244, 0.3);
        }

        .event.dragging {
            opacity: 0.5;
        }

        /* モーダルスタイル */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            color: #333;
            font-size: 24px;
        }

        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #000;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #495057;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .color-picker {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .color-option {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .color-option:hover {
            transform: scale(1.1);
        }

        .color-option.selected {
            border-color: #333;
            box-shadow: 0 0 0 3px rgba(0,0,0,0.1);
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            flex: 1;
            padding: 12px 24px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e9ecef;
            color: #495057;
        }

        .btn-secondary:hover {
            background: #dee2e6;
        }

        .btn-danger {
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        }

        .logout-btn {
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #495057;
        }

        @media (max-width: 768px) {
            .calendar {
                border-spacing: 5px;
            }
            
            .calendar td {
                height: 80px;
                padding: 5px;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav-controls {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="nav-controls">
                <button class="nav-btn" onclick="changeMonth(<?php echo $prevYear; ?>, <?php echo $prevMonth; ?>)">◀</button>
                <div class="month-year-display"><?php echo $monthName . ' ' . $year; ?></div>
                <button class="nav-btn" onclick="changeMonth(<?php echo $nextYear; ?>, <?php echo $nextMonth; ?>)">▶</button>
                <button class="today-btn" onclick="goToToday()">今日</button>
            </div>
            <div>
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
                    <div class="user-info">
                        <span>管理者: <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                        <button class="logout-btn" onclick="logout()">ログアウト</button>
                    </div>
                <?php else: ?>
                    <button class="login-btn" onclick="showLoginModal()">管理者ログイン</button>
                <?php endif; ?>
            </div>
        </div>

        <div class="calendar-container">
            <table class="calendar">
                <thead>
                    <tr>
                        <th>日</th>
                        <th>月</th>
                        <th>火</th>
                        <th>水</th>
                        <th>木</th>
                        <th>金</th>
                        <th>土</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $currentDay = 1;
                    $today = date('Y-m-d');
                    
                    // 前月の日付を表示
                    $prevMonthDays = date('t', mktime(0, 0, 0, $prevMonth, 1, $prevYear));
                    $startPrevDays = $prevMonthDays - $dayOfWeek + 1;
                    
                    for ($week = 0; $week < 6; $week++) {
                        echo '<tr>';
                        
                        for ($day = 0; $day < 7; $day++) {
                            $cellDate = '';
                            $cellClass = '';
                            $cellDay = '';
                            
                            if ($week == 0 && $day < $dayOfWeek) {
                                // 前月の日付
                                $cellDay = $startPrevDays + $day;
                                $cellDate = sprintf('%04d-%02d-%02d', $prevYear, $prevMonth, $cellDay);
                                $cellClass = 'other-month';
                            } elseif ($currentDay <= $daysInMonth) {
                                // 当月の日付
                                $cellDay = $currentDay;
                                $cellDate = sprintf('%04d-%02d-%02d', $year, $month, $cellDay);
                                if ($cellDate == $today) {
                                    $cellClass = 'today';
                                }
                                $currentDay++;
                            } else {
                                // 次月の日付
                                $cellDay = $currentDay - $daysInMonth;
                                $cellDate = sprintf('%04d-%02d-%02d', $nextYear, $nextMonth, $cellDay);
                                $cellClass = 'other-month';
                                $currentDay++;
                            }
                            
                            $isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
                            $onclick = $isAdmin ? "onclick=\"showEventModal('$cellDate')\"" : "";
                            
                            echo "<td class=\"$cellClass\" data-date=\"$cellDate\" $onclick>";
                            echo "<div class=\"day-number\">$cellDay</div>";
                            echo "<div class=\"events\" id=\"events-$cellDate\"></div>";
                            echo '</td>';
                        }
                        
                        echo '</tr>';
                        
                        if ($currentDay > $daysInMonth) {
                            break;
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ログインモーダル -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>管理者ログイン</h2>
                <span class="close" onclick="closeLoginModal()">&times;</span>
            </div>
            <form onsubmit="login(event)">
                <div class="form-group">
                    <label for="username">ユーザー名</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">パスワード</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">ログイン</button>
                    <button type="button" class="btn btn-secondary" onclick="closeLoginModal()">キャンセル</button>
                </div>
            </form>
        </div>
    </div>

    <!-- イベント追加/編集モーダル -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">予定を追加</h2>
                <span class="close" onclick="closeEventModal()">&times;</span>
            </div>
            <form onsubmit="saveEvent(event)">
                <input type="hidden" id="eventId" value="">
                <div class="form-group">
                    <label for="eventTitle">タイトル</label>
                    <input type="text" id="eventTitle" name="title" required>
                </div>
                <div class="form-group">
                    <label for="eventDescription">説明</label>
                    <textarea id="eventDescription" name="description"></textarea>
                </div>
                <div class="form-group">
                    <label for="startDate">開始日</label>
                    <input type="date" id="startDate" name="start_date" required>
                </div>
                <div class="form-group">
                    <label for="endDate">終了日</label>
                    <input type="date" id="endDate" name="end_date" required>
                </div>
                <div class="form-group">
                    <label for="startTime">開始時刻（任意）</label>
                    <input type="time" id="startTime" name="start_time">
                </div>
                <div class="form-group">
                    <label for="endTime">終了時刻（任意）</label>
                    <input type="time" id="endTime" name="end_time">
                </div>
                <div class="form-group">
                    <label>色</label>
                    <div class="color-picker">
                        <div class="color-option selected" style="background: #4285f4;" data-color="#4285f4"></div>
                        <div class="color-option" style="background: #34a853;" data-color="#34a853"></div>
                        <div class="color-option" style="background: #fbbc04;" data-color="#fbbc04"></div>
                        <div class="color-option" style="background: #ea4335;" data-color="#ea4335"></div>
                        <div class="color-option" style="background: #9c27b0;" data-color="#9c27b0"></div>
                        <div class="color-option" style="background: #ff6f00;" data-color="#ff6f00"></div>
                    </div>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">保存</button>
                    <button type="button" class="btn btn-secondary" onclick="closeEventModal()">キャンセル</button>
                    <button type="button" class="btn btn-danger" id="deleteBtn" style="display: none;" onclick="deleteEvent()">削除</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedColor = '#4285f4';
        let draggedEvent = null;
        let events = [];

        // ページ読み込み時にイベントを取得
        document.addEventListener('DOMContentLoaded', function() {
            loadEvents();
            setupColorPicker();
            setupDragAndDrop();
        });

        function changeMonth(year, month) {
            window.location.href = `?year=${year}&month=${month}`;
        }

        function goToToday() {
            window.location.href = '/';
        }

        function showLoginModal() {
            document.getElementById('loginModal').style.display = 'block';
        }

        function closeLoginModal() {
            document.getElementById('loginModal').style.display = 'none';
        }

        function showEventModal(date, eventId = null) {
            const modal = document.getElementById('eventModal');
            const modalTitle = document.getElementById('modalTitle');
            const deleteBtn = document.getElementById('deleteBtn');
            
            if (eventId) {
                modalTitle.textContent = '予定を編集';
                deleteBtn.style.display = 'block';
                loadEventDetails(eventId);
            } else {
                modalTitle.textContent = '予定を追加';
                deleteBtn.style.display = 'none';
                document.getElementById('eventId').value = '';
                document.getElementById('eventTitle').value = '';
                document.getElementById('eventDescription').value = '';
                document.getElementById('startDate').value = date;
                document.getElementById('endDate').value = date;
                document.getElementById('startTime').value = '';
                document.getElementById('endTime').value = '';
            }
            
            modal.style.display = 'block';
        }

        function closeEventModal() {
            document.getElementById('eventModal').style.display = 'none';
        }

        function setupColorPicker() {
            const colorOptions = document.querySelectorAll('.color-option');
            colorOptions.forEach(option => {
                option.addEventListener('click', function() {
                    colorOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedColor = this.dataset.color;
                });
            });
        }

        function login(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            
            fetch('auth.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert(data.message || 'ログインに失敗しました');
                }
            })
            .catch(error => {
                alert('エラーが発生しました');
                console.error(error);
            });
        }

        function logout() {
            fetch('logout.php')
            .then(() => {
                window.location.reload();
            });
        }

        function saveEvent(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('color', selectedColor);
            
            const eventId = document.getElementById('eventId').value;
            const url = eventId ? `api.php?action=update&id=${eventId}` : 'api.php?action=create';
            
            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeEventModal();
                    loadEvents();
                } else {
                    alert(data.message || '保存に失敗しました');
                }
            })
            .catch(error => {
                alert('エラーが発生しました');
                console.error(error);
            });
        }

        function deleteEvent() {
            if (!confirm('この予定を削除してもよろしいですか？')) {
                return;
            }
            
            const eventId = document.getElementById('eventId').value;
            
            fetch(`api.php?action=delete&id=${eventId}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    closeEventModal();
                    loadEvents();
                } else {
                    alert(data.message || '削除に失敗しました');
                }
            })
            .catch(error => {
                alert('エラーが発生しました');
                console.error(error);
            });
        }

        function loadEvents() {
            fetch('api.php?action=list')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    events = data.events;
                    displayEvents();
                }
            })
            .catch(error => {
                console.error('イベントの読み込みに失敗しました:', error);
            });
        }

        function loadEventDetails(eventId) {
            const event = events.find(e => e.id == eventId);
            if (event) {
                document.getElementById('eventId').value = event.id;
                document.getElementById('eventTitle').value = event.title;
                document.getElementById('eventDescription').value = event.description || '';
                document.getElementById('startDate').value = event.start_date;
                document.getElementById('endDate').value = event.end_date;
                document.getElementById('startTime').value = event.start_time || '';
                document.getElementById('endTime').value = event.end_time || '';
                
                // 色を選択
                document.querySelectorAll('.color-option').forEach(opt => {
                    opt.classList.remove('selected');
                    if (opt.dataset.color === event.color) {
                        opt.classList.add('selected');
                        selectedColor = event.color;
                    }
                });
            }
        }

        function displayEvents() {
            // すべてのイベントコンテナをクリア
            document.querySelectorAll('.events').forEach(container => {
                container.innerHTML = '';
            });
            
            // イベントを表示
            events.forEach(event => {
                const startDate = new Date(event.start_date);
                const endDate = new Date(event.end_date);
                
                for (let d = new Date(startDate); d <= endDate; d.setDate(d.getDate() + 1)) {
                    const dateStr = d.toISOString().split('T')[0];
                    const container = document.getElementById(`events-${dateStr}`);
                    
                    if (container) {
                        const eventEl = document.createElement('div');
                        eventEl.className = 'event';
                        eventEl.style.background = `linear-gradient(135deg, ${event.color} 0%, ${event.color}dd 100%)`;
                        eventEl.textContent = event.title;
                        eventEl.dataset.eventId = event.id;
                        eventEl.draggable = <?php echo isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] ? 'true' : 'false'; ?>;
                        
                        <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
                        eventEl.onclick = function(e) {
                            e.stopPropagation();
                            showEventModal(dateStr, event.id);
                        };
                        <?php endif; ?>
                        
                        container.appendChild(eventEl);
                    }
                }
            });
        }

        function setupDragAndDrop() {
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
            // ドラッグ開始
            document.addEventListener('dragstart', function(e) {
                if (e.target.classList.contains('event')) {
                    draggedEvent = e.target;
                    e.target.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/html', e.target.innerHTML);
                }
            });

            // ドラッグ終了
            document.addEventListener('dragend', function(e) {
                if (e.target.classList.contains('event')) {
                    e.target.classList.remove('dragging');
                }
            });

            // ドラッグオーバー
            document.addEventListener('dragover', function(e) {
                if (e.target.tagName === 'TD' || e.target.closest('td')) {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                }
            });

            // ドロップ
            document.addEventListener('drop', function(e) {
                const td = e.target.tagName === 'TD' ? e.target : e.target.closest('td');
                
                if (td && draggedEvent) {
                    e.preventDefault();
                    const newDate = td.dataset.date;
                    const eventId = draggedEvent.dataset.eventId;
                    
                    // イベントの日付を更新
                    updateEventDate(eventId, newDate);
                }
            });
            <?php endif; ?>
        }

        function updateEventDate(eventId, newDate) {
            const event = events.find(e => e.id == eventId);
            if (!event) return;
            
            // 期間を保持して新しい日付に移動
            const originalStart = new Date(event.start_date);
            const originalEnd = new Date(event.end_date);
            const daysDiff = Math.floor((originalEnd - originalStart) / (1000 * 60 * 60 * 24));
            
            const newStart = new Date(newDate);
            const newEnd = new Date(newDate);
            newEnd.setDate(newEnd.getDate() + daysDiff);
            
            const formData = new FormData();
            formData.append('start_date', newStart.toISOString().split('T')[0]);
            formData.append('end_date', newEnd.toISOString().split('T')[0]);
            
            fetch(`api.php?action=updateDate&id=${eventId}`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadEvents();
                } else {
                    alert('移動に失敗しました');
                }
            })
            .catch(error => {
                alert('エラーが発生しました');
                console.error(error);
            });
        }

        // モーダルの外側クリックで閉じる
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
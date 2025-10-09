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
$monthName = date('n', $firstDay);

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

// 管理者かどうかを判定
$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>モダンカレンダーアプリ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="controls-group">
                <button class="nav-btn" onclick="changeMonth(<?php echo $prevYear; ?>, <?php echo $prevMonth; ?>)">◀</button>
                <div class="month-year-display"><?php echo $year . '年 ' . $monthName . '月'; ?></div>
                <button class="nav-btn" onclick="changeMonth(<?php echo $nextYear; ?>, <?php echo $nextMonth; ?>)">▶</button>
                <button class="today-btn" onclick="goToToday()">今日</button>
            </div>

			<div class="controls-group color-filter">
                <span class="filter-title">フィルター:</span>
                <div class="filter-color-box all active" onclick="filterEvents('all')">全て</div>
                <div class="filter-color-box" style="background: #2980b9;" data-color="#2980b9" onclick="filterEvents('#2980b9')">医師</div>
                <div class="filter-color-box" style="background: #27ae60;" data-color="#27ae60" onclick="filterEvents('#27ae60')">会議室</div>
                <div class="filter-color-box" style="background: #d35400;" data-color="#d35400" onclick="filterEvents('#d35400')">委員会</div>
                <div class="filter-color-box" style="background: #c0392b;" data-color="#c0392b" onclick="filterEvents('#c0392b')">その他</div>
            </div>

            <div class="controls-group">
                <?php if ($isAdmin): ?>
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
                    <tr><th>日</th><th>月</th><th>火</th><th>水</th><th>木</th><th>金</th><th>土</th></tr>
                </thead>
                <tbody>
                    <?php
                    $currentDay = 1;
                    $today = date('Y-m-d');
                    $prevMonthDays = date('t', mktime(0, 0, 0, $prevMonth, 1, $prevYear));
                    $startPrevDays = $prevMonthDays - $dayOfWeek + 1;
                    
                    for ($week = 0; $week < 6; $week++) {
                        echo '<tr>';
                        for ($day = 0; $day < 7; $day++) {
                            // Reset variables for each cell
                            $cellDate = '';
                            $cellDay = '';
                            $classes = []; // Use an array for CSS classes

                            if ($week == 0 && $day < $dayOfWeek) {
                                // Previous month's days
                                $cellDay = $startPrevDays + $day;
                                $cellDate = sprintf('%04d-%02d-%02d', $prevYear, $prevMonth, $cellDay);
                                $classes[] = 'other-month';
                            } elseif ($currentDay <= $daysInMonth) {
                                // Current month's days
                                $cellDay = $currentDay;
                                $cellDate = sprintf('%04d-%02d-%02d', $year, $month, $cellDay);
                                if ($cellDate == $today) {
                                    $classes[] = 'today';
                                }
                                $currentDay++;
                            } else {
                                // Next month's days
                                $cellDay = $currentDay - $daysInMonth;
                                $cellDate = sprintf('%04d-%02d-%02d', $nextYear, $nextMonth, $cellDay);
                                $classes[] = 'other-month';
                                $currentDay++;
                            }

                            // Add sunday class for the first column (day index 0)
                            if ($day == 0) {
                                $classes[] = 'sunday';
                            }

                            $cellClass = implode(' ', $classes);
                            $onclick = $isAdmin ? "onclick=\"showEventModal('$cellDate')\"" : "";

                            echo "<td class=\"$cellClass\" data-date=\"$cellDate\" $onclick>";
                            echo "<div class=\"day-number\">$cellDay</div>";
                            echo "<div class=\"events\" id=\"events-$cellDate\"></div>";
                            echo '</td>';
                        }
                        echo '</tr>';
                        if ($currentDay > $daysInMonth && $day == 6) { break; }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ログインモーダル -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2>管理者ログイン</h2></div>
            <div class="modal-body">
                <form onsubmit="login(event)">
                    <div class="form-group">
                        <label for="username">ユーザー名</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">パスワード</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <div class="btn-group" style="display:flex; justify-content:flex-end; gap:10px;">
                         <button type="button" class="btn btn-secondary" onclick="closeLoginModal()">キャンセル</button>
                         <button type="submit" class="btn btn-primary">ログイン</button>
                    </div>
                </form>
            </div>
             <span class="close" onclick="closeLoginModal()">&times;</span>
        </div>
    </div>

    <!-- イベント表示/編集モーダル -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="modalTitle"></h2></div>
            <div class="modal-body">
                <!-- フォームや詳細内容はJavaScriptによってここに読み込まれます -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="deleteBtn" style="display: none; margin-right: auto;" onclick="deleteEvent()">削除</button>
                <button type="button" class="btn btn-secondary" onclick="closeEventModal()">キャンセル</button>
                <button type="button" class="btn btn-primary" onclick="submitModalForm()">保存</button>
            </div>
             <span class="close" onclick="closeEventModal()">&times;</span>
        </div>
    </div>

    <script>
        const isAdmin = <?php echo json_encode($isAdmin); ?>;
        let selectedColor = '#2980b9';
        let draggedEvent = null;
        let events = [];
        let currentFilter = 'all'; 

        document.addEventListener('DOMContentLoaded', function() {
            loadEvents();
            setupDragAndDrop();
        });

        function changeMonth(year, month) { window.location.href = `?year=${year}&month=${month}`; }
        function goToToday() { window.location.href = './'; }
        function showLoginModal() { document.getElementById('loginModal').style.display = 'block'; }
        function closeLoginModal() { document.getElementById('loginModal').style.display = 'none'; }
        
        function showEventModal(date, eventId = null, isReadOnly = false) {
            const modal = document.getElementById('eventModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = modal.querySelector('.modal-body');
            const deleteBtn = document.getElementById('deleteBtn');
            const saveBtn = modal.querySelector('.modal-footer .btn-primary');
            const cancelBtn = modal.querySelector('.modal-footer .btn-secondary');

            let url;
            if (eventId) { // 既存のイベントをクリックした場合
                if (isReadOnly) {
                    url = `view_post.php?id=${eventId}`;
                    modalTitle.textContent = '予定の詳細';
                } else {
                    url = `edit_post.php?id=${eventId}`;
                    modalTitle.textContent = '予定を編集';
                }
            } else { // 日付セルをクリックした場合 (新規作成)
                url = `new_post.php?date=${date}`;
                modalTitle.textContent = '予定を追加';
            }

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.text();
                })
                .then(html => {
                    modalBody.innerHTML = html;
                    
                    // ボタンの表示/非表示を制御
                    if (isReadOnly) {
                        deleteBtn.style.display = 'none';
                        saveBtn.style.display = 'none';
                        cancelBtn.textContent = '閉じる';
                    } else {
                        saveBtn.style.display = 'inline-block';
                        cancelBtn.textContent = 'キャンセル';
                        if (eventId) { // 編集モード
                            deleteBtn.style.display = 'inline-block';
                            const selectedOption = modalBody.querySelector('.color-option.selected');
                            if (selectedOption) selectedColor = selectedOption.dataset.color;
                        } else { // 新規作成モード
                            deleteBtn.style.display = 'none';
                            selectedColor = modalBody.querySelector('.color-option').dataset.color;
                        }
                        setupColorPicker();
                    }

                    modal.style.display = 'block';
                })
                .catch(error => {
                    console.error('Error loading modal content:', error);
                    alert('フォームの読み込みに失敗しました。');
                });
        }
        
        function submitModalForm() {
            const form = document.querySelector('#eventModal .modal-body form');
            if (form) {
                // `saveEvent`を直接呼び出す代わりにフォームをサブミットする
                form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
            }
        }

        function closeEventModal() { document.getElementById('eventModal').style.display = 'none'; }

        function setupColorPicker() {
            const colorOptions = document.querySelectorAll('#eventModal .color-option');
            colorOptions.forEach(option => {
                option.addEventListener('click', function() {
                    colorOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    selectedColor = this.dataset.color;
                });
            });
        }
        
        function filterEvents(color) {
            currentFilter = color;
            document.querySelectorAll('.filter-color-box').forEach(box => {
                if ((box.dataset.color === color) || (color === 'all' && box.classList.contains('all'))) {
                    box.classList.add('active');
                } else {
                    box.classList.remove('active');
                }
            });
            displayEvents();
        }

        function login(e) {
            e.preventDefault();
            fetch('auth.php', { method: 'POST', body: new FormData(e.target) })
            .then(response => response.json())
            .then(data => {
                if (data.success) { window.location.reload(); } 
                else { alert(data.message || 'ログインに失敗しました'); }
            }).catch(error => { alert('エラーが発生しました'); console.error(error); });
        }

        function logout() { fetch('logout.php').then(() => { window.location.reload(); }); }

        function saveEvent(e) {
            e.preventDefault();
            const formData = new FormData(e.target);
            formData.append('color', selectedColor);
            const eventId = e.target.querySelector('#eventId').value;
            const url = eventId ? `api.php?action=update&id=${eventId}` : 'api.php?action=create';
            
            fetch(url, { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.success) { closeEventModal(); loadEvents(); } 
                else { alert(data.message || '保存に失敗しました'); }
            }).catch(error => { alert('エラーが発生しました'); console.error(error); });
        }

        function deleteEvent() {
            if (!confirm('この予定を削除してもよろしいですか？')) return;
            const eventId = document.getElementById('eventId').value;
            fetch(`api.php?action=delete&id=${eventId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) { closeEventModal(); loadEvents(); }
                else { alert(data.message || '削除に失敗しました'); }
            }).catch(error => { alert('エラーが発生しました'); console.error(error); });
        }

        function loadEvents() {
            fetch('api.php?action=list')
            .then(response => response.json())
            .then(data => {
                if (data.success) { events = data.events; displayEvents(); }
            }).catch(error => { console.error('イベントの読み込みに失敗しました:', error); });
        }

        function displayEvents() {
            document.querySelectorAll('.events').forEach(c => { c.innerHTML = ''; });
            
            const filteredEvents = (currentFilter === 'all')
                ? events
                : events.filter(event => event.color === currentFilter);

            filteredEvents.sort((a, b) => new Date(a.start_date) - new Date(b.start_date));

            const calendarRows = Array.from(document.querySelectorAll('.calendar tbody tr'));
            const weekSlots = Array.from({ length: calendarRows.length }, () => []);

            filteredEvents.forEach(event => {
                const startDate = new Date(event.start_date + 'T00:00:00');
                const endDate = new Date(event.end_date + 'T00:00:00');

                calendarRows.forEach((row, weekIndex) => {
                    const firstDayOfRow = new Date(row.querySelector('td').dataset.date + 'T00:00:00');
                    const lastDayOfRow = new Date(row.querySelector('td:last-child').dataset.date + 'T00:00:00');

                    if (startDate > lastDayOfRow || endDate < firstDayOfRow) return;

                    let eventStartInWeek = new Date(Math.max(startDate, firstDayOfRow));
                    let eventEndInWeek = new Date(Math.min(endDate, lastDayOfRow));
                    
                    let startCol = eventStartInWeek.getDay();
                    let endCol = eventEndInWeek.getDay();
                    let span = endCol - startCol + 1;

                    let slot = 0;
                    while (true) {
                        let isOccupied = false;
                        for (let i = startCol; i <= endCol; i++) {
                            if (weekSlots[weekIndex][i] && weekSlots[weekIndex][i].includes(slot)) {
                                isOccupied = true;
                                break;
                            }
                        }
                        if (!isOccupied) break;
                        slot++;
                    }

                    for (let i = startCol; i <= endCol; i++) {
                        if (!weekSlots[weekIndex][i]) weekSlots[weekIndex][i] = [];
                        weekSlots[weekIndex][i].push(slot);
                    }
                    
                    const startCell = row.children[startCol];
                    if (!startCell) return; // セルが存在しない場合はスキップ
                    const eventsContainer = startCell.querySelector('.events');

                    const eventEl = document.createElement('div');
                    eventEl.className = 'event';
                    eventEl.style.background = event.color;
                    eventEl.textContent = event.title;
                    eventEl.dataset.eventId = event.id;
                    eventEl.style.top = (slot * 28) + 'px';
                    eventEl.style.left = '2px';
                    eventEl.style.width = `calc(${span * 100}% + ${(span - 1) * 12}px - 4px)`;

                    if (event.start_date === startCell.dataset.date) {
                        eventEl.classList.add('event-start');
                    }
                    if (event.end_date === row.children[endCol].dataset.date) {
                         eventEl.classList.add('event-end');
                    }
                     if (event.start_date === event.end_date) {
                        eventEl.classList.add('event-single-day');
                    }

                    eventEl.draggable = isAdmin;
                    // ログイン状態に関わらずクリックイベントを設定
                    eventEl.onclick = function(e) {
                        e.stopPropagation();
                        // 管理者でない場合は読み取り専用(isReadOnly=true)でモーダルを開く
                        showEventModal(startCell.dataset.date, event.id, !isAdmin);
                    };
                    
                    eventsContainer.appendChild(eventEl);
                });
            });
        }

        function setupDragAndDrop() {
            if (isAdmin) {
                document.addEventListener('dragstart', (e) => {
                    if (e.target.classList.contains('event')) {
                        draggedEvent = e.target;
                        e.target.classList.add('dragging');
                    }
                });
                document.addEventListener('dragend', (e) => { 
                    if (draggedEvent) {
                        draggedEvent.classList.remove('dragging');
                        draggedEvent = null;
                    }
                });
                document.addEventListener('dragover', (e) => { if (e.target.closest('td')) { e.preventDefault(); } });
                document.addEventListener('drop', (e) => {
                    e.preventDefault();
                    const td = e.target.closest('td');
                    if (td && draggedEvent) {
                        updateEventDate(draggedEvent.dataset.eventId, td.dataset.date);
                    }
                });
            }
        }

        function updateEventDate(eventId, newDateStr) {
            const event = events.find(e => e.id == eventId);
            if (!event) return;

            const formatDate = (date) => {
                const y = date.getFullYear();
                const m = String(date.getMonth() + 1).padStart(2, '0');
                const d = String(date.getDate()).padStart(2, '0');
                return `${y}-${m}-${d}`;
            };
            
            const originalStart = new Date(event.start_date + 'T00:00:00');
            const originalEnd = new Date(event.end_date + 'T00:00:00');
            const diff = originalEnd.getTime() - originalStart.getTime();
            
            const newStart = new Date(newDateStr + 'T00:00:00');
            const newEnd = new Date(newStart.getTime() + diff);
            
            const formData = new FormData();
            formData.append('start_date', formatDate(newStart));
            formData.append('end_date', formatDate(newEnd));
            
            fetch(`api.php?action=updateDate&id=${eventId}`, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) { 
                    loadEvents(); 
                } else { 
                    alert('移動に失敗しました'); 
                }
            }).catch(error => { 
                alert('エラーが発生しました'); 
                console.error(error); 
            });
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                 closeLoginModal();
                 closeEventModal();
            }
        }
    </script>
</body>
</html>


<?php
// URLパラメータから日付を取得し、なければ今日の日付を設定
$date = isset($_GET['date']) ? htmlspecialchars($_GET['date']) : date('Y-m-d');
?>
<form onsubmit="saveEvent(event)">
    <input type="hidden" id="eventId" value="">
    <div class="form-group"><label for="eventTitle">タイトル</label><input type="text" id="eventTitle" name="title" required></div>
    <div class="form-group"><label for="eventDescription">説明</label><textarea id="eventDescription" name="description"></textarea></div>
    <div class="form-row">
        <div class="form-group"><label for="startDate">開始日</label><input type="date" id="startDate" name="start_date" value="<?php echo $date; ?>" required></div>
        <div class="form-group"><label for="endDate">終了日</label><input type="date" id="endDate" name="end_date" value="<?php echo $date; ?>" required></div>
    </div>
    <div class="form-row">
        <div class="form-group"><label for="startTime">開始時刻（任意）</label><input type="time" id="startTime" name="start_time"></div>
        <div class="form-group"><label for="endTime">終了時刻（任意）</label><input type="time" id="endTime" name="end_time"></div>
    </div>
<div class="form-group">
    <label>色 <span class="color-select-warning">※登録スケールを選択して下さい</span></label>
    <div class="color-picker">
        <div class="color-option" style="background: #2980b9;" data-color="#2980b9">医師</div>
        <div class="color-option" style="background: #27ae60;" data-color="#27ae60">会議</div>
        <div class="color-option" style="background: #d35400;" data-color="#d35400">委員会</div>
        <div class="color-option" style="background: #c0392b;" data-color="#c0392b">その他</div>
    </div>
</div>
</form>

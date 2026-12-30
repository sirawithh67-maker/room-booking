<?php
$title = match ($action) {
    'add' => 'เพิ่ม' . $config['title'],
    'edit' => 'แก้ไข' . $config['title'],
    'delete' => 'ลบ' . $config['title'],
    default => $config['plural'],
};
$hasRoom = $entity === 'rooms' || count($rooms) > 0;
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($title) ?> · ระบบจองห้อง</title>
    <link rel="stylesheet" href="/styles.css">
    <script src="/list-search.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="/">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <rect x="4" y="6" width="16" height="14" rx="2"/><path d="M4 11h16M8 4v4m8-4v4m-8 7h3m2 0h3"/>
                </svg>
            </span>
            ระบบจองห้อง
        </a>
        <nav aria-label="เมนูหลัก">
            <a href="<?= escape(pageUrl('rooms')) ?>" <?= $entity === 'rooms' ? 'aria-current="page"' : '' ?>>ห้อง</a>
            <a href="<?= escape(pageUrl('bookings')) ?>" <?= $entity === 'bookings' ? 'aria-current="page"' : '' ?>>รายการจอง</a>
        </nav>
    </div>
</header>

<main class="wrap">
    <?php if ($action !== 'list'): ?>
        <a class="back-link" href="<?= escape(pageUrl($entity)) ?>">← <?= escape($config['plural']) ?></a>
    <?php endif ?>

    <div class="page-heading<?= $action === 'list' ? ' page-heading--list' : '' ?>">
        <div>
            <?php if ($action === 'list'): ?>
                <p class="course">DIT312 · 6701060</p>
            <?php endif ?>
            <h1><?= escape($title) ?></h1>
        </div>
        <?php if ($action === 'list'): ?>
            <a class="button primary" href="<?= escape(pageUrl($entity, 'add')) ?>">+ เพิ่ม<?= escape($config['title']) ?></a>
        <?php endif ?>
    </div>

    <?php if ($message !== ''): ?>
        <p class="notice" role="status"><?= escape($message) ?></p>
    <?php endif ?>

    <?php if ($action === 'list'): ?>
        <?php
        $isRooms = $entity === 'rooms';
        $secondaryTotal = $isRooms
            ? array_sum(array_column($rows, 'capacity'))
            : count(array_unique(array_column($rows, 'room_id')));
        ?>
        <dl class="list-summary">
            <div>
                <dt><?= $isRooms ? 'ห้องทั้งหมด' : 'รายการจองทั้งหมด' ?></dt>
                <dd><?= number_format(count($rows)) ?></dd>
            </div>
            <div>
                <dt><?= $isRooms ? 'ที่นั่งรวมทุกห้อง' : 'ห้องที่มีรายการจอง' ?></dt>
                <dd><?= number_format($secondaryTotal) ?></dd>
            </div>
        </dl>
        <section class="panel" aria-labelledby="list-title">
            <div class="list-toolbar">
                <h2 id="list-title"><?= $isRooms ? 'รายละเอียดห้อง' : 'รายละเอียดการจอง' ?></h2>
                <?php if ($rows): ?>
                    <label class="visually-hidden" for="list-search">ค้นหาข้อมูลในตาราง</label>
                    <input type="search" id="list-search" maxlength="150" autocomplete="off"
                           placeholder="<?= $isRooms ? 'ค้นหาชื่อห้องหรือสถานที่' : 'ค้นหาห้อง ผู้จอง หรือวัตถุประสงค์' ?>">
                    <p class="visually-hidden" id="filter-announcement" role="status"></p>
                <?php endif ?>
            </div>
            <?php if (!$rows): ?>
                <p class="empty">ยังไม่มีข้อมูล</p>
            <?php else: ?>
                <div class="table-scroll" tabindex="0" aria-label="<?= escape($title) ?>">
                <table id="record-table">
                    <thead>
                    <tr>
                        <?php foreach ($fields as [$label]): ?>
                            <th scope="col"><?= escape($label) ?></th>
                        <?php endforeach ?>
                        <th scope="col">จัดการ</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <?php foreach ($fields as $key => [, $type]): ?>
                                <?php
                                $value = match ($type) {
                                    'select' => $row['room_name'],
                                    'datetime-local' => displayTime($row[$key]),
                                    default => $row[$key],
                                };
                                ?>
                                <td><?= escape($value) ?></td>
                            <?php endforeach ?>
                            <td class="actions">
                                <a href="<?= escape(pageUrl($entity, 'edit', (int) $row['id'])) ?>">แก้ไข</a>
                                <a class="danger-link" href="<?= escape(pageUrl($entity, 'delete', (int) $row['id'])) ?>">ลบ</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
                </div>
                <p id="no-search-results" class="empty" hidden>ไม่พบรายการที่ตรงกับคำค้น</p>
            <?php endif ?>
        </section>
    <?php elseif ($action === 'delete'): ?>
        <section class="panel form-panel">
            <p>ยืนยันการลบ <strong><?= escape($record['name'] ?? $record['purpose']) ?></strong> หรือไม่</p>
            <?php if (isset($errors['delete'])): ?>
                <p class="error" role="alert"><?= escape($errors['delete']) ?></p>
            <?php endif ?>
            <form method="post" action="<?= escape(pageUrl($entity, $action, $id)) ?>" class="form-actions">
                <input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>">
                <button class="button danger" type="submit">ยืนยันการลบ</button>
                <a class="button secondary" href="<?= escape(pageUrl($entity)) ?>">ยกเลิก</a>
            </form>
        </section>
    <?php else: ?>
        <section class="panel form-panel">
            <?php if (!$hasRoom): ?>
                <p class="error">กรุณาเพิ่มห้องก่อนสร้างรายการจอง</p>
                <a class="button primary" href="<?= escape(pageUrl('rooms', 'add')) ?>">เพิ่มห้อง</a>
            <?php else: ?>
                <form method="post" action="<?= escape(pageUrl($entity, $action, $id)) ?>">
                    <input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>">
                    <?php if ($entity === 'bookings'): ?>
                        <p class="form-note">ระบุวันและเวลาตามเวลาไทย (UTC+7)</p>
                    <?php endif ?>
                    <?php foreach ($fields as $key => [$label, $type, $limit]): ?>
                        <div class="field">
                            <label for="<?= escape($key) ?>"><?= escape($label) ?></label>
                            <?php $errorAttributes = isset($errors[$key])
                                ? ' aria-invalid="true" aria-describedby="error-' . escape($key) . '"' : ''; ?>
                            <?php if ($type === 'select'): ?>
                                <select id="<?= escape($key) ?>" name="<?= escape($key) ?>" required<?= $errorAttributes ?>>
                                    <option value="">เลือกห้อง</option>
                                    <?php foreach ($rooms as $room): ?>
                                        <option value="<?= escape($room['id']) ?>" <?= $values[$key] === (string) $room['id'] ? 'selected' : '' ?>>
                                            <?= escape($room['name']) ?> · <?= escape($room['location']) ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            <?php else: ?>
                                <input id="<?= escape($key) ?>" name="<?= escape($key) ?>"
                                       type="<?= escape($type) ?>" value="<?= escape($values[$key]) ?>" required<?= $errorAttributes ?>
                                    <?= $type === 'text' ? 'maxlength="' . escape($limit) . '"' : '' ?>
                                    <?= $type === 'number' ? 'min="1" max="' . escape($limit) . '" step="1"' : '' ?>
                                    <?= $type === 'datetime-local' ? 'min="1000-01-01T00:00" max="9999-12-31T23:59"' : '' ?>>
                            <?php endif ?>
                            <?php if (isset($errors[$key])): ?>
                                <p class="error" id="error-<?= escape($key) ?>"><?= escape($errors[$key]) ?></p>
                            <?php endif ?>
                        </div>
                    <?php endforeach ?>
                    <div class="form-actions">
                        <button class="button primary" type="submit">บันทึก</button>
                        <a class="button secondary" href="<?= escape(pageUrl($entity)) ?>">ยกเลิก</a>
                    </div>
                </form>
            <?php endif ?>
        </section>
    <?php endif ?>
</main>
</body>
</html>

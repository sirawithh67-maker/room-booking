<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/app.php';

header('Content-Type: text/html; charset=UTF-8');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

$method = $_SERVER['REQUEST_METHOD'];
$entity = field($_GET, 'entity') ?: 'rooms';
$action = field($_GET, 'action') ?: 'list';
$id = null;

if (!isset(ENTITIES[$entity]) || !in_array($action, ['list', 'add', 'edit', 'delete'], true)) {
    failRequest(404, 'ไม่พบหน้าที่ระบุ');
}
if (!in_array($method, ['GET', 'POST'], true) || ($method === 'POST' && $action === 'list')) {
    failRequest(405, 'วิธีส่งคำขอไม่ถูกต้อง');
}
if (in_array($action, ['edit', 'delete'], true)) {
    $id = positiveInteger(field($_GET, 'id'));
    if ($id === false) {
        failRequest(404, 'ไม่พบข้อมูลที่ระบุ');
    }
}
if ($method === 'POST' && !hash_equals($_SESSION['csrf'], field($_POST, 'csrf'))) {
    failRequest(403, 'ฟอร์มหมดอายุหรือคำขอไม่ถูกต้อง กรุณาเปิดหน้าใหม่');
}

$config = ENTITIES[$entity];
$fields = $config['fields'];
$errors = [];
$values = [];
$record = [];
$rooms = [];
$rows = [];
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

try {
    $pdo = database();
    if ($id !== null) {
        // The table name comes from the fixed ENTITIES allowlist.
        $record = query($pdo, "SELECT * FROM {$entity} WHERE id = ?", [$id])->fetch();
        if (!$record) {
            failRequest(404, 'ไม่พบข้อมูลที่ระบุ');
        }
    }

    if ($method === 'POST' && $action === 'delete') {
        try {
            query($pdo, "DELETE FROM {$entity} WHERE id = ?", [$id]);
            redirectToList($entity, 'ลบข้อมูลแล้ว');
        } catch (PDOException $exception) {
            if ($entity !== 'rooms' || (int) ($exception->errorInfo[1] ?? 0) !== 1451) {
                throw $exception;
            }
            http_response_code(409);
            $errors['delete'] = 'ห้องนี้มีรายการจองอยู่ กรุณาย้ายหรือลบรายการจองก่อนลบห้อง';
        }
    }

    if ($action === 'list') {
        $rows = query($pdo, $config['list'])->fetchAll();
    }

    if (in_array($action, ['add', 'edit'], true)) {
        foreach ($fields as $key => [, $type]) {
            $value = (string) ($record[$key] ?? '');
            $values[$key] = $value && $type === 'datetime-local'
                ? str_replace(' ', 'T', displayTime($value))
                : $value;
        }

        if ($method === 'POST') {
            [$values, $data, $errors] = validate($pdo, $fields, $_POST);
            if (!$errors) {
                $columns = array_keys($fields);
                $parameters = array_values($data);
                if ($action === 'add') {
                    $columnList = implode(', ', $columns);
                    $placeholders = implode(', ', array_fill(0, count($columns), '?'));
                    $sql = "INSERT INTO {$entity} ({$columnList}) VALUES ({$placeholders})";
                } else {
                    $assignments = implode(', ', array_map(static fn ($column) => "{$column} = ?", $columns));
                    $sql = "UPDATE {$entity} SET {$assignments} WHERE id = ?";
                    $parameters[] = $id;
                }

                try {
                    query($pdo, $sql, $parameters);
                    redirectToList($entity, $action === 'add' ? 'เพิ่มข้อมูลแล้ว' : 'บันทึกการแก้ไขแล้ว');
                } catch (PDOException $exception) {
                    $code = (int) ($exception->errorInfo[1] ?? 0);
                    if ($entity === 'rooms' && $code === 1062) {
                        $errors['name'] = 'มีชื่อห้องนี้ในระบบแล้ว';
                    } elseif ($entity === 'bookings' && $code === 1452) {
                        $errors['room_id'] = 'ห้องที่เลือกไม่มีในระบบแล้ว กรุณาเลือกห้องใหม่';
                    } else {
                        throw $exception;
                    }
                }
            }
            http_response_code(422);
        }

        if ($entity === 'bookings') {
            $rooms = query($pdo, ENTITIES['rooms']['list'])->fetchAll();
        }
    }
} catch (PDOException $exception) {
    error_log((string) $exception);
    failRequest(500, 'ระบบฐานข้อมูลขัดข้อง กรุณาลองใหม่อีกครั้ง');
}

require dirname(__DIR__) . '/src/view.php';

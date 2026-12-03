<?php
header('Content-Type: application/json; charset=utf-8');

$db_host = getenv('DB_HOST') ?: 'db';
$db_user = getenv('DB_USER') ?: 'db_user';
$db_pass = getenv('DB_PASSWORD') ?: '';
$db_name = getenv('DB_NAME') ?: 'sitio_db';

$mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($mysqli->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error de conexión a MariaDB']);
    exit;
}
$mysqli->set_charset('utf8mb4');

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $res = $mysqli->query("SELECT id, nombre, email, telefono, rol FROM clientes ORDER BY id DESC");
    $rows = [];
    while ($row = $res->fetch_assoc()) {
        $rows[] = $row;
    }
    echo json_encode($rows);
    exit;
}

if ($action === 'save') {
    $d = json_decode(file_get_contents('php://input'), true) ?? [];
    $id = intval($d['id'] ?? -1);
    $nombre = trim($d['nombre'] ?? '');
    $email = trim($d['email'] ?? '');
    $telefono = trim($d['telefono'] ?? '');
    $rol = trim($d['rol'] ?? '');

    if ($nombre === '' || $email === '' || $telefono === '' || $rol === '') {
        echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
        exit;
    }

    if ($id > 0) {
        $stmt = $mysqli->prepare("UPDATE clientes SET nombre=?, email=?, telefono=?, rol=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $email, $telefono, $rol, $id);
    } else {
        $stmt = $mysqli->prepare("INSERT INTO clientes (nombre, email, telefono, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nombre, $email, $telefono, $rol);
    }

    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

if ($action === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false]);
        exit;
    }
    $stmt = $mysqli->prepare("DELETE FROM clientes WHERE id=?");
    $stmt->bind_param("i", $id);
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

if ($action === 'send_email') {
    echo json_encode(['success' => false, 'message' => 'Envío de correo no configurado']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);

<?php
    session_start();
    header('Content-Type: application/json; charset=utf-8');
    require 'dbs.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_SESSION['user_id'])) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Pro přidání se musíte přihlásit.']);
            exit;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $jeAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? 1 : 0;

        $stmt = $db->prepare("INSERT INTO zachody (nazev, mesto, zdarma, bezbarierove, schvaleno) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['nazev'],
            $data['mesto'],
            !empty($data['zdarma']) ? 1 : 0,
            !empty($data['bezbarierove']) ? 1 : 0,
            $jeAdmin
        ]);

        echo json_encode([
            'status' => 'ok',
            'schvaleno' => $jeAdmin
        ]);
        exit;
    }

    $stmt = $db->query("SELECT * FROM zachody WHERE schvaleno = 1 ORDER BY id DESC");
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
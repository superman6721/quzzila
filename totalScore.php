<?php 
    require_once 'helper/db.php';
    session_start();
    $result = [];
    $query = 'SELECT HightestScore FROM user WHERE id = ?';
    $res = $pdo->prepare($query);
    $res->execute([$_SESSION['id']]);

    $data = $res->fetch(PDO::FETCH_ASSOC);

    if($data) {
        $result[] = $data;
    }
    echo json_encode($result);
?>
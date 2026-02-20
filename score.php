<?php include_once 'helper/db.php' ?>
<?php
session_start();
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['ts'], $data['name'])) {

    $query = "UPDATE user SET HightestScore = ? WHERE id = ?";
    $res = $pdo->prepare($query);
    $res->execute([$data['ts'], $_SESSION['id']]);

    print_r($data);

} else {
    echo "Invalid data received.";
}

?>
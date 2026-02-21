<?php include_once 'helper/db.php' ?>
<?php
session_start();
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['ts'])) {

    $getQuery = 'SELECT HightestScore FROM user WHERE id = ?';
    $r = $pdo->prepare($getQuery);
    $r->execute([$_SESSION['id']]);
    $currentTotlaScore = $r->fetch(PDO::FETCH_ASSOC);
    
    $query = "UPDATE user SET HightestScore = ? WHERE id = ?";
    $res = $pdo->prepare($query);
    $newTotlaScore = $data['ts'] + $currentTotlaScore['HightestScore'];
    $res->execute([$newTotlaScore, $_SESSION['id']]);

    print_r($data);

} else {
    echo "Invalid data received.";
}

?>


<?php 
// $serverName = 'sql107.infinityfree.com';
// $dbName = 'if0_41173101_quizes';
// $user = 'if0_41173101';
// $password = 'paing2004';

//     $pdo = new PDO("mysql:host=$serverName;dbname=$dbName", $user, $password);

try {
    $pdo = new PDO("mysql:host=localhost;dbname=quizzla", 'root', "");    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>

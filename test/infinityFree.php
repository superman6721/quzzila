<?php
$server   = 'sql107.infinityfree.com';
$dbname   = 'if0_41173101_quizes';
$user     = 'if0_41173101';
$password = 'paing2004';
try {
    $pdo = new PDO("mysql:host=$server;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

    $json = file_get_contents('quiz.txt.json');
    $data = json_decode($json, true);
    foreach($data as $d ) {
        $query = 'INSERT INTO quizes (question, answer, choices) VALUES (?, ? , ?)';
        $choices = json_encode($d['choices']);
        $res = $pdo->prepare($query);
        $res->execute([$d['question'], $d['answer'], $choices]);
    }
    echo "<pre>";
    print_r($data);

    echo "hello0";
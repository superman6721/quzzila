<?php 
    require_once 'helper/db.php';

    //this code is to add the data (quizes to Database)
    // $json = file_get_contents('quiz.txt.json');
    // $quizes = json_decode($json, true);

    // foreach($quizes as $d) {
    //     $choices = json_encode($d['choices']);
    //     $query = 'INSERT INTO quizes (question, answer, choices) VALUES (?, ?, ?)'; 
    //     $res = $pdo->prepare($query);
    //     $res->execute([$d['question'], $d['answer'], $choices]);
    // }

    
    function randomGen($min, $max, $quantity) {
        $numbers = range($min, $max);
        shuffle($numbers);
        return array_slice($numbers, 0, $quantity);
    }

    $errorQuestion  = [676];
    $num = randomGen(0,1000,3); 

    foreach($num as $n) {
        foreach($errorQuestion as $e) {
            if ($e==$n) {
                $num = randomGen(0, 1000, 10);
            }
        };
    };
    // $num = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $result = [];
    foreach($num as $n) {
        $query = 'SELECT question, answer, choices, id FROM quizes WHERE id=?';
        $res = $pdo->prepare($query);
        $res->execute([$n]);
        $data = $res->fetch(PDO::FETCH_ASSOC);

       if($data) {
        $result[] = $data;
       }
    }
echo json_encode($result);
?>

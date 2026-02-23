<?php 

include_once "helper/header.php";
include_once 'helper/db.php';

session_start();
if(empty($_SESSION['login'])) {
    $_SESSION['loginFirst'] = "please login first";
    header("location: index.php");
    exit(); 
}

// $query = 'SELECT id from user WHERE name = ?';
// $res = $pdo->prepare($query);
// $res->execute([$_SESSION['name']]);
// $id = $res->fetch(PDO::FETCH_ASSOC);
?>

<?php 
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<div class="container">
    <h3>Quizzla</h3>
    <div class="h4">Hello <?php echo $_SESSION['name'] ?></div>
    <div class='h5'>Total Score - 100P</div>
    <hr>
    <h5>Quizz Category</h5>
    <div class="quizzCategoryBoxs p-2 my-3 border rounded d-flex overflow-x-scroll w-100">

        <a href="quiz.php?category=quizes" class="mx-2">    
        <div class="card col-3 quizzCategory shadow animal">
            <div class="card-body text-center  align-content-center fw-bold">Animal</div>
        </div>
        </a>

        <a href="quiz.php?category=general" class="mx-2">    
        <div class="card col-3 quizzCategory shadow general">
            <div class="card-body text-center  align-content-center fw-bold">General</div>
        </div>
        </a>

        <a href="quiz.php?category=brain-teasers" class="mx-2">    
        <div class="card col-3 quizzCategory shadow brain-teasers">
            <div class="card-body text-center  align-content-center fw-bold">brain-teasers</div>
        </div>
        </a>

        <a href="quiz.php?category=science-technology" class="mx-2">    
        <div class="card col-3 quizzCategory shadow science-technology">
            <div class="card-body text-center  align-content-center fw-bold">science-technology</div>
        </div>
        </a>

        <a href="" class="mx-2">    
        <div class="card col-3 quizzCategory shadow     ">
            <div class="card-body text-center  align-content-center fw-bold">Comming Soon</div>
        </div>
        </a>
        
    </div>
    <form action="" method="post" class="text-center mt-5">
        <input type="submit" class="btn btn-danger" name="logout" value="logout">
    </form>

</div>
<div class="w-100 footer border-top">
    <div class="container fw-medium mt-3 p-2">
        <div>
        This Website is made by a single person. So may be there is some error or bug. If there is anything inconvenient or not okay, please kindly understand. <br> Thank you for visiting. :) 
        </div>  
        <div>Paing Myal Khaing - <span>09-971910345</span></div>
        <div><span><i class="fa-regular fa-envelope"></i></span> pmyekhing@gmail.com</div>

    </div>
</div>

<?php include_once "helper/footer.php" ?>
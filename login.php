<?php 
include_once "helper/header.php";
include_once 'helper/db.php';
session_start();

    $errorMessage = null;

if (isset($_SESSION['login'])) {
    header("Location: home.php");
    exit();
} 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['name']) && !empty($_POST['email'])) {

    $query = 'SELECT name FROM user WHERE name = ?';
    $r = $pdo->prepare($query);
    $r->execute([$_POST['name']]);
    $userName = $r->fetch(PDO::FETCH_ASSOC);

    $emailQuery = 'SELECT email FROM user WHERE email = ?';
    $r2 = $pdo->prepare($emailQuery);
    $r2->execute([$_POST['email']]);
    $userEmail = $r2->fetch(PDO::FETCH_ASSOC);

    $idQuery = 'SELECT id FROM user WHERE email = ?';
    $r3 = $pdo->prepare($idQuery);
    $r3->execute([$_POST['email']]);
    $userId = $r3->fetch(PDO::FETCH_ASSOC); 



    if ($userName == null && $userEmail == null) {
        $errorMessage = 'Account does not exist';
    } else if ($userName == null) {
        $errorMessage = "Name is wrong";
    } else if ($userEmail== null)   {
        $errorMessage = 'Email is wrong';
    } else if ($userName['name'] == $_POST['name'] && $userEmail['email'] == $_POST['email']) {
        
        $_SESSION['login'] = true;
        if($userId) {
            $_SESSION['id'] =  $userId['id'];
        }
        $_SESSION['name'] = $userName['name'];
        $_SESSION['email'] = $userEmail['email'];
          header("Location: home.php"); 
        exit();
    } 

}
?>

<div class="container">
    <div class="d-flex justify-content-center">

        <form action="" class="col-md-7 col-10 mt-5 border p-3 rounded" method="post" >
            <h4 class="text-center pb-2">လော့ဂ်အင်</h4>
            <input class="form-control py-1 my-2 <?php if($_SERVER['REQUEST_METHOD']=='POST') { echo $_POST['name']== null ? 'is-invalid' : "";}?>" type="text" name="name" placeholder="ကျေးဇူးပြု၍ သင့်အမည်ကို ထည့်သွင်းပါ..." value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST') {echo $_POST['name'];} ?>">
            <?php if($_SERVER['REQUEST_METHOD'] == 'POST') { 
                if ($_POST['name'] == null ) {
                    echo "<small class='text-danger'>Please Enter Name...</small>";
                }
            } ?>

            <input class="form-control py-1 my-2 <?php if($_SERVER['REQUEST_METHOD']=='POST') { echo $_POST['email']== null ? 'is-invalid' : "";}?>" type="email" name="email" placeholder="သင့်Emailကို ထည့်သွင်းပါ..." value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST') {echo $_POST['email'];} ?>">
            <?php if($_SERVER['REQUEST_METHOD'] == 'POST') { 
                if ($_POST['email'] == null ) {
                    echo "<small class='text-danger'>Please Enter Email...</small>";
                }
            } ?>

            <input class="form-control py-1 my-2 btn btn-primary" type="submit" name="submitBtn" value="ဝင်မယ်">
            <a href="index.php">I don't accound</a> <span class="text-danger"><?php if ($errorMessage) { echo $errorMessage; }?></span>
        </form>

    </div>

</div>

<?php include_once "helper/footer.php";?>
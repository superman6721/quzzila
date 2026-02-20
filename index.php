<?php 
include_once "helper/header.php";
include_once 'helper/db.php';
session_start();
$emailAlreadyMessage = null;
if (isset($_SESSION['login'])) {
    header("Location: home.php");
    exit();
} 
if ($_SERVER['REQUEST_METHOD'] == 'POST' ) {
    if (!empty($_POST['name']) && !empty($_POST['email']) ) {
    $emailAlreadyQuery = 'SELECT email FROM user WHERE email = ?';
    $r = $pdo->prepare($emailAlreadyQuery);
    $r->execute([$_POST['email']]);
    $dbEmail = $r->fetch(PDO::FETCH_ASSOC);

    if($dbEmail) {
        $emailAlreadyMessage =  'Email already exist please use difference email.';
    } else {
        $query = 'INSERT INTO user (name ,email) values (?, ?)';
        $res = $pdo->prepare($query);
        $res->execute([$_POST['name'], $_POST['email']]);
            $_SESSION['email'] = $_POST['email'];
            $_SESSION['name'] = $_POST['name'];
            $userId = $pdo->lastInsertId();
            $_SESSION['id'] = $userId;
            $_SESSION['login'] = true;
            header("Location: home.php"); 
            exit();
    }

    }
    }

    // if (isset($_SESSION['loginFirst'])) {
    //     echo $_SESSION['loginFirst'];
    // }


?>
<?php include_once "helper/db.php" ?>
<div class="container">
    <div class="d-flex justify-content-center">

        <form class="col-md-7 col-10 mt-5 border p-3 rounded" method="post"  >
            <h4 class="text-center pb-2">စာရင်းသွင်း</h4>
            <input class="form-control py-1 my-2 <?php if($_SERVER['REQUEST_METHOD']=='POST') { echo $_POST['name']== null ? 'is-invalid' : "";}?>" type="text" name="name" placeholder="သင့်အမည်ကို ထည့်သွင်းပါ..." value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST') {echo $_POST['name'];} ?>">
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
            <a href="login.php">I have Accound</a> <span class="text-danger"><?php echo $emailAlreadyMessage ?></span>
        </form>

    </div>

</div>

<?php 
if (isset($_SESSION['loginFirst'])) {
    $message = $_SESSION['loginFirst'];
    echo "
    <script>
    alert('$message')
    </script>
    ";
    unset($_SESSION['loginFirst']);
}
?>
<?php include_once "helper/footer.php";?>

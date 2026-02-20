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


<h3>Home Page</h3>
<div><?php echo $_SESSION['name'] ?></div>
<div><?php echo $_SESSION['id'] ?></div>
<div>  <?php echo $_SESSION['email'] ?></div>
<div><a href="quiz.php">Click...</a></div>
<form action="" method="post">
    <input type="submit" class="btn btn-danger" name="logout" value="logout">
</form>

<?php 
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
<?php include_once "helper/footer.php" ?>
<?php
require_once 'db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=$_POST['email']??''; $pass=$_POST['password']??'';
  $stmt=$pdo->prepare('SELECT * FROM applicants WHERE email=? LIMIT 1'); $stmt->execute([$email]);
  $u=$stmt->fetch();
  if($u && password_verify($pass,$u['password'])){
    $_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email']];
    header('Location: index.php'); exit;
  }else $error='Invalid credentials';
}
?>
<form method="post">
<?php if(!empty($error)) echo $error.'<br>'; ?>
<input name="email" placeholder="Email"><br>
<input name="password" type="password" placeholder="Password"><br>
<button>Login</button>
</form>

<?php
require_once 'db.php';
if(empty($_SESSION['user'])){ header('Location: login.php'); exit; }
$job_id=intval($_GET['job_id']??0);
if(!$job_id) exit('Invalid job');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $resume=$_FILES['resume']['name']??'';
  if($resume){
    move_uploaded_file($_FILES['resume']['tmp_name'],'../uploads/resumes/'.$resume);
    $stmt=$pdo->prepare('INSERT INTO applications(job_id,applicant_id,resume,experience) VALUES(?,?,?,?)');
    $stmt->execute([$job_id,$_SESSION['user']['id'],$resume,$_POST['experience']]);
    echo 'Applied successfully!';
  }
}
?>
<form method="post" enctype="multipart/form-data">
<input type="file" name="resume" required><br>
<input name="experience" placeholder="Experience"><br>
<button>Submit Application</button>
</form>

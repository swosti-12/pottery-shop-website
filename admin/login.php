<?php
session_start();
include '../includes/db.php';
include '../includes/functions.php';
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND role='admin' LIMIT 1");
    if($res && mysqli_num_rows($res)>0){
        $u = mysqli_fetch_assoc($res);
        if(password_verify($pass, $u['password'])){
            $_SESSION['user'] = ['user_id'=>$u['user_id'],'full_name'=>$u['full_name'],'email'=>$u['email'],'role'=>$u['role']];
            header('Location: dashboard.php'); exit;
        } else $err='Invalid credentials';
    } else $err='Invalid credentials';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title></head><body>
<h2>Admin Login</h2>
<?php if($err) echo '<p style="color:red">'.htmlspecialchars($err).'</p>'; ?>
<form method="post">
  <label>Email</label><input name="email" type="email" required>
  <label>Password</label><input name="password" type="password" required>
  <button type="submit">Login</button>
</form>
</body></html>

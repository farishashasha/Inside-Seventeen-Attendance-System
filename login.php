<?php include('inc_header.php');

if(isset($_POST['idakaun']) && isset($_POST['password'])){
$idakaun = trim(strtolower($_POST['idakaun']));
$password = trim($_POST['password']);
$level = $_POST['level'];

if($level == 'user'){
    $dbname = 'pengguna';
    $medan_id = 'idpengguna';
}else{
    $dbname = 'pengurus';
    $medan_id = 'idadmin';
    $level = 'admin';
}

$sql = "SELECT * FROM $dbname WHERE $medan_id='$idakaun' AND password='$password' LIMIT 1";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){

        $_SESSION['idpengguna'] = $row[$medan_id];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['level'] = $level;
        echo "<script>alert('Login is succesful.');
        window.location.replace('index.php'); </script>";
        die();
        }
    }else{
        echo "<script>alert('Login failed. ID account or password is wrong.'); </script>";
    }
}
?>
<table width='400' height='100%' align='center'>
<tr><td align='center'>
    <h2>Login</h2>
    <p>If you do not have an account, click <a href='signup.php'> Signup</a>.</p>
    <form method="POST" action=''>

    <label>ID Account</label><br>
    <input type="text" name="idakaun" required><br><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Access Level</label><br>
    <select name="level">
       <option value="user" selected>User</option>
       <option value="admin">Admin</option>
    </select>
    <br><br>
    <input type="submit" name="" value="Login">
    </form>
    </td></tr>
</table>
<?php
include('inc_footer.php');
?>

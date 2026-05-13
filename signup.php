<?php include('inc_header.php');
# Pembolehubah untuk menyimpan input pengguna
$idpengguna = $nama = $password = $idkumpulan = '';
# String untuk simpan mesej ralat
$error = '';

if(isset($_POST['idpengguna'])){

    $idpengguna = trim($_POST['idpengguna']);
    $password = trim($_POST['password']);
    $nama = trim($_POST['nama']);
    $idkumpulan = $_POST['idkumpulan'];

    # Semak supaya username tiada simbol khas
    if(preg_match('/[^a-zA-Z0-9]+/', $idpengguna)){
        $error .= "User ID are not allowed to use symbol. ";
    }

    # Semak supaya semua maklumat sudah diisi (tidak empty)
    if(empty($nama) || empty($idpengguna) || empty($password)){
        $error .= "Please fill in all the blank space in this signup form. ";
    }
    # Dapatkan bilangan aksara idpengguna
    $id_lenght = strlen($idpengguna);
    # Had atas untuk panjang idpengguna
    if($id_lenght > 15){
        $error .= "ID is too long. Maximum is 15 letters. ";
    } 
    # Had bawah untuk panjang idpengguna
    if($id_lenght < 4){
        $error .= "ID is too short. Minimum is 4 letters. ";
    }
# Had bawah untuk password
$password_lenght = strlen($password);
if($password_lenght < 6){
$error .= "Password is too short. Minimum is 6 letters. ";

    }
    # Semak jika ID sudah wujud dalam database
    $sql = "SELECT * FROM pengguna WHERE idpengguna='$idpengguna' LIMIT 1";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

    if(mysqli_num_rows($result) > 0){
        $error .= "ID ($idpengguna) has been chosen. Please use a different ID.";
    }
    # Jika tiada error, teruskan pendaftaran
    if(empty($error)){
        $sql = "INSERT INTO pengguna (idpengguna, password, nama, idkumpulan)
        VALUES ('$idpengguna', '$password', '$nama', $idkumpulan)";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
        echo "<script>
            alert('Signup is succesful. Kindly login using ID ($idpengguna).');
            window.location.replace('login.php'); </script>";
        
        die();
    }else{
        echo "<script>alert('$error');</script>";
    }
}   

?>
<table width='400' height='100%' align='center'>
<tr>
<td align='center'>
    <h2>Register Account</h2>
    <p>If you have an account, click <a href='login.php'>Login</a></p>
    <form method='POST' action=''>
        <label>ID Account</label><br>
        <input type="text" name="idpengguna" placeholder="dokyeom" value='<?php echo $idpengguna; ?>' required><br><br>
        <label>Password</label><br>
        <input type="password" name="password" placeholder="12345678" value='<?php echo $password; ?>' required><br><br>
        <label>Name</label><br>
        <input type="text" name="nama" placeholder="Lee Dokyeom" value='<?php echo $nama; ?>' required><br>
        <p>
        <label><?php echo $label_kumpulan; ?></label><br>
        <select name='idkumpulan' required>
        <option value='' disabled selected>Choose</option>
        <?php
        # Dapatkan senarai kumpulan untuk dijadikan dropdown
        $sql = "SELECT * FROM kumpulan ORDER BY namakumpulan";
        $result = mysqli_query($db,$sql);

        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $rowkumpulan = $row['idkumpulan'];
            $namakumpulan = $row['namakumpulan'];

            if($idkumpulan == $rowkumpulan){
                $selected = "selected";
            }else{
                $selected = "";
            }
            echo "<option $selected value='$rowkumpulan'>$namakumpulan</option>";
        }
        ?>
        </select>
        </p>
        <input type="submit" name='signup' value="Signup">
    </form>
</td>
</tr>
</table>

<?php include('inc_footer.php'); ?>
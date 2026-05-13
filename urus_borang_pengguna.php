<?php 
include('inc_header.php');
semaklevel('admin');

# Nilai awal pembolehubah untuk 'value' dalam borang.
$idpengguna = $password = $nama = $idkumpulan = $jantina = "";

# Semak nilai POST daripada borang
if(isset($_POST['idpengguna'])){
    $idpengguna = trim($_POST['idpengguna']);
    $password = trim($_POST['password']);
    $nama = trim($_POST['nama']);
    $idkumpulan = $_POST['idkumpulan'];
    $jantina = $_POST['jantina']; // Ambil nilai jantina dari radio button

    // Tambah 'jantina' dalam SQL INSERT
    $sql = "INSERT IGNORE INTO pengguna (idpengguna, password, nama, idkumpulan, jantina)
            VALUES ('$idpengguna', '$password', '$nama', '$idkumpulan', '$jantina')";
            
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    
    echo "<script> alert('Successfully saved.');
        window.location.replace('urus_senarai_pengguna.php'); </script>";
} 
?>

<h1 style="font-size:30px">New User Information Form</h1>

<form method="POST" action="">
    <p>
        <label>User ID</label><br>
        <input type='text' name='idpengguna' value='<?php echo $idpengguna; ?>' required>
    </p>

    <p>
        <label>Password</label><br>
        <input type='password' name='password' value='<?php echo $password; ?>' required>
    </p>

    <p>
        <label>Name</label><br>
        <input type='text' name='nama' value='<?php echo $nama; ?>' required>
    </p>

    <p>
        <label>Gender:</label><br>
        <input type="radio" name="jantina" value="Lelaki" required> Lelaki
        <input type="radio" name="jantina" value="Perempuan" required> Perempuan
    </p>

    <p>
        <label><?php echo $label_kumpulan; ?></label><br>
        <select name='idkumpulan' required>
            <option value='' disabled selected>Choose group</option>
            <?php
            $sql = "SELECT * FROM kumpulan ORDER BY namakumpulan";
            $result = mysqli_query($db, $sql);
            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                $rowkumpulan = $row['idkumpulan'];
                $namakumpulan = $row['namakumpulan'];
                $selected = ($idkumpulan == $rowkumpulan) ? "selected" : "";
                
                echo "<option $selected value='$rowkumpulan'>$namakumpulan</option>";
            } ?>
        </select>
    </p>

    <p><input type="submit" value="Save"></p>
</form>

<?php include('inc_footer.php'); ?>
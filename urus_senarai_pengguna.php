<?php include('inc_header.php');
semaklevel('admin');

// PROSES DELETE
if(isset($_GET['delete'])){
    $idpengguna = $_GET['delete'];
    $sql = "DELETE FROM pengguna WHERE idpengguna = '$idpengguna' ";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script> alert('User account has been succesfully removed.');
        window.location.replace('urus_senarai_pengguna.php'); </script>"; die();
}

// PROSES DAFTAR AKTIVITI (BULK)
if(isset($_POST['idaktiviti']) && isset($_POST['sertai'])){
    $idaktiviti = $_POST['idaktiviti'];
    foreach ($_POST['sertai'] as $idpengguna) {
        $sql = "INSERT IGNORE INTO hadir (idpengguna, idaktiviti)
            VALUES ('$idpengguna', '$idaktiviti')";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    }
    echo "<script>alert('Chosen users have been registered.');
    window.location.replace('urus_senarai_pengguna.php');</script>";
}

// LOGIK CARIAN & FILTER
$input_a = '';
$filter_jantina = '';
$q = " WHERE 1 "; 

if(isset($_POST['search'])){
    $input_a = $_POST['input_a'];
    $filter_jantina = $_POST['filter_jantina'];

    if(!empty($input_a)){
        $q .= " AND (p.idpengguna LIKE '%$input_a%' OR p.nama LIKE '%$input_a%') ";
    }

    if(!empty($filter_jantina)){
        $q .= " AND p.jantina = '$filter_jantina' ";
    }
}
?>

<h1 style="font-size:30px">Manage User</h1>
<a class='button' href="urus_borang_pengguna.php">Add New User</a>
<br><br>

<form method='POST' action=''>
    <input type='text' name='input_a' value='<?php echo htmlspecialchars($input_a); ?>' placeholder='ID or Name'>
    
    <select name="filter_jantina">
        <option value="">- All Genders -</option>
        <option value="Lelaki" <?php if($filter_jantina == 'Lelaki') echo 'selected'; ?>>Lelaki</option>
        <option value="Perempuan" <?php if($filter_jantina == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
    </select>

    <input type='submit' name='search' value='Search'>
    <a href="urus_senarai_pengguna.php" class="button" style="text-decoration:none; padding: 5px 10px; background:#eee; color:#000; border:1px solid #ccc; font-size:15px;">Reset</a>
</form>
<hr>

<?php
/* MENGGUNAKAN LEFT JOIN:
   Ini akan memaparkan SEMUA user dari table pengguna, 
   walaupun mereka tiada rekod dalam table hadir.
*/
$sql = "SELECT p.*, COUNT(h.idpengguna) as jumlahaktiviti 
        FROM pengguna p
        LEFT JOIN hadir h ON p.idpengguna = h.idpengguna
        $q
        GROUP BY p.idpengguna 
        ORDER BY p.nama ASC";

$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
$total = mysqli_num_rows($result);

if($total > 0){
    echo "Total Records: $total<br>";
?>
<form action='' method='POST'>
<table class='table-data' border='1' cellpadding='4' cellspacing='0' width="100%">
    <tr bgcolor="#f2f2f2">
        <th align='center' width='50'>Join</th> 
        <th align='center'>ID User</th>
        <th align='center'>Name</th> 
        <th align='center'>Gender</th>
        <th align='center'>Participation</th>
        <th align='center' width='150'>Action</th>
    </tr>
<?php
while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
    $idp = $row['idpengguna'];
    $nama = $row['nama'];
    $jan = $row['jantina'];
    $bil = $row['jumlahaktiviti'];
    
    echo "<tr>
        <td align='center'><input type='checkbox' name='sertai[]' value='$idp'></td>
        <td>$idp</td> 
        <td>$nama</td> 
        <td align='center'>$jan</td>
        <td align='center'>$bil</td>
        <td align='center'>
            <a href='profil_pengguna.php?idpengguna=$idp'>Profile</a> | 
            <a href='javascript:void(0);' onclick='deletethis(\"$idp\")' style='color:red;'>Delete</a>
        </td> </tr>";
    } ?>
</table>

<div style="margin-top:15px; padding:10px; background:#f9f9f9; border:1px solid #ddd;">
    <label><strong>Register selected users to activity:</strong></label><br><br>
    <select name='idaktiviti' required>
        <option value='' disabled selected>-- Choose activity --</option>
        <?php
        $sql_act = "SELECT * FROM aktiviti ORDER BY tajuk";
        $res_act = mysqli_query($db, $sql_act);
        while ($row_act = mysqli_fetch_array($res_act, MYSQLI_ASSOC)){
            echo "<option value='{$row_act['idaktiviti']}'>{$row_act['tajuk']}</option>";
        }
        ?>
    </select>
    <input type="submit" value="Register Now">
</div>
</form>

<?php
} else {
    echo "No users found in the database.";
} ?>

<script>
function deletethis(val){
    if(confirm("Are you sure you want to delete user ID: " + val + "?") == true) {
        window.location.replace('urus_senarai_pengguna.php?delete=' + val);
    }
}
</script>
<?php include('inc_footer.php'); ?>
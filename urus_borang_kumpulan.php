<?php include('inc_header.php');
semaklevel('admin');

# Mode borang, 0 Tambah, 1 Edit.
$edit_data = 0;
# Nilai awal pembolehubah untuk 'value' borang.
$name = "";
# Semak jika ada parameter 'id' di URL.
if(isset($_GET['id'])){

    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM kumpulan WHERE idkumpulan = $id LIMIT 1";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

    # Jika kumpulan ada dalam pangkalan data, set nilai $edit_data
    if(mysqli_num_rows($result) > 0){
        # Nilai $edit_data bukan lagi 0, bermakna mode borang akan digunakan untuk edit
        $edit_data = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $name = $edit_data['namakumpulan'];
    }else{
        echo "<script>alert('ID is not found.');</script>";
    }
}
# Semak nilai POST daripada borang 
if(isset($_POST['name']) && !empty($_POST['name'])){

    $name = mysqli_real_escape_string($db, $_POST['name']);
    if($edit_data){
        # Jika mode edit, laksana UPDATE rekod sedia ada
        $sql = "UPDATE IGNORE kumpulan SET namakumpulan='$name' WHERE idkumpulan=$id";
    }else{
        # Jika bukan mode edit, laksana INSERT rekod baru
        $sql = "INSERT IGNORE INTO kumpulan (namakumpulan) VALUES ('$name')";
    }

    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script>alert('Succesfully saved.');
        window.location.replace('urus_senarai_kumpulan.php'); </script>";
}
?>
<form method="POST" action="">
<p>
    <label for='name'>Name <?php echo $label_kumpulan; ?></label><br>
    <input type='text' name='name' id='name' value='<?php echo $name; ?>'><br>
</p>
<p> <input type="submit" value="Save"></p>
</form>
<hr>
<?php include('inc_footer.php'); ?>
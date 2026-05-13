<?php include('inc_header.php');
semaklevel('admin');

$tajuk = $detail = $masa = $lokasi = $point = $imej = $idpengurus = "";
$edit_data = 0;

if(isset($_GET['idaktiviti'])){
    $id = $_GET['idaktiviti'];
    $sql = "SELECT * FROM aktiviti WHERE idaktiviti = $id LIMIT 1";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

    if(mysqli_num_rows($result) > 0){
        $edit_data = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $tajuk = $edit_data['tajuk'];
        $detail = $edit_data['detail'];
        $lokasi = $edit_data['lokasi'];
        $point = $edit_data['point'];
        $imej = $edit_data['imej'];
        $masa = date("Y-m-d H:i:s",strtotime($edit_data['masa']));

    }else{
        echo "<script>alert('ID activity is not found.');
            window.location.replace('urus_senarai_aktiviti.php');</script>";
    }
}

# Semak nilai POST daripada borang
if(isset($_POST['tajuk']) && !empty($_POST['tajuk'])){
    $tajuk = mysqli_real_escape_string($db, $_POST['tajuk']);
    $detail = mysqli_real_escape_string($db, $_POST['detail']);
    $lokasi = $_POST['lokasi'];
    $point = $_POST['mata'];
    $masa = date("Y-m-d H:i:s", strtotime($_POST['masa']));
    $idadmin = $_SESSION['idpengguna'];

    if(isset($_FILES['imej']) && file_exists($_FILES['imej']['tmp_name'])){
        $i = $_FILES['imej'];
        $file_size = $i['size'];
        $file_tmp = $i['tmp_name'];
        $file_name = explode('.', $i['name']);
        $file_ext = strtolower(end($file_name));

        # Sistem terima format yang dinyatakan ini sahaja
        $ext = array('jpeg','jpg','png','bmp','gif');
        if(in_array($file_ext, $ext)){
            $location = __DIR__ . '/imej/';
            if(!empty($imej) && file_exists($location.$imej)){
                unlink($location.$imej);
            }
            $newname = strtotime('now').'.'.$file_ext;
            if(move_uploaded_file($file_tmp, $location.$newname)){
                $imej = $newname;
            }
        }
    }

    if($edit_data){
        $sql = "UPDATE aktiviti SET tajuk='$tajuk', detail='$detail', masa='$masa',
            lokasi='$lokasi', imej='$imej', point='$point'
            WHERE idaktiviti=$id";
    }else{
        $sql = "INSERT INTO aktiviti (tajuk, detail, masa, lokasi, imej, point, idadmin)
            VALUES ('$tajuk', '$detail', '$masa', '$lokasi', '$imej', '$point', '$idadmin')";
    }
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script>alert('Activity is successfully saved.');
    window.location.replace('urus_senarai_aktiviti.php'); </script>";

}  ?>

<a class='button' href="urus_senarai_aktiviti.php">List of Activity</a> <br><br>
<form method='POST' action='' enctype='multipart/form-data'>
<table align='center' width='100%' border='0' cellspacing='0' cellpadding='5'>
    <tr>
        <td valign='top' width="50%">
            <p> <label>Name of Activity</label><br>
                <input type='text' name='tajuk' value='<?php echo $tajuk; ?>' required>
            </p>
            <p><label>Activity's Detail Information</label><br>
                <textarea type='text' name='detail' rows="4" cols="30"><?php echo $detail; ?></textarea>
            </p>
            <p><label>Date and Time</label><br>
                <input type='datetime-local' name='masa' value='<?php echo $masa; ?>'>
            </p>
            <p><label>Location</label><br>
                <input type='text' name='lokasi' value='<?php echo $lokasi; ?>'>
            </p>
            <p><label><?php echo $label_mata; ?></label><br>
                <input type='number' name='mata' value='<?php echo $point; ?>'><br>
                <span class="nota">*Reward participant only if attendance is confirmed.</span> </p>
        </td>
            <td valign='top'> <h3>Activity's Poster</h3>
            <?php if(!empty($imej)){
                echo "<img src='imej/$imej' alt='Poster' width='100%'>";
            }else{
                echo "There's no image yet.";
            } ?>
            <p><label for='gambar'>Upload photos</label><br>
            <input type="file" name='imej' id='imej'>
            </p><br>
        </td>
    </tr>
    <tr>
        <td colspan="2" align="center">
            <p><input type='submit' value='Save'>
        </td>
    </tr>
</table>
</form>
<?php include('inc_footer.php'); ?> 
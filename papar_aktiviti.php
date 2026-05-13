<?php include('inc_header.php');

# Semak jika ada parameter 'id' di URL.
if(isset($_GET['id'])){
    $id = $_GET['id'];
}else{
    echo "<script> alert('ID activity is needed.');
        window.location.replace('senarai_aktiviti.php');
        </script>";
    die();
}

$sql = "SELECT * FROM aktiviti WHERE idaktiviti = $id LIMIT 1";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

# Jika aktiviti ditemui, paparkan maklumat aktiviti
if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

    $id = $row['idaktiviti'];
    $tajuk = $row['tajuk'];
    $detail = $row['detail'];
    $lokasi = $row['lokasi'];
    $masa = date("j M Y, g:i A", strtotime($row['masa']));

    if(semakmasa($row['masa'])){
        $button_join = "<a class='button' href='sertai_aktiviti.php?id=$id&action=add'>Join</a>";
    }else{
        $button_join = "Activity is over.";
    }

    $imej = $row['imej'];
    if(!empty($imej)){
        $img = "<img class='imej' src='imej/$imej' width='50%'>";
    }else{
        $img = "No image.";   
    }
    echo "<div style='text-align:center'>
    <h1 style='font-size:30px; color: #3c3af1'>$tajuk</h1>
    $img <br><br>
    <p>$detail</br>
    <p>Time<br> <b>$masa</b></p>
    <p>Location<br> <b>$lokasi</b></p>
    $button_join
</div>";
}else{
    echo "Activity is not found.";
}
include('inc_footer.php'); ?>
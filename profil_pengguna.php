<?php include('inc_header.php');
semaklevel('user-admin');

# Dapatkan id user daripada session
if($level == 'user'){
    $idpengguna = $_SESSION['idpengguna'];

}elseif(isset($_GET['idpengguna'])){
    $idpengguna = $_GET['idpengguna'];

}else{
    echo "<script>alert('Parameter is not completed for $level.');
    window.location.replace('urus_senarai_pengguna.php'); </script>";
}

$sql = "SELECT * FROM pengguna
        LEFT JOIN kumpulan on kumpulan.idkumpulan = pengguna.idkumpulan
        WHERE idpengguna = '$idpengguna' LIMIT 1";

$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
# Jika aktiviti ditemui, paparkan maklumat aktiviti
if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);

    $idpengguna = $row['idpengguna'];
    $nama = $row['nama'];
    $group = $row['namakumpulan'];

    echo"<div style='float:right; width:170px; height:170px;'>
        <b>Check In QR Code</b>
        <img src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=$idpengguna'
        class='imej' alt='QR Code' width='160'> </div>
    <h1 style='font-size:30px'>User's Profile</h1>
    <p>Name : $nama <br> $label_kumpulan : $group</p> ";   

}else{
    echo "User's information is not found."; die();
}

echo "<h2>Joined List Activity</h2>";

# Dapatkan senarai penyertaan pengguna
$sql = "SELECT * FROM hadir h INNER JOIN aktiviti a on a.idaktiviti = h.idaktiviti
    WHERE h.idpengguna = '$idpengguna' ";

$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

# Jika aktiviti ditemui, paparkan maklumat aktiviti
$total = mysqli_num_rows($result);
if($total > 0){
echo "Total Participation: $total<br>";
echo "* $label_mata is only counted if attendance is confirmed.<br><br>";
echo "<table class='table-data' border='1' cellspacing='0'>

     <tr>
       <th width='20'>No.</th>
       <th>Activity</th>
<th width='200'>Time</th>
<th width='60'>$label_mata</th>
</tr> ";

$counter = 1;
$jumlahmata = 0;
while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
$idaktiviti = $row['idaktiviti'];
$tajukaktiviti = $row['tajuk'];
$status = $row['status'];
$masa = date("j M Y, g:i A", strtotime($row['masa']));

if($status == 'hadir'){
$mata = $row['point'];
$jumlahmata = $jumlahmata + $mata;
}else{
$mata = '-';
}
echo "<tr>
<td>$counter</td>
<td><a href='papar_aktiviti.php?id=$idaktiviti'>$tajukaktiviti</a></td>
<td>$masa</td>
<td align='center'>$mata</td>
</tr> ";
$counter = $counter + 1;
}
echo "<tr>
<td colspan='3' align='right'>
<b>Jumlah $label_mata</b>: </td>
<td align='center'>$jumlahmata</td>
</tr>
</table>";
}else{
echo "No activity has been joined yet.";
}
?>
<script>
// kod skrip fungsi tanya pengesahan
function deletethis(val) {
if (confirm("Anda pasti?") == true) {
window.location.replace('urus_senarai_aktiviti.php?delete='+val);
}
}
</script>
<?php include('inc_footer.php'); ?> 
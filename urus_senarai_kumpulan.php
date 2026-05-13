<?php include('inc_header.php');
semaklevel('admin');
# Semak jika ada parameter 'delete' di URL.
if(isset($_GET['delete'])){
    $idkumpulan = $_GET['delete'];
    $sql = "DELETE FROM kumpulan WHERE idkumpulan = $idkumpulan ";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script> alert('Group is succefully removed.');
        window.location.replace('urus_senarai_kumpulan.php'); </script>"; die();
} ?>
<h1 style="font-size:30px">Manage <?php echo $label_kumpulan; ?></h1>
<a class='button' href="urus_borang_kumpulan.php">Add New <?php echo $label_kumpulan; ?> </a> <br><br>
<?php
$sql = "SELECT k.*, COUNT(p.idpengguna) as jumlahpengguna FROM kumpulan k
    LEFT JOIN pengguna p ON p.idkumpulan = k.idkumpulan
    GROUP BY k.idkumpulan ORDER BY namakumpulan";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
$total = mysqli_num_rows($result);

if($total > 0){
    echo "Total: $total<br>";
    echo "<table class='table-data' border='1' cellpadding='4' cellspacing='0'>
        <tr><th align='center'>$label_kumpulan's Name</td>
        <th align='center' width='250'>Action</td></tr>";

    while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){
        $id = $row['idkumpulan'];
        $name = $row['namakumpulan'];
        $jumlahpengguna = $row['jumlahpengguna'];
        echo "<tr>
            <td>$name ($jumlahpengguna user)</td>
            <td align='center'>
                <a href='urus_borang_kumpulan.php?id=$id'>Edit</a> -
                <a href='javascript:void(0);' onclick='deletethis($id)' >Delete</a>
            </td>
        </tr>";
    }
    echo "</table>";
}else{
    echo "No record $label_kumpulan.";
} ?>
<script>
    function deletethis(val){
        if(confirm("Are you sure to delete this?") == true) {
            window.location.replace('urus_senarai_kumpulan.php?delete='+val);
    }
}
</script>
<?php include('inc_footer.php'); ?>

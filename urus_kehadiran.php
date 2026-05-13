<?php include('inc_header.php');
semaklevel('admin');

if(isset($_GET['idaktiviti'])){
    $idaktiviti = $_GET['idaktiviti'];
}else{
    echo "<script> alert('ID activity is needed.');
        window.location.replace('urus_senarai_aktiviti.php'); </script>"; die();
}

if(isset($_GET['action']) && isset($_GET['idhadir'])){
    $idhadir = $_GET['idhadir'];
    $action = $_GET['action'];
    if($action == 'hadir' || $action == 'tidakhadir'){
        $sql = "UPDATE hadir SET status = '$action' WHERE idhadir = $idhadir";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
        echo "<script> alert('Activity status is succesfully updated.'); </script>";
    }elseif($action == 'delete'){
        $sql = "DELETE FROM hadir WHERE idhadir = $idhadir";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
        echo "<script> alert('User is succesfully deregister from this activity.'); </script>";
    }
    echo "<script>window.location.replace('urus_kehadiran.php?idaktiviti=$idaktiviti');</script>";
} ?>
<h1 style="font-size:30px">Activity Attendance Record</h1>
<?php $sql = "SELECT a.*, p.* FROM aktiviti a
    LEFT JOIN pengurus p on a.idadmin = p.idadmin WHERE idaktiviti = $idaktiviti LIMIT 1";
$result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $tajuk = $row['tajuk'];
        $detail = $row['detail'];
        $lokasi = $row['lokasi'];
        $point = $row['point'];
        $nama_admin = $row['nama_admin'];
        $masa = date("j M Y, g:i A", strtotime($row['masa']));
        $imej = $row['imej'];
        if(!empty($imej)){
            $img = "<img class='imej' src='imej/$imej' width='80%'>";
        }else{
            $img = "Tiada imej.";
        }

        echo "<table width='100%' align='center' border='0' cellspacing='0'><tr>
            <td width='200'>$img</td>
            <td valign='top'><h2 class='tajuk'>$tajuk</h2>Time: $masa <br>Location: $lokasi <br>Admin: $nama_admin
            <br><br>
            <a class='button' href='urus_kiosk.php?idaktiviti=$idaktiviti' target='_blank'>Self Checkin Kiosk</a>
            <a class='button' href='javascript:void(0);' onclick='printcontent(&quot;printcontent&quot;)'>Print</a>
            </td>
            </tr></table>";
        
        echo "<h2>List of Participant</h2>";
        $sql = "SELECT h.*, p.*, a.* FROM hadir h
            INNER JOIN pengguna p on p.idpengguna = h.idpengguna
            INNER JOIN aktiviti a on a.idaktiviti = h.idaktiviti
            WHERE h.idaktiviti = $idaktiviti ORDER BY idhadir DESC";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
        $total = mysqli_num_rows($result);
        if($total > 0){
            echo "Total: $total<br><table class='table-data' border='1' cellspacing='0'>
            <tr>
                <th width='20'>No.</th> <th>Name</th>
                <th width='200'>Registration Time</th> <th width='100'>Attendance</td>
                <th width='200'>Action</td>
            </tr>";
            $counter = 1;
            while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                $idhadir = $row['idhadir'];
                $idpengguna = $row['idpengguna'];
                $namapengguna = $row['nama'];
                $masa = date("j M Y, g:i A", strtotime($row['masa']));
                $status = $row['status'];
                if ($status == 'hadir') {
                    $status_text = 'Present';
                } elseif ($status == 'tidakhadir') {
                    $status_text = 'Absent';
                } else {
                    $status_text = 'Not confirmed yet';
                }

                echo "<tr>
                    <td>$counter</td> <td>$namapengguna ($idpengguna)</td>
                    <td>$masa</td> <td>$status_text</td>
                    <td align='center'>
                        <a href='?idaktiviti=$idaktiviti&idhadir=$idhadir&action=hadir'>Present</a> |
                        <a href='?idaktiviti=$idaktiviti&idhadir=$idhadir&action=tidakhadir'>Absent</a> |
                        <a href='javascript:void(0);' onclick='deletethis($idhadir)' >Delete Registration</a>
                    </td> </tr>";
                $counter = $counter + 1;
            }
            echo "</table>";
        }else{
            echo "No registered user yet.";
        }
}else{
    echo "Activity is not found.";
} ?>

<script>
function deletethis(val) {
    if (confirm("Are you sure?") == true) {
        window.location.replace(window.location.href + '&action=delete&idhadir=' + val);
    }
}
</script>
<?php include('inc_footer.php'); ?>

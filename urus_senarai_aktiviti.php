<?php include('inc_header.php');
semaklevel('admin');

# Fungsi Delete aktiviti
if(isset($_GET['delete'])){
    $idaktiviti = $_GET['delete'];
    $sql = "SELECT * FROM aktiviti WHERE idaktiviti = $idaktiviti LIMIT 1";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
            $imej = $row['imej'];
            $file = __DIR__ . '/imej/'.$imej;
            if(!empty($imej) && file_exists($file)){
                unlink($file);
            }
        }
    $sql = "DELETE FROM aktiviti WHERE idaktiviti = $idaktiviti";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    echo "<script> alert('Activity has been removed.');
    window.location.replace('urus_senarai_aktiviti.php'); </script>"; die();
    }
}

// 1. LOGIK FILTER (Search, Month, & User)
$input_a = '';
$filter_bulan = '';
$filter_user = '';
$join_user = ""; // String tambahan untuk JOIN jika user dipilih
$q = " WHERE 1 "; 

if(isset($_POST['search'])){
    $input_a = $_POST['input_a'];
    $filter_bulan = $_POST['filter_bulan'];
    $filter_user = $_POST['filter_user'];

    if(!empty($input_a)){
        $q .= " AND a.tajuk LIKE '%$input_a%' ";
    }
    if(!empty($filter_bulan)){
        $q .= " AND MONTH(a.masa) = '$filter_bulan' ";
    }
    if(!empty($filter_user)){
        // Jika pilih user, kita wajib JOIN table hadir sekali lagi untuk filter ID Pengguna
        $join_user = " INNER JOIN hadir h2 ON h2.idaktiviti = a.idaktiviti AND h2.idpengguna = '$filter_user' ";
    }
} 
?>

<h1 style="font-size:30px">Manage Activity</h1>
<a class='button' href="urus_borang_aktiviti.php">Add New Activity</a>
<br><br>

<form method='POST' action=''>
    <input type='text' name='input_a' value='<?php echo htmlspecialchars($input_a); ?>' placeholder='Title of Activity'>
    
    <select name="filter_bulan">
        <option value="">- All Months -</option>
        <?php 
        $list_bulan = [1=>"Jan", 2=>"Feb", 3=>"Mar", 4=>"Apr", 5=>"May", 6=>"Jun", 7=>"Jul", 8=>"Aug", 9=>"Sep", 10=>"Oct", 11=>"Nov", 12=>"Dec"];
        foreach($list_bulan as $m_num => $m_name) {
            echo "<option value='$m_num' ".($filter_bulan == $m_num ? "selected" : "").">$m_name</option>";
        }
        ?>
    </select>

    <select name="filter_user">
        <option value="">- All Users -</option>
        <?php 
        $sql_u = "SELECT idpengguna, nama FROM pengguna ORDER BY nama";
        $res_u = mysqli_query($db, $sql_u);
        while($row_u = mysqli_fetch_array($res_u)){
            echo "<option value='{$row_u['idpengguna']}' ".($filter_user == $row_u['idpengguna'] ? "selected" : "").">{$row_u['nama']}</option>";
        }
        ?>
    </select>

    <input type='submit' name='search' value='Search'> 
    <a href="urus_senarai_aktiviti.php" class="button">Reset</a>
</form> 
<hr>

<?php
    // 3. SQL QUERY COMPLEX (JOIN 3-4 Table)
    // h = untuk kira jumlah peserta (LEFT JOIN)
    // h2 = untuk filter user spesifik (INNER JOIN jika dipilih)
    $sql = "SELECT a.*, p.nama_admin, COUNT(h.idhadir) as jumlahpeserta 
            FROM aktiviti a
            LEFT JOIN hadir h on h.idaktiviti = a.idaktiviti 
            LEFT JOIN pengurus p on p.idadmin = a.idadmin 
            $join_user
            $q  
            GROUP BY a.idaktiviti ORDER BY a.masa DESC";

    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    $total = mysqli_num_rows($result);
    $counter = 1;

    if($total > 0){
        echo "Total: $total<br><table class='table-data' border='1' cellspacing='0' width='100%'>
        <tr> <th width='20'>No.</th><th>Activity Details</th><th width='200'>Image</th><th align='center' width='150'>Action</th> </tr>";

        while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){
            $idaktiviti = $row['idaktiviti'];
            $masa_raw = $row['masa'];
            $img = (!empty($row['imej'])) ? "<img src='imej/{$row['imej']}' width='150'>" : "No image.";

            echo "<tr>
                <td align='center'>$counter</td>
                <td>
                    <b>{$row['tajuk']}</b><br><br>
                    <small>
                    📅 Time: ".date("j M Y, g:i A", strtotime($masa_raw))." <br>
                    📍 Location: {$row['lokasi']}<br> 
                    👤 Admin: {$row['nama_admin']} <br><br>
                    👥 Total Participation: <b>{$row['jumlahpeserta']}</b> user(s)
                    </small>
                </td>
                <td align='center'>$img</td>
                <td align='center'> 
                    <a href='urus_kehadiran.php?idaktiviti=$idaktiviti' class='button' style='font-size:15px;'>Attendance</a><br><br>
                    <a href='urus_borang_aktiviti.php?idaktiviti=$idaktiviti'>Edit</a> | 
                    <a href='javascript:void(0);' onclick='deletethis($idaktiviti)' style='color:red;'>Delete</a>
                </td>
            </tr>";
            $counter++;
        }
        echo "</table>";
    } else {
        echo "No activities found.";
    } 
?>

<script>
function deletethis(val) {
    if (confirm("Are you sure?")) { window.location.replace('urus_senarai_aktiviti.php?delete='+val); }
}
</script>
<?php include('inc_footer.php'); ?>
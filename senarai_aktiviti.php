<?php include('inc_header.php');
$input_a = '';
$bulan_filter = '';
$q = '';

// Logik Carian & Filter
if(isset($_POST['search'])){
    $input_a = $_POST['input_a'];
    $bulan_filter = $_POST['bulan'];
    
    $conditions = [];

    // Filter berdasarkan Nama Aktiviti
    if(!empty($input_a)){
        $conditions[] = "aktiviti.tajuk LIKE '%$input_a%'";
    }

    // Filter berdasarkan Bulan
    if(!empty($bulan_filter)){
        $conditions[] = "MONTH(aktiviti.masa) = '$bulan_filter'";
    }

    // Gabungkan conditions jika ada
    if(count($conditions) > 0){
        $q = "WHERE " . implode(' AND ', $conditions);
    }
}

// Logik Reset
if(isset($_POST['reset'])){
    $input_a = '';
    $bulan_filter = '';
    $q = '';
}
?>

<h2 class='tajuk'>Activities</h2>
<p>The list is sorted by the latest activity first.</p>

<div align='center'>
    <form method='POST' action=''>
        <input type='text' name='input_a' value='<?php echo $input_a; ?>' placeholder='Name of Activity'>
        
        <select name='bulan'>
            <option value=''>-- All Months --</option>
            <?php
            $bulan_list = [
                '01'=>'January', '02'=>'February', '03'=>'March', '04'=>'April', 
                '05'=>'May', '06'=>'June', '07'=>'July', '08'=>'August', 
                '09'=>'September', '10'=>'October', '11'=>'November', '12'=>'December'
            ];
            foreach($bulan_list as $num => $name){
                $selected = ($bulan_filter == $num) ? 'selected' : '';
                echo "<option value='$num' $selected>$name</option>";
            }
            ?>
        </select>

        <input type='submit' name='search' value='Find'> 
        <input type='submit' name='reset' value='Reset'>
    </form> 
</div>

<hr>
<div class='row'>
    <?php
    # Dapatkan semua aktiviti atau berdasarkan carian pengguna 
    $sql = "SELECT * FROM aktiviti $q ORDER BY idaktiviti DESC";
    $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
    
    if(mysqli_num_rows($result) > 0){
        echo "<table class='table-data' align='center' border='1' cellspacing='0'>
        <tr> <th width='20'>No.</th> <th>Activity</th> <th width='200'>Poster</th> </tr>";

        $counter = 1;
        while($row = mysqli_fetch_array($result,MYSQLI_ASSOC)){
            $id = $row['idaktiviti'];
            $tajuk = $row['tajuk'];
            $lokasi = $row['lokasi'];
            $point = $row['point'];
            $masa = date("j M Y, g:i A", strtotime($row['masa']));
            $imej = $row['imej'];
            
            if(!empty($imej)){
                $img = "<img class='imej' src='imej/$imej' width='100%'>";
            }else{
                $img = "No image.";
            }
            
            echo "<tr>
                <td>$counter</td>
                <td>
                <b>$tajuk</b> <br><br>Time: $masa <br>
                Location: $lokasi<br> Point: $point $label_mata<br><br>
                <a class='button' href='papar_aktiviti.php?id=$id'>View</a>
                </td>
                <td>$img</td>
            </tr>";
            $counter += 1;
        }
        echo "</table>";
    }else{
        echo "<p align='center'>No activity found for the selected month.</p>";
    } ?>
</div>

<?php include('inc_footer.php'); ?>
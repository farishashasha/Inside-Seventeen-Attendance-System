<?php 
include('inc_header.php'); 
semaklevel('admin'); 
?>

<h1 style="font-size:30px">User Points Leaderboard</h1>
<p>Rankings are based on user's joined activities points. All users are listed below.</p>

<table class='table-data' border='1' cellpadding='10' cellspacing='0' width="100%">
    <tr bgcolor="#f2f2f2">
        <th width="50">Rank</th>
        <th>User Name</th>
        <th width="200">Account Status</th>
        <th width="200">Total Points Collected</th>
    </tr>

<?php
/** * Menggunakan LEFT JOIN supaya semua pengguna keluar 
 * IFNULL digunakan untuk tukar 'null' kepada 0 bagi user yang tak join aktiviti
 */
$sql = "SELECT p.nama, 
               SUM(IF(h.status = 'hadir', a.point, 0)) AS total_point,
               COUNT(h.idaktiviti) AS jumlah_join
        FROM pengguna p
        LEFT JOIN hadir h ON p.idpengguna = h.idpengguna
        LEFT JOIN aktiviti a ON h.idaktiviti = a.idaktiviti
        GROUP BY p.idpengguna
        ORDER BY total_point DESC, p.nama ASC";

$result = mysqli_query($db, $sql) or die("Query Error: " . mysqli_error($db));

$rank = 1;
if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        
        $total_p = $row['total_point'] ? $row['total_point'] : 0;
        
        // Logik Status: Jika point > 0, maksudnya dia pernah hadir aktiviti
        if($total_p > 0) {
            $status_text = "Active";
            $status_color = "green";
        } else {
            $status_text = "Inactive";
            $status_color = "red";
        }

        echo "<tr>
                <td align='center'><strong>#$rank</strong></td>
                <td>" . htmlspecialchars($row['nama']) . "</td>
                <td align='center'>
                    <span style='color: $status_color; font-weight: bold;'>$status_text</span>
                </td>
                <td align='center'><strong>$total_p</strong></td>
              </tr>";
        $rank++;
    }
} else {
    echo "<tr><td colspan='4' align='center'>No users found in the system.</td></tr>";
}
?>
</table>

<br>
<div class="no-print">
    <button onclick="window.print()" class="button" style="background-color: #008CBA; color: white;">Print Report</button>
    <a href="index.php" class="button">Back to Dashboard</a>
</div>

<?php include('inc_footer.php'); ?>
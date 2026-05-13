<?php 
include('inc_header.php'); 
semaklevel('admin'); 
?>

<style>
    .report-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; background: white; }
    .report-table th, .report-table td { border: 1px solid #ccc; padding: 12px; text-align: left; }
    .report-table th { background-color: #f8f9fa; color: #333; }
    
    .gender-header { 
        background-color: #007bff; 
        color: white; 
        padding: 15px; 
        margin-top: 25px; 
        border-radius: 5px 5px 0 0; 
        font-size: 1.2em;
    }

    @media print {
        .no-print { display: none; }
        .gender-header { background-color: #eee; color: black; border: 1px solid #ccc; }
    }
</style>

<div class="no-print">
    <h1 style="font-size:25px">User Participation Report</h1>
    <p>Note: This report only lists users who have joined at least one activity.</p>
    
    <button onclick="window.print()" style="background: #28a745; color: white; padding: 10px 10px; border: none; cursor: pointer; border-radius: 4px;">
        Print Report
    </button>
    <a href="urus_senarai_pengguna.php" class="button">Back</a>
    <hr>
</div>

<?php
/**
 * USING INNER JOIN:
 * This specifically matches 'idpengguna' in both tables.
 * If the ID is not in the 'hadir' table, the user is excluded.
 */
$sql = "SELECT p.jantina, p.idpengguna, p.nama, COUNT(h.idpengguna) AS total_joined 
        FROM pengguna p
        INNER JOIN hadir h ON p.idpengguna = h.idpengguna
        GROUP BY p.idpengguna
        ORDER BY p.jantina DESC, p.nama ASC"; 

$result = mysqli_query($db, $sql) or die("SQL Error: " . mysqli_error($db));

$current_gender = null;
$first_table = true;

if(mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        
        // Grouping logic
        if ($current_gender !== $row['jantina']) {
            if (!$first_table) {
                echo "</table>";
            }
            
            $current_gender = $row['jantina'];
            $label = ($current_gender != "") ? $current_gender : "NOT SPECIFIED";
            
            echo "<div class='gender-header'><strong>Gender: $label</strong></div>";
            echo "<table class='report-table'>
                    <tr>
                        <th width='20%'>User ID</th>
                        <th width='60%'>Full Name</th>
                        <th width='20%' style='text-align:center;'>Activities Joined</th>
                    </tr>";
            $first_table = false;
        }

        echo "<tr>
                <td>{$row['idpengguna']}</td>
                <td>" . htmlspecialchars($row['nama']) . "</td>
                <td align='center'><strong>{$row['total_joined']}</strong></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No active participants found (Users with 0 activities are hidden by INNER JOIN).</p>";
}

include('inc_footer.php'); 
?>
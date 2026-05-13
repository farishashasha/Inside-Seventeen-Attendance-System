<?php include('inc_header.php');
semaklevel('user');

if(isset($_GET['id']) && isset($_GET['action'])){
    $idaktiviti = $_GET['id'];
    $action = $_GET['action'];
    $idpengguna = $_SESSION['idpengguna'];

    if($action == 'add'){
        $sql = "INSERT IGNORE INTO hadir (idpengguna, idaktiviti) VALUES ('$idpengguna', '$idaktiviti')";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
        echo "<script> alert('Participation for this activity is succesful.'); </script>";
    
    }elseif($action == 'remove'){
        $sql = "DELETE FROM hadir WHERE idpengguna = $idpengguna AND idaktiviti = $idaktiviti";
        $result = mysqli_query($db, $sql) OR die("<pre>$sql</pre>" . mysqli_error($db));
        echo "<script> alert('Activity has been removed from the record.'); </script>";
    }

}else{
    echo "<script> alert('Parameter GET is not completed.'); </script>";
}
echo "<script>window.location.replace('profil_pengguna.php');</script>";

include('inc_footer.php'); ?>
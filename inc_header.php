<?php include('inc_settings.php');?>
<html>
<head>
    <title>SRK Portal : Inside Seventeen's Attendance System </title>
    <link rel = 'stylesheet' href = 'stail.css'>
    <style> 
        /* Saiz teks ikut tetapan pengguna */
        * { font-size: <?php echo $fontsize; ?>%; }

        /* Susunan Menu Utama (Rapat Kiri) */
        .hmenu ul {
            display: flex;
            justify-content: flex-start; 
            align-items: center;
            flex-wrap: wrap;
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .hmenu li {
            margin-right: 12px; 
            margin-bottom: 8px;
            position: relative; /* Asas untuk kedudukan dropdown */
        }

        /* Gaya Butang Menu */
        .mainmenu {
            white-space: nowrap; 
            display: inline-block;
            text-decoration: none;
            padding: 5px 10px;
        }

        /* --- FIX DROPDOWN ADMIN --- */
        /* Sembunyikan senarai anak (sub-menu) secara asal */
        .hmenu li ul {
            display: none;        
            position: absolute;   /* Supaya dia terapung, tak tolak butang lain */
            top: 100%;            /* Muncul tepat di bawah butang induk */
            left: 0;
            background-color: #cee6f5; 
            border: 1px solid #48abe0;
            box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
            z-index: 1000;        /* Pastikan dia berada di lapisan paling atas */
            min-width: 180px;
            padding: 5px 0;
            border-radius: 5px;
        }

        /* Paparkan dropdown hanya bila mouse sentuh (hover) */
        .hmenu li:hover > ul {
            display: block;
        }

        /* Gaya butang di dalam dropdown */
        .hmenu li ul li {
            display: block;
            margin: 0;
            width: 100%;
        }

        .hmenu li ul li a {
            display: block;
            padding: 10px 15px;
            text-decoration: none;
            color: #000;
            background: none !important; /* Buang shadow butang asal supaya kemas */
            box-shadow: none !important;
            border: none !important;
            text-align: left;
        }

        .hmenu li ul li a:hover {
            background-color: #48abe0 !important;
            color: #fff !important;
        }
    </style>
</head>
<body style="background-color: white;">

<table width='900' align='center' style='height:100%; border:1px dotted black; box-shadow:0 0 55px 15px #48abe0;' cellpadding='10' cellspacing='0' border='0' bgcolor="#cee6f5">
    
    <tr background="imej/new.jpg">
        <td align='center' valign='center' colspan='2' style='height:200px;'>
            <h1 style='font-size:45px; color:#ffffff'><br>Inside Seventeen's <br>Attendance System</h1>
        </td>
    </tr>

    <tr>
        <td align='left' valign='top' colspan='2' style="height:40px">
            <div class="hmenu">
                <ul>
                    <li><a class='mainmenu' href='index.php'>Main Menu</a></li>
                    <li><a class='mainmenu' href='senarai_aktiviti.php'>Activities</a></li>
                    
                    <?php
                    // Jika login sebagai 'user'
                    if($level == 'user'){
                        echo "<li><a class='mainmenu' href='profil_pengguna.php'>My Profile</a></li>";
                    }

                    // Jika login sebagai 'admin'
                    if($level == 'admin'){
                        // Butang Leaderboard Points untuk Admin
                        echo "<li><a class='mainmenu' href='laporan_point.php'>Leaderboard Points</a></li>";
                        
                        // Dropdown Admin Menu
                        echo "<li>
                            <a class='mainmenu' href='#'>Admin's Menu</a>
                            <ul>
                                <li><a class='mainmenu' href='urus_senarai_aktiviti.php'>Manage Activity</a></li>
                                <li><a class='mainmenu' href='urus_senarai_kumpulan.php'>Manage $label_kumpulan</a></li>
                                <li><a class='mainmenu' href='urus_senarai_pengguna.php'>Manage User</a></li>
                                <li><a class='mainmenu' href='urus_import.php'>Import Data</a></li>
                            </ul>
                        </li>";
                    }

                    // Pilihan Login/Logout/Signup
                    if($level == 'visitor'){
                        echo "<li><a class='mainmenu' href='login.php' style='background:lightpink;'>Log in</a></li>
                              <li><a class='mainmenu' href='signup.php' style='background:lightpink;'>Sign up</a></li>";
                    } else {
                        echo "<li><a class='mainmenu' href='logout.php' style='background: pink;'>Log out</a></li>";
                    }
                    ?>
                </ul>
            </div>
        </td>
    </tr>

    <tr>
        <td valign='top' align='center' colspan='2' style="height:40px">
            <?php
            if($level !='visitor'){
                $nama = $_SESSION['nama'];
                echo "<p style='font-size:16px;'>Hi, $nama ($level)</p>";
            }
            ?>
        </td>
    </tr>

    <tr>
        <td colspan='2' valign='top' id='printcontent'>
<?php
require_once('Connections/invconnect.php');
session_start();    

if (isset($_SESSION['Uid'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['uname']) && isset($_POST['upass'])) {

    $uname = trim($_POST['uname']);
    $upass = trim($_POST['upass']);

    if (empty($uname) || empty($upass)) {
        header("Location: login.php?error=1");
        exit();
    }

    $stmt = mysqli_prepare($invconnect, "SELECT id, uname, upass, nama, level FROM pbuser WHERE uname = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "s", $uname);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($upass, $row['upass'])) {
            session_regenerate_id(true);

            $_SESSION['Uid']     = $row['id'];
            $_SESSION['uname']   = $row['uname'];
            $_SESSION['Nama']    = $row['nama'];
            $_SESSION['Level']   = $row['level'];

            // $updateStmt = mysqli_prepare($invconnect, "UPDATE pbuser SET last_login = NOW() WHERE id = ?");
            // mysqli_stmt_bind_param($updateStmt, "i", $row['id']);
            // mysqli_stmt_execute($updateStmt);
            // mysqli_stmt_close($updateStmt);

            // $updateLogin = "UPDATE pbuser SET last_login = NOW() WHERE id = ".$row['id'];
            // mysqli_query($invconnect, $updateLogin);

            $redirect = isset($_SESSION['PrevUrl']) ? $_SESSION['PrevUrl'] : "index.php";
            unset($_SESSION['PrevUrl']); // hapus setelah dipakai
            header("Location: $redirect");
            exit();
        }
    }

    if (empty($uname) || empty($upass)) {
        header("Location: login.php?error=empty");
        exit();
    }
    
}

if (isset($_GET['accesscheck'])) {
    $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}
?>
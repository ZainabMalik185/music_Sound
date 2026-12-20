<?php
session_start();
include "db.php";
include "config.php";

if(isset($_POST['submit'])){
    $rview = clean($_POST['review_text']);

    if(!empty($_POST['username'])) {
        $username = clean($_POST['username']);
    } elseif(isset($_SESSION['user_name'])) {
        $username = $_SESSION['user_name'];
    } else {
        $username = 'Anonymous';
    }

    if(!empty($rview)) {
        $st = $conn->prepare("INSERT INTO reviews(review_text, username) VALUES(?, ?)");
        $st->bind_param("ss", $rview, $username);

        if($st->execute()){
            $st->close();
            header("Location: contact.php?status=submitted");
            exit();
        } else {
            $error_msg = $st->error;
            $st->close();
            header("Location: contact.php?status=error&msg=" . urlencode($error_msg));
            exit();
        }
    } else {
        header("Location: contact.php?status=empty");
        exit();
    }
}

if(isset($_POST['update'])){
    $rw = clean($_POST['review_text']);
    
    if(!empty($_POST['username'])) {
        $username = clean($_POST['username']);
    } elseif(isset($_SESSION['user_name'])) {
        $username = $_SESSION['user_name'];
    } else {
        $username = 'Anonymous';
    }

    if(!empty($rw)) {
        $sts = $conn->prepare("UPDATE reviews SET review_text=? WHERE username=?");
        $sts->bind_param("ss", $rw, $username);

        if($sts->execute()){
            $sts->close();
            header("Location: contact.php?status=updated"); 
            exit();
        } else {
            $error_msg = $sts->error;
            $sts->close();
            header("Location: contact.php?status=error&msg=" . urlencode($error_msg));
            exit();
        }
    } else {
        header("Location: contact.php?status=missing");
        exit();
    }
}

header("Location: contact.php");
exit();
?>
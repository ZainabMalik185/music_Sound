<?php
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "db.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_name'])) {
    echo json_encode(["status" => "error", "message" => "Session expired. Please log in again."]);
    exit();
}

if (isset($_POST['action'])) {
    $action = $_POST['action'];
    $item_id = (int)$_POST['item_id']; 
    $rating = (int)$_POST['rating'];      
    $username = $_SESSION['user_name']; 
    $item_type = trim($_POST['item_type']); 

    try {
        $db_item_name = "Unknown Item";

        if ($item_type === 'music') {

            $name_query = $conn->prepare("SELECT Music FROM music WHERE id = ?");
            if ($name_query) {
                $name_query->bind_param("i", $item_id);
                $name_query->execute();
                $name_res = $name_query->get_result();
                if ($row = $name_res->fetch_assoc()) {
                    $db_item_name = $row['Music']; 
                }
                $name_query->close();
            }
        } elseif ($item_type === 'video') {
            $name_query = $conn->prepare("SELECT Video FROM video WHERE id = ?");
            if ($name_query) {
                $name_query->bind_param("i", $item_id);
                $name_query->execute();
                $name_res = $name_query->get_result();
                if ($row = $name_res->fetch_assoc()) {
                    $db_item_name = $row['Video']; 
                }
                $name_query->close();
            }
        }

    
        if ($action === 'rate') {
        
            $check = $conn->prepare("SELECT rating_id FROM rating WHERE music_name = ? AND username = ? AND item_type = ?");
            if (!$check) {
                throw new Exception("Check Prepare Failed: " . $conn->error);
            }
            
            $check->bind_param("sss", $db_item_name, $username, $item_type);
            $check->execute();
            $result = $check->get_result();

            if ($result->num_rows > 0) {
                echo json_encode(["status" => "error", "message" => "Already rated this item."]);
                $check->close();
                exit();
            }
            $check->close();

            $st = $conn->prepare("INSERT INTO rating (music_name, username, item_type, rating) VALUES (?, ?, ?, ?)");
            if (!$st) {
                throw new Exception("Insert Prepare Failed: " . $conn->error);
            }
            $st->bind_param("sssi", $db_item_name, $username, $item_type, $rating);

            if ($st->execute()) {
                echo json_encode(["status" => "success", "message" => "Rating saved for: " . $db_item_name]);
            } else {
                throw new Exception("Execution Failed: " . $st->error);
            }
            $st->close();
            exit();
        }

        if ($action === 'update') {
            $st = $conn->prepare("UPDATE rating SET rating = ? WHERE music_name = ? AND username = ? AND item_type = ?");
            if (!$st) {
                throw new Exception("Update Prepare Failed: " . $conn->error);
            }
            $st->bind_param("isss", $rating, $db_item_name, $username, $item_type);

            if ($st->execute()) {
                echo json_encode(["status" => "success", "message" => "Rating updated for: " . $db_item_name]);
            } else {
                throw new Exception("Update Execution Failed: " . $st->error);
            }
            $st->close();
            exit();
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "System Crash: " . $e->getMessage()]);
        exit();
    }
} else {
    echo json_encode(["status" => "error", "message" => "Parameters missing."]);
    exit();
}
?>
<?php
include("db.php");

//user is logged in
if (!isset($_SESSION["user_id"])) {
    die("Not logged in!");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id   = $_SESSION["user_id"];
    $company   = $_POST["company"];
    $startDate = $_POST["start_date"];
    $endDate   = $_POST["end_date"];
    $segments  = json_decode($_POST["segments"], true); //segments sent as JSON

    if (!$segments || count($segments) === 0) {
        die("No segments provided.");
    }

    //insert trip
    $sql = "INSERT INTO trips (user_id, company, start_date, end_date) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $user_id, $company, $startDate, $endDate);
    if (!$stmt->execute()) {
        die("Error saving trip: " . $conn->error);
    }
    $trip_id = $stmt->insert_id; //get new trip ID

    //insert each segment
    $sql2 = "INSERT INTO segments (trip_id, transport, fuel, start_location, end_location, distance, mode) 
             VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt2 = $conn->prepare($sql2);

    foreach ($segments as $seg) {
        $transport = $seg["transport"];
        $fuel      = $seg["fuel"] ?? null;
        $startLoc  = $seg["startLoc"];
        $endLoc    = $seg["endLoc"];
        $distance  = $seg["distance"];
        $mode      = $seg["mode"];

        $stmt2->bind_param("issssss", $trip_id, $transport, $fuel, $startLoc, $endLoc, $distance, $mode);
        if (!$stmt2->execute()) {
            die("Error saving segment: " . $conn->error);
        }
    }

    echo "Trip and segments saved successfully!";
}
?>

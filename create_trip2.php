<?php
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login2.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Trip</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f5f7fa;
            color: #2d3748;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: #ffffff;
            min-height: 100vh;
            box-shadow: 0 0 60px rgba(0, 0, 0, 0.05);
        }

        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            padding: 2rem 3rem;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 2rem;
            font-weight: 600;
            margin: 0;
            letter-spacing: -0.025em;
        }

        .header-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-top: 0.25rem;
            font-weight: 400;
        }

        .header-info {
            text-align: right;
            font-size: 0.9rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .form-container {
            padding: 2rem 3rem;
        }

        .form-section {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-bottom: 1.5rem;
        }

        .form-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 8px 8px 0 0;
        }

        .form-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-body {
            padding: 1.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .form-row:last-child {
            margin-bottom: 0;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            display: block;
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            background: white;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        select:focus {
            outline: none;
            border-color: #7bdcb5;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        input[readonly] {
            background-color: #f7fafc;
            cursor: not-allowed;
        }

        .dynamic-fields {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 1.5rem;
            margin: 1rem 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-success {
            background: #10b981;
            color: white;
            padding: 1rem 2rem;
            font-size: 1rem;
        }

        .btn-success:hover {
            background: #059669;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .segments-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            font-size: 0.85rem;
        }

        .segments-table thead {
            background: #f8fafc;
        }

        .segments-table th {
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }

        .segments-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
        }

        .segments-table tbody tr:hover {
            background: #f8fafc;
        }

        .segments-table tbody tr:last-child td {
            border-bottom: none;
        }

        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            border-left: 4px solid;
            font-size: 0.9rem;
        }

        .alert-error {
            background: #fef2f2;
            border-color: #ef4444;
            color: #7f1d1d;
        }

        .submit-section {
            text-align: center;
            margin-top: 2rem;
            padding: 2rem 0;
            border-top: 1px solid #e2e8f0;
        }

        .back-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 968px) {
            .header {
                padding: 1.5rem;
            }

            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .form-container {
                padding: 1.5rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .segments-table th,
            .segments-table td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <div>
                    <h1><i class="fas fa-route"></i> Create New Trip</h1>
                </div>
                <div class="header-info">
                    <div class="user-info">
                        <div class="avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div style="opacity: 0.8; font-size: 0.85rem;"><?php echo $_SESSION["role"]; ?></div>
                            <div style="font-weight: 500;"><?php echo $_SESSION["username"]; ?></div>
                        </div>
                    </div>
                    <div style="opacity: 0.8;">Today: <span id="currentDate"></span></div>
                </div>
            </div>
        </header>

        <div class="form-container">
            <form id="tripForm" method="POST" action="save_trip.php">
                
                <!-- Trip Basic Information -->
                <div class="form-section">
                    <div class="form-header">
                        <h3 class="form-title">
                            <i class="fas fa-info-circle"></i>
                            Trip Information
                        </h3>
                    </div>
                    <div class="form-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="company">Company:</label>
                                <select name="company" id="company">
                                    <option value="Stenta Film">Stenta Film</option>
                                    <option value="Multi Film">Multi Film</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="start_date">Start Date:</label>
                                <input type="date" name="start_date" id="start_date" required>
                            </div>
                            <div class="form-group">
                                <label for="end_date">End Date:</label>
                                <input type="date" name="end_date" id="end_date" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Segments -->
                <div class="form-section">
                    <div class="form-header">
                        <h3 class="form-title">
                            <i class="fas fa-plus-circle"></i>
                            Add Transportation Segments
                        </h3>
                    </div>
                    <div class="form-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="transport">Transportation Type:</label>
                                <select id="transport" onchange="toggleInputs()">
                                    <option value="Car">Car</option>
                                    <option value="Grab">Grab</option>
                                    <option value="Taxi">Taxi</option>
                                    <option value="Van">Van</option>
                                    <option value="Motorbike">Motorbike</option>
                                    <option value="Bus">Bus</option>
                                    <option value="Train">Train</option>
                                    <option value="Ferry">Ferry</option>
                                    <option value="Airplane">Airplane</option>
                                </select>
                            </div>
                        </div>

                        <div class="dynamic-fields">
                            <div id="extraDiv"></div>
                            
                            <div class="form-row">
                                <div class="form-group" id="startDiv"></div>
                                <div class="form-group" id="endDiv"></div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label id="distanceLabel">Distance (KM):</label>
                                    <input type="text" id="distance" placeholder="Enter distance">
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary" onclick="addSegment()">
                            <i class="fas fa-plus"></i>
                            Add Segment
                        </button>
                    </div>
                </div>

                <!-- Trip Segments Table -->
                <div class="form-section">
                    <div class="form-header">
                        <h3 class="form-title">
                            <i class="fas fa-list"></i>
                            Trip Segments
                        </h3>
                    </div>
                    <div class="form-body">
                        <table class="segments-table" id="tripTable">
                            <thead>
                                <tr>
                                    <th>Transportation</th>
                                    <th>Fuel Type</th>
                                    <th>Start Location</th>
                                    <th>End Location</th>
                                    <th>Distance/Cost/Time</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                <!-- Hidden field for segments data -->
                <input type="hidden" name="segments" id="segmentsInput">

                <!-- Submit Button -->
                <div class="submit-section">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i>
                        Save Trip
                    </button>
                </div>
            </form>

            <div class="back-link">
                <a href="homepage2.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Homepage
                </a>
            </div>
        </div>
    </div>

<script>
    const flightDistances = {
        "KUL-AEX" : 15937,
        "KUL-AOR" : 409,
        "KUL-BKK" : 1222,
        "KUL-BML" : 14706,
        "KUL-GRU" : 15892,
        "KUL-PUS" : 4571,
        "KUL-PKX" : 4350,
        "KUL-CMB" : 2467,
        "KUL-DAC" : 2643,
        "KUL-DXB" : 5549,
        "KUL-GVA" : 10217,
        "KUL-SGN" : 1051,
        "KUL-HYD" : 3006,
        "KUL-ISL" : 8377,
        "KUL-CGK" : 1129,
        "KUL-JHB" : 250,
        "KUL-KHH" : 2984,
        "KUL-CCU" : 2636,
        "KUL-LHR" : 10605,
        "KUL-LUX" : 10170,
        "KUL-MNL" : 2490,
        "KUL-KNO" : 350,
        "KUL-BOM" : 3621,
        "KUL-KTM" : 3274,
        "KUL-PDG" : 430,
        "KUL-PEN" : 323.9,
        "KUL-PNH" : 1038,
        "KUL-SSX" : 7770,
        "KUL-ICN" : 4613,
        "KUL-SZX" : 2559.6,
        "KUL-SIN" : 298,
        "KUL-SZB" : 46.2,
        "KUL-SUB" : 1667,
        "KUL-TNN" : 3003,
        "KUL-TPE" : 3246,
        "KUL-NRT" : 5402.7,
        "KUL-EVN" : 7082,
        "KUL-YIA" : 1504,
        "ADB-CPH" : 2209,
        "BLR-BOM" : 834,
        "BML-DUS" : 5577,
        "CPH-LHR" : 980,
        "DAD-BKK" : 843,
        "DXB-ADB" : 3018,
        "DXB-AEX" : 12859,
        "DXB-GVA" : 4925.6,
        "DXB-AMM" : 2024,
        "GVA-CHP" : 1139,
        "GVA-CDG" : 408.2,
        "GVA-LHR" : 755.1,
        "SGN-DAD" : 605,
        "SGN-BKK" : 716.2,
        "HYD-BLR" : 454,
        "IPH-JBH" : 330,
        "ISL-SSX" : 629,
        "ISL-ATH" : 538,
        "CGK-SUB" : 691.8,
        "ICN-HIN" : 302,
        "LHR-DXB" : 5504.7,
        "CDG-SSX" : 2758,
        "CDG-DXB" : 5245.2,
        "SSX-SKG" : 1123,
        "SSX-KIV" : 861,
        "SSX-EVN" : 694,
        "ICN-PUS" : 339,
        "SIN-SUB" : 1377,
        "SOF-EVN" : 1768,
        "SKG-SOF" : 245,
        "VTE-BKK" : 514.8,
        "EVN-DXB" : 1945,
        "EVN-ISL" : 1318
    };

    const airports = {
        "AEX" : "Alexandria (AEX)",
        "AOR" : "Alor Setar (AOR)",
        "AMM" : "Amman (AMM)",
        "BLR" : "Bangalore (BLR)",
        "BKK" : "Bangkok (BKK)",
        "BML" : "Berlin (BML)",
        "GRU" : "Brazil (GRU)",
        "PUS" : "Busan (PUS)",
        "PKX" : "China (PKX)",
        "CMB" : "Colombo (CMB)",
        "CPH" : "Copenhagen (CPH)",
        "DAD" : "Danang (DAD)",
        "DAC" : "Dhaka (DAC)",
        "DXB" : "Dubai (DXB)",
        "DUS" : "Dusseldorf (DUS)",
        "GVA" : "Geneva (GVA)",
        "ATH" : "Greece (ATH)",
        "SGN" : "Ho Chi Mihn (SGN)",
        "HYD" : "Hyderabad (HYD)",
        "IPH" : "Ipoh (IPH)",
        "ISL" : "Istanbul (ISL)",
        "ADB" : "Izmir (ADB)",
        "CGK" : "Jakarta (CGK)",
        "JHB" : "JB (JHB)",
        "KHH" : "Kaohsiung (KHH)",
        "CCU" : "Kolkata (CCU)",
        "ICN" : "Korea (ICN)",
        "KUL" : "Kuala Lumpur (KUL)",
        "LHR" : "London (LHR)",
        "LUX" : "Luxembourg (LUX)",
        "MNL" : "Manila (MNL)",
        "KNO" : "Medan (KNO)",
        "KIV" : "Moldova (KIV)",
        "BOM" : "Mumbai (BOM)",
        "KTM" : "Nepal (KTM)",
        "PDG" : "Padang (PDG)",
        "CDG" : "Paris (CDG)",
        "PEN" : "Penang (PEN)",
        "PNH" : "Phnom Penh (PNH)",
        "HIN" : "Sacheon (HIN)",
        "SSX" : "Samsun (SSX)",
        "ICN" : "Seoul (ICN)",
        "SZX" : "Shenzhen (SZX)",
        "SIN" : "Singapore (SIN)",
        "SOF" : "Sofia (SOF)",
        "SZB" : "Subang (SZB)",
        "SUB" : "Surabaya (SUB)",
        "TNN" : "Tainan (TNN)",
        "TPE" : "Taipei (TPE)",
        "SKG" : "Thessaloniko (SKG)",
        "NRT" : "Tokyo (NRT)",
        "EVN" : "Yerevan (EVN)",
        "YIA" : "Yogyakarta (YIA)"
    };

    let segments = [];

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        updateCurrentDate();
        toggleInputs();
    });

    function updateCurrentDate() {
        const today = new Date().toLocaleDateString('en-MY', { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        });
        document.getElementById('currentDate').textContent = today;
    }

    function toggleInputs() {
        const transport = document.getElementById("transport").value;
        const startDiv = document.getElementById("startDiv");
        const endDiv = document.getElementById("endDiv");
        const extraDiv = document.getElementById("extraDiv");
        const distanceField = document.getElementById("distance");
        const distanceLabel = document.getElementById("distanceLabel");

        startDiv.innerHTML = "";
        endDiv.innerHTML = "";
        extraDiv.innerHTML = "";

        if (["Car","Grab","Taxi","Van"].includes(transport)) {
            extraDiv.innerHTML = `
                <div class="form-row">
                    <div class="form-group">
                        <label for="fuel">Fuel Type:</label>
                        <select id="fuel">
                            <option value="Petrol">Petrol</option>
                            <option value="Diesel">Diesel</option>
                            <option value="EV">EV</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="inputMode">Input Mode:</label>
                        <select id="inputMode" onchange="toggleDistanceInput()">
                            <option value="KM">Distance (KM)</option>
                            <option value="RM">Cost (RM)</option>
                        </select>
                    </div>
                </div>
            `;
            startDiv.innerHTML = `<label for="startLoc">Start Location:</label><input type="text" id="startLoc" placeholder="Enter start location">`;
            endDiv.innerHTML = `<label for="endLoc">End Location:</label><input type="text" id="endLoc" placeholder="Enter end location">`;
            distanceField.readOnly = false;
            distanceLabel.innerText = "Distance (KM):";

        } else if (transport === "Motorbike") {
            extraDiv.innerHTML = `
                <div class="form-row">
                    <div class="form-group">
                        <label for="inputMode">Input Mode:</label>
                        <select id="inputMode" onchange="toggleDistanceInput()">
                            <option value="KM">Distance (KM)</option>
                            <option value="RM">Cost (RM)</option>
                        </select>
                    </div>
                </div>
            `;
            startDiv.innerHTML = `<label for="startLoc">Start Location:</label><input type="text" id="startLoc" placeholder="Enter start location">`;
            endDiv.innerHTML = `<label for="endLoc">End Location:</label><input type="text" id="endLoc" placeholder="Enter end location">`;
            distanceLabel.innerText = "Distance (KM):";
            distanceField.readOnly = false;

        } else if (transport === "Bus") {
            startDiv.innerHTML = `<label for="startLoc">Start Location:</label><input type="text" id="startLoc" placeholder="Enter start location">`;
            endDiv.innerHTML = `<label for="endLoc">End Location:</label><input type="text" id="endLoc" placeholder="Enter end location">`;
            distanceLabel.innerText = "Distance (KM):";
            distanceField.readOnly = false;

        } else if (["Train","Ferry"].includes(transport)) {
            startDiv.innerHTML = `<label for="startLoc">Start Location:</label><input type="text" id="startLoc" placeholder="Enter start location">`;
            endDiv.innerHTML = `<label for="endLoc">End Location:</label><input type="text" id="endLoc" placeholder="Enter end location">`;
            distanceLabel.innerText = "Travelling Time (minutes):";
            distanceField.placeholder = "Enter time in minutes";
            distanceField.readOnly = false;

        } else if (transport === "Airplane") {
            startDiv.innerHTML = `<label for="startLoc">Start Location:</label>
                <select id="startLoc" onchange="updateDistance()">
                    ${Object.entries(airports).map(([code,name]) => `<option value="${code}">${name}</option>`).join("")}
                </select>`;
            endDiv.innerHTML = `<label for="endLoc">End Location:</label>
                <select id="endLoc" onchange="updateDistance()">
                    ${Object.entries(airports).map(([code,name]) => `<option value="${code}">${name}</option>`).join("")}
                </select>`;
            distanceLabel.innerText = "Distance (KM):";
            distanceField.readOnly = true;
        }

        // Clear distance field when transport changes
        distanceField.value = "";
        
        // Update distance for airplane if both locations are selected
        if (transport === "Airplane") {
            updateDistance();
        }
    }

    function toggleDistanceInput() {
        const mode = document.getElementById("inputMode").value;
        const label = document.getElementById("distanceLabel");
        const field = document.getElementById("distance");
        
        if (mode === "KM") {
            label.innerText = "Distance (KM):";
            field.placeholder = "Enter distance in kilometers";
        } else {
            label.innerText = "Cost (RM):";
            field.placeholder = "Enter cost in Malaysian Ringgit";
        }
    }

    function updateDistance() {
        const start = document.getElementById("startLoc").value;
        const end = document.getElementById("endLoc").value;
        const key = `${start}-${end}`;
        
        if (flightDistances[key]) {
            document.getElementById("distance").value = flightDistances[key];
        } else {
            document.getElementById("distance").value = "";
        }
    }

    function addSegment() {
        let transport = document.getElementById("transport").value;
        let startLoc = document.getElementById("startLoc") ? document.getElementById("startLoc").value : "";
        let endLoc = document.getElementById("endLoc") ? document.getElementById("endLoc").value : "";
        let distance = document.getElementById("distance").value;
        let fuel = document.getElementById("fuel") ? document.getElementById("fuel").value : "";
        let mode = document.getElementById("inputMode") ? document.getElementById("inputMode").value : "";

        if (!startLoc || !endLoc || !distance) {
            showAlert("Please fill all required fields!", "error");
            return;
        }

        let segment = { transport, fuel, startLoc, endLoc, distance, mode };
        segments.push(segment);

        let tableBody = document.querySelector("#tripTable tbody");

        let distanceDisplay = "";
        if (["Train","Ferry"].includes(transport)) {
            distanceDisplay = distance + " MIN";
        } else if (mode === "RM") {
            distanceDisplay = "RM " + distance;
        } else {
            distanceDisplay = distance + " KM";
        }

        // For airplane, show airport names instead of codes
        let startDisplay = startLoc;
        let endDisplay = endLoc;
        if (transport === "Airplane") {
            startDisplay = airports[startLoc] || startLoc;
            endDisplay = airports[endLoc] || endLoc;
        }

        let row = `<tr>
            <td>${transport}</td>
            <td>${fuel || "-"}</td>
            <td>${startDisplay}</td>
            <td>${endDisplay}</td>
            <td>${distanceDisplay}</td>
        </tr>`;
        tableBody.innerHTML += row;

        document.getElementById("segmentsInput").value = JSON.stringify(segments);

        // Clear form after adding segment
        clearSegmentForm();
    }

    function clearSegmentForm() {
        if (document.getElementById("startLoc")) {
            document.getElementById("startLoc").value = "";
        }
        if (document.getElementById("endLoc")) {
            document.getElementById("endLoc").value = "";
        }
        document.getElementById("distance").value = "";
    }

    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());

        // Create new alert
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.innerHTML = `
            <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 'info-circle'}"></i>
            ${message}
        `;

        // Insert after the dynamic fields
        const dynamicFields = document.querySelector('.dynamic-fields');
        dynamicFields.parentNode.insertBefore(alert, dynamicFields.nextSibling);

        // Auto remove after 5 seconds
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }

    // Initialize the form
    toggleInputs();
</script>
</body>
</html>
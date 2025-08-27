<?php
include("db.php");
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Fetch all segments with trip details for the logged-in user
$sql = "SELECT t.id as trip_id, t.company, t.start_date, t.end_date,
               s.id as segment_id, s.transport, s.fuel, s.start_location, s.end_location, s.distance, s.mode
        FROM trips t
        JOIN segments s ON t.id = s.trip_id
        WHERE t.user_id = ?
        ORDER BY t.start_date DESC, s.id ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();

// Group by trip_id to know how many rows per trip
$trips = [];
while ($row = $result->fetch_assoc()) {
    $trips[$row['trip_id']]['trip'] = [
        'company' => $row['company'],
        'start_date' => $row['start_date'],
        'end_date' => $row['end_date']
    ];
    $trips[$row['trip_id']]['segments'][] = $row;
}

// Airport codes mapping for display
$airports = [ 
        "AEX" => "Alexandria (AEX)",
        "AOR" => "Alor Setar (AOR)",
        "AMM" => "Amman (AMM)",
        "BLR" => "Bangalore (BLR)",
        "BKK" => "Bangkok (BKK)",
        "BML" => "Berlin (BML)",
        "GRU" => "Brazil (GRU)",
        "PUS" => "Busan (PUS)",
        "PKX" => "China (PKX)",
        "CMB" => "Colombo (CMB)",
        "CPH" => "Copenhagen (CPH)",
        "DAD" => "Danang (DAD)",
        "DAC" => "Dhaka (DAC)",
        "DXB" => "Dubai (DXB)",
        "DUS" => "Dusseldorf (DUS)",
        "GVA" => "Geneva (GVA)",
        "ATH" => "Greece (ATH)",
        "SGN" => "Ho Chi Mihn (SGN)",
        "HYD" => "Hyderabad (HYD)",
        "IPH" => "Ipoh (IPH)",
        "ISL" => "Istanbul (ISL)",
        "ADB" => "Izmir (ADB)",
        "CGK" => "Jakarta (CGK)",
        "JHB" => "JB (JHB)",
        "KHH" => "Kaohsiung (KHH)",
        "CCU" => "Kolkata (CCU)",
        "ICN" => "Korea (ICN)",
        "KUL" => "Kuala Lumpur (KUL)",
        "LHR" => "London (LHR)",
        "LUX" => "Luxembourg (LUX)",
        "MNL" => "Manila (MNL)",
        "KNO" => "Medan (KNO)",
        "KIV" => "Moldova (KIV)",
        "BOM" => "Mumbai (BOM)",
        "KTM" => "Nepal (KTM)",
        "PDG" => "Padang (PDG)",
        "CDG" => "Paris (CDG)",
        "PEN" => "Penang (PEN)",
        "PNH" => "Phnom Penh (PNH)",
        "HIN" => "Sacheon (HIN)",
        "SSX" => "Samsun (SSX)",
        "ICN" => "Seoul (ICN)",
        "SZX" => "Shenzhen (SZX)",
        "SIN" => "Singapore (SIN)",
        "SOF" => "Sofia (SOF)",
        "SZB" => "Subang (SZB)",
        "SUB" => "Surabaya (SUB)",
        "TNN" => "Tainan (TNN)",
        "TPE" => "Taipei (TPE)",
        "SKG" => "Thessaloniko (SKG)",
        "NRT" => "Tokyo (NRT)",
        "EVN" => "Yerevan (EVN)",
        "YIA" => "Yogyakarta (YIA)"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Trips</title>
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
            max-width: 1400px;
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

        .content-container {
            padding: 2rem 3rem;
        }

        .trips-section {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-bottom: 1.5rem;
        }

        .section-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 8px 8px 0 0;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-body {
            padding: 1.5rem;
        }

        .trips-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            font-size: 0.85rem;
        }

        .trips-table thead {
            background: #f8fafc;
        }

        .trips-table th {
            padding: 1rem 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }

        .trips-table td {
            padding: 0.875rem 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
            vertical-align: top;
        }

        .trips-table tbody tr {
            background: white;
        }

        .trips-table tbody tr:last-child td {
            border-bottom: none;
        }

        .trip-group {
            
        }

        .trip-info {
            font-weight: 500;
            color: #1e293b;
        }

        .fuel-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .fuel-petrol { background: #fef3c7; color: #92400e; }
        .fuel-diesel { background: #f3f4f6; color: #374151; }
        .fuel-ev { background: #dcfce7; color: #166534; }
        .fuel-hybrid { background: #ddd6fe; color: #5b21b6; }

        .sequence-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            background: white;
            color: #2d3748;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .date-text {
            font-size: 0.8rem;
            color: #64748b;
        }

        .no-trips {
            text-align: center;
            padding: 3rem;
            color: #64748b;
        }

        .no-trips i {
            font-size: 3rem;
            color: #cbd5e1;
            margin-bottom: 1rem;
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

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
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

        .back-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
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

            .content-container {
                padding: 1.5rem;
            }

            .trips-table {
                font-size: 0.8rem;
            }

            .trips-table th,
            .trips-table td {
                padding: 0.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .trips-table th:nth-child(3),
            .trips-table td:nth-child(3),
            .trips-table th:nth-child(6),
            .trips-table td:nth-child(6) {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <div>
                    <h1><i class="fas fa-history"></i> View Trips</h1>
                </div>
                <div class="header-info">
                    <div class="user-info">
                        <div class="avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div style="opacity: 0.8; font-size: 0.85rem;">User</div>
                            <div style="font-weight: 500;"><?php echo $_SESSION["username"]; ?></div>
                        </div>
                    </div>
                    <div style="opacity: 0.8;">Today: <span id="currentDate"></span></div>
                </div>
            </div>
        </header>

        <div class="content-container">
            <?php if (!empty($trips)): ?>

                <!-- Trips Table Section -->
                <div class="trips-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="fas fa-list"></i>
                            All Trip Records
                        </h3>
                    </div>
                    <div class="section-body">
                        <div style="overflow-x: auto;">
                            <table class="trips-table">
                                <thead>
                                    <tr>
                                        <th>Company</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Sequence</th>
                                        <th>Transportation</th>
                                        <th>Fuel Type</th>
                                        <th>Start Location</th>
                                        <th>End Location</th>
                                        <th>Distance / Cost / Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($trips as $trip_id => $data): 
                                        $trip = $data['trip'];
                                        $segments = $data['segments'];
                                        $rowspan = count($segments);
                                    ?>
                                        <?php foreach ($segments as $index => $seg): ?>
                                            <tr class="<?= $index === 0 ? 'trip-group' : '' ?>">
                                                <?php if ($index === 0): ?>
                                                    <td rowspan="<?= $rowspan ?>" class="trip-info">
                                                        <span class="company-badge">
                                                            <?= htmlspecialchars($trip['company']) ?>
                                                        </span>
                                                    </td>
                                                    <td rowspan="<?= $rowspan ?>" class="trip-info">
                                                        <div><?= date('d/m/Y', strtotime($trip['start_date'])) ?></div>
                                                        <div class="date-text"><?= date('D', strtotime($trip['start_date'])) ?></div>
                                                    </td>
                                                    <td rowspan="<?= $rowspan ?>" class="trip-info">
                                                        <div><?= date('d/m/Y', strtotime($trip['end_date'])) ?></div>
                                                        <div class="date-text"><?= date('D', strtotime($trip['end_date'])) ?></div>
                                                    </td>
                                                <?php endif; ?>
                                                <td>
                                                    <span class="sequence-badge"><?= $index + 1 ?></span>
                                                </td>
                                                <td>
                                                    <span class="transport-badge">
                                                        <?= htmlspecialchars($seg['transport']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($seg['fuel']): ?>
                                                        <span class="fuel-badge fuel-<?= strtolower($seg['fuel']) ?>">
                                                            <?= htmlspecialchars($seg['fuel']) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $startDisplay = htmlspecialchars($seg['start_location']);
                                                        if ($seg['transport'] === 'Airplane' && isset($airports[$seg['start_location']])) {
                                                            $startDisplay = htmlspecialchars($airports[$seg['start_location']]);
                                                        }
                                                        echo $startDisplay;
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        $endDisplay = htmlspecialchars($seg['end_location']);
                                                        if ($seg['transport'] === 'Airplane' && isset($airports[$seg['end_location']])) {
                                                            $endDisplay = htmlspecialchars($airports[$seg['end_location']]);
                                                        }
                                                        echo $endDisplay;
                                                    ?>
                                                </td>
                                                <td>
                                                    <td>
                                                    <?php if ($seg['mode'] === "MINS"): ?>
                                                        <span style="color: #059669; font-weight: 600;">
                                                            <?= htmlspecialchars($seg['distance']) ?> MINS
                                                        </span>
                                                    <?php elseif ($seg['mode'] === "RM"): ?>
                                                        <span style="color: #dc9626ff; font-weight: 600;">
                                                            RM <?= htmlspecialchars($seg['distance']) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span style="color: #5d9afbff; font-weight: 600;">
                                                            <?= htmlspecialchars($seg['distance']) ?> KM
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="trips-section">
                    <div class="section-body">
                        <div class="no-trips">
                            <i class="fas fa-route"></i>
                            <h3>No Trip History Available</h3>
                            <div style="margin-top: 1.5rem;">
                                <a href="create_trip2.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                    Create Your First Trip
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="back-link">
                <a href="homepage2.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Homepage
                </a>
            </div>
        </div>
    </div>

    <script>
        // Update current date
        function updateCurrentDate() {
            const today = new Date().toLocaleDateString('en-MY', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            document.getElementById('currentDate').textContent = today;
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            updateCurrentDate();
        });
    </script>
</body>
</html>
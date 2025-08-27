<?php
include("db.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    header("Location: login2.php");
    exit();
}

// Fetch all trips and segments by users only
$sql = "SELECT u.username, t.id AS trip_id, t.company, t.start_date, t.end_date,
               s.transport, s.fuel, s.start_location, s.end_location, s.distance, s.mode, s.id as segment_id
        FROM users u
        LEFT JOIN trips t ON u.id = t.user_id
        LEFT JOIN segments s ON t.id = s.trip_id
        WHERE u.role != 'admin'
        ORDER BY u.username, t.start_date, s.id";

$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $username   = $row['username'];
        $start_date = $row['start_date'];
        $data[$username][$start_date][] = $row;
    }
}

// Count total users and trips
$totalUsers = count($data);
$totalTrips = 0;
foreach ($data as $userTrips) {
    $totalTrips += count($userTrips);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users Trip History</title>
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
        
        .main-content {
            padding: 2rem 3rem;
        }

        .user-section {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .user-header {
            background: #f8fafc;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }

        .user-badge {
            background: #3b82f6;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .trips-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 0.85rem;
        }

        .trips-table thead {
            background: #f8fafc;
        }

        .trips-table th {
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }

        .trips-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
        }

        .trips-table tbody tr:hover {
            background: #f8fafc;
        }

        .trips-table tbody tr:last-child td {
            border-bottom: none;
        }

        .date-cell {
            background: #f1f5f9;
            font-weight: 600;
            color: #1e293b;
            vertical-align: middle;
            text-align: center;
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

        .no-data {
            text-align: center;
            padding: 3rem;
            color: #6b7280;
            font-style: italic;
        }

        .no-data i {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .back-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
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

        .search-section {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-bottom: 2rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .search-box {
            width: 100%;
            max-width: 400px;
            padding: 0.75rem 1rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .search-box:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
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

            .main-content {
                padding: 1.5rem;
            }

            .trips-table {
                font-size: 0.8rem;
            }

            .trips-table th,
            .trips-table td {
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
                    <h1><i class="fas fa-chart-line"></i> All Users Trip History</h1>
                </div>
                <div class="header-info">
                    <div class="user-info">
                        <div class="avatar">
                            <i class="fas fa-user-shield"></i>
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

        <div class="main-content">
            <!-- Search Section -->
            <div class="search-section">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <i class="fas fa-search" style="color: #6b7280;"></i>
                    <input type="text" id="searchBox" class="search-box" placeholder="Search by username, location, or transport type..." onkeyup="filterTrips()">
                </div>
            </div>

            <?php if (empty($data)): ?>
                <div class="no-data">
                    <div>
                        <i class="fas fa-inbox"></i>
                        <h3>No Trips Found</h3>
                        <p>No trip data is currently available for users.</p>
                    </div>
                </div>
            <?php else: ?>
                <div id="tripsContainer">
                    <?php foreach ($data as $username => $dates): ?>
                        <div class="user-section" data-username="<?= strtolower($username) ?>">
                            <div class="user-header">
                                <i class="fas fa-user"></i>
                                <h2 class="user-title"><?= htmlspecialchars($username) ?></h2>
                                <span class="user-badge"><?= count($dates) ?> trip<?= count($dates) > 1 ? 's' : '' ?></span>
                            </div>
                            
                            <table class="trips-table">
                                <thead>
                                    <tr>
                                        <th style="width: 140px;">Trip Duration</th>
                                        <th style="width: 100px;">Company</th>
                                        <th style="width: 60px;">Step</th>
                                        <th style="width: 100px;">Transport</th>
                                        <th style="width: 80px;">Fuel</th>
                                        <th>Start Location</th>
                                        <th>End Location</th>
                                        <th style="width: 120px;">Distance/Cost/Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($dates as $date => $segments): ?>
                                        <?php 
                                            $rowspan = count($segments);
                                            $first = true;
                                            $step = 1;
                                            foreach ($segments as $seg): 
                                        ?>
                                            <tr data-transport="<?= strtolower($seg['transport'] ?: '') ?>" 
                                                data-location="<?= strtolower($seg['start_location'] . ' ' . $seg['end_location']) ?>">
                                                <?php if ($first): ?>
                                                    <td rowspan="<?= $rowspan ?>" class="date-cell">
                                                        <div style="font-size: 0.8rem; opacity: 0.8;">
                                                            <?= date('M d', strtotime($seg['start_date'])) ?>
                                                        </div>
                                                        <div style="font-size: 0.9rem; font-weight: 600;">
                                                            →
                                                        </div>
                                                        <div style="font-size: 0.8rem; opacity: 0.8;">
                                                            <?= date('M d, Y', strtotime($seg['end_date'])) ?>
                                                        </div>
                                                    </td>
                                                    <?php $first = false; ?>
                                                <?php endif; ?>
                                                
                                                <td><?= htmlspecialchars($seg['company'] ?: "-") ?></td>
                                                <td><span><?= $step++ ?></span></td>
                                                <td>
                                                    <?php if ($seg['transport']): ?>
                                                        <span class="transport-badge transport-<?= strtolower(str_replace(' ', '', $seg['transport'])) ?>">
                                                            <?= htmlspecialchars($seg['transport']) ?>
                                                        </span>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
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
                                                <td><?= htmlspecialchars($seg['start_location'] ?: "-") ?></td>
                                                <td><?= htmlspecialchars($seg['end_location'] ?: "-") ?></td>
                                                <td>
                                                    <?php if ($seg['mode'] === "MIN"): ?>
                                                        <span style="color: #059669; font-weight: 600;">
                                                            <?= htmlspecialchars($seg['distance']) ?> MIN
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
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="back-link">
                <a href="admin_home2.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Admin Dashboard
                </a>
            </div>
        </div>
    </div>

    <script>
        // Update current date
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toLocaleDateString('en-MY', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            document.getElementById('currentDate').textContent = today;
        });

        // Search trips function
        function filterTrips() {
            const searchTerm = document.getElementById('searchBox').value.toLowerCase();
            const userSections = document.querySelectorAll('.user-section');
            
            userSections.forEach(section => {
                const username = section.dataset.username;
                const rows = section.querySelectorAll('tbody tr');
                let hasVisibleRows = false;
                
                // Check if username matches
                const usernameMatches = username.includes(searchTerm);
                
                rows.forEach(row => {
                    const transport = row.dataset.transport || '';
                    const location = row.dataset.location || '';
                    
                    const matches = usernameMatches || 
                                   transport.includes(searchTerm) || 
                                   location.includes(searchTerm);
                    
                    if (matches) {
                        row.style.display = '';
                        hasVisibleRows = true;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Show/hide entire user section based on matches
                section.style.display = hasVisibleRows || usernameMatches ? '' : 'none';
            });
        };
    </script>
</body>
</html>
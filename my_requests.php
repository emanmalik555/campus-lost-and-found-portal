<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM reports WHERE user_id = ? ORDER BY created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$items = [];

while ($item = mysqli_fetch_assoc($result)) {
    $items[] = $item;
}

$totalReports = count($items);
$lostCount = 0;
$foundCount = 0;

foreach ($items as $item) {
    if ($item['report_type'] === 'Lost') {
        $lostCount++;
    } else {
        $foundCount++;
    }
}

/* FIND POSSIBLE MATCHES */

function findMatches($conn, $item, $user_id) {

    $matches = [];

    $category = $item['category'];
    $name = "%" . trim($item['item_name']) . "%";
    $location = $item['location'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM reports
         WHERE report_type = 'Found'
         AND (user_id IS NULL OR user_id <> ?)
         AND (
             category = ?
             OR item_name LIKE ?
             OR location = ?
         )
         ORDER BY created_at DESC
         LIMIT 5"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "isss",
        $user_id,
        $category,
        $name,
        $location
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    while ($match = mysqli_fetch_assoc($result)) {
        $matches[] = $match;
    }

    return $matches;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Dashboard | Campus Lost & Found</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        .dashboard {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .dashboard-btn {
            display: inline-block;
            padding: 12px 20px;
            background: #07545a;
            color: white;
            border-radius: 8px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card,
        .report-card,
        .match-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px #00000012;
        }

        .stat-card h2 {
            color: #07545a;
            font-size: 30px;
            margin: 8px 0;
        }

        .report-card {
            margin-bottom: 22px;
        }

        .report-card h3,
        .match-card h4 {
            color: #07545a;
            margin-top: 0;
        }

        .report-image,
        .match-image {
            width: 120px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #e8f3ed;
            color: #168b68;
            font-weight: bold;
        }

        .matches-section {
            margin-top: 25px;
            padding: 18px;
            background: #eef6f1;
            border-radius: 12px;
        }

        .matches-section h3 {
            color: #07545a;
        }

        .match-card {
            margin: 12px 0;
            border-left: 5px solid #168b68;
        }

        .match-label {
            display: inline-block;
            background: #e0f2e8;
            color: #08734f;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .no-match {
            color: #647782;
            padding: 12px;
            background: white;
            border-radius: 8px;
        }

        .empty-message {
            background: white;
            padding: 30px;
            text-align: center;
            border-radius: 12px;
        }

        @media (max-width: 650px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .dashboard {
                margin: 15px auto;
            }
        }

    </style>

</head>

<body>

<div class="dashboard">

    <div class="dashboard-header">

        <div>
            <h1>My Dashboard</h1>

            <p>
                Welcome,
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
            </p>

            <p>Track your reports and discover possible item matches.</p>
        </div>

        <a href="index.php" class="dashboard-btn">
            + Submit New Report
        </a>

    </div>

    <div class="stats">

        <div class="stat-card">
            <p>Total Reports</p>
            <h2><?php echo $totalReports; ?></h2>
        </div>

        <div class="stat-card">
            <p>Lost Items</p>
            <h2><?php echo $lostCount; ?></h2>
        </div>

        <div class="stat-card">
            <p>Found Items</p>
            <h2><?php echo $foundCount; ?></h2>
        </div>

    </div>

    <h2>My Submitted Reports</h2>

    <?php if ($totalReports > 0): ?>

        <?php foreach ($items as $item): ?>

            <div class="report-card">

                <?php if (!empty($item['item_image'])): ?>

                    <img
                        class="report-image"
                        src="<?php echo htmlspecialchars($item['item_image']); ?>"
                        alt="Reported item"
                    >

                <?php endif; ?>

                <h3>
                    <?php echo htmlspecialchars($item['item_name']); ?>
                </h3>

                <p>
                    <strong>Report Type:</strong>
                    <?php echo htmlspecialchars($item['report_type']); ?>
                </p>

                <p>
                    <strong>Category:</strong>
                    <?php echo htmlspecialchars($item['category']); ?>
                </p>

                <p>
                    <strong>Location:</strong>
                    <?php echo htmlspecialchars($item['location']); ?>
                </p>

                <p>
                    <strong>Date:</strong>
                    <?php echo htmlspecialchars($item['item_date']); ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status">
                        <?php echo htmlspecialchars($item['status']); ?>
                    </span>
                </p>

                <?php if ($item['report_type'] === 'Lost'): ?>

                    <?php
                    $possibleMatches = findMatches($conn, $item, $user_id);
                    ?>

                    <div class="matches-section">

                        <h3>🔍 Possible Found Item Matches</h3>

                        <?php if (count($possibleMatches) > 0): ?>

                            <p>
                                We found some items that may match your lost item.
                            </p>

                            <?php foreach ($possibleMatches as $match): ?>

                                <div class="match-card">

                                    <span class="match-label">
                                        Possible Match
                                    </span>

                                    <?php if (!empty($match['item_image'])): ?>

                                        <br>

                                        <img
                                            class="match-image"
                                            src="<?php echo htmlspecialchars($match['item_image']); ?>"
                                            alt="Found item"
                                        >

                                    <?php endif; ?>

                                    <h4>
                                        <?php echo htmlspecialchars($match['item_name']); ?>
                                    </h4>

                                    <p>
                                        <strong>Category:</strong>
                                        <?php echo htmlspecialchars($match['category']); ?>
                                    </p>

                                    <p>
                                        <strong>Location:</strong>
                                        <?php echo htmlspecialchars($match['location']); ?>
                                    </p>

                                    <p>
                                        <strong>Date Found:</strong>
                                        <?php echo htmlspecialchars($match['item_date']); ?>
                                    </p>

                                    <p>
                                        <strong>Status:</strong>
                                        <?php echo htmlspecialchars($match['status']); ?>
                                    </p>

                                    <a href="index.php#browse" class="dashboard-btn">
                                        Browse Found Items
                                    </a>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p class="no-match">
                                No possible matches found yet.
                                We will check again when you visit your dashboard.
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty-message">

            <h3>No reports yet!</h3>

            <p>You haven't submitted any Lost or Found reports.</p>

            <a href="index.php" class="dashboard-btn">
                Submit Your First Report
            </a>

        </div>

    <?php endif; ?>

    <p>
        <a href="index.php">← Back to Homepage</a>
        &nbsp; | &nbsp;
        <a href="my_claims.php">My Claims</a>
        &nbsp; | &nbsp;
        <a href="logout.php">Logout</a>
    </p>

</div>

</body>
</html>
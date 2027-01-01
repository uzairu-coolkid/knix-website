<?php
session_start();
require_once 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM applicants ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Knix Company</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;900&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --green: #28a745;
            --green-dark: #218838;
            --black: #1a1e2a;
            --white: #ffffff;
            --gray: #6c757d;
            --gray-light: #f8f9fa;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 2rem;
        }
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            background: var(--white);
            padding: 2.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--gray-light);
            padding-bottom: 1rem;
        }
        h1 {
            font-family: 'Montserrat', sans-serif;
            color: var(--black);
            margin: 0;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: opacity 0.3s;
        }
        .logout-btn:hover {
            opacity: 0.85;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th {
            background: var(--gray-light);
            text-align: left;
            padding: 1rem;
            font-weight: 700;
            color: var(--black);
            border-bottom: 2px solid #dee2e6;
        }
        td {
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
            color: var(--gray-dark);
        }
        tr:hover {
            background: #fdfdfd;
        }
        .no-data {
            text-align: center;
            padding: 3rem;
            color: var(--gray);
            font-size: 1.1rem;
        }
        .badge {
            padding: 0.3rem 0.6rem;
            background: #e9ecef;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--black);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>Applicant Dashboard</h1>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact Info</th>
                    <th>Company</th>
                    <th>Service/Subject</th>
                    <th>Project Details</th>
                    <th>Budget/Deadline</th>
                    <th>Applied On</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                            <td>
                                <div><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($row['email']); ?></div>
                                <div><i class="fas fa-phone"></i> <?php echo htmlspecialchars($row['phone']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($row['company'] ?: 'N/A'); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars($row['position']); ?></span></td>
                            <td style="max-width: 300px; font-size: 0.9rem;"><?php echo nl2br(htmlspecialchars($row['experience'])); ?></td>
                            <td>
                                <div><strong>Budget:</strong> <?php echo htmlspecialchars($row['budget'] ?: 'N/A'); ?></div>
                                <div><strong>Deadline:</strong> <?php echo $row['deadline'] ? date('M d, Y', strtotime($row['deadline'])) : 'N/A'; ?></div>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="no-data">No applications found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php $conn->close(); ?>

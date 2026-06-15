<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: login.php");
    exit();
}

$currentPage = 'contacts';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_contact.php");
    exit();
}

$totalMessages = 0;
$countResult = $conn->query("SELECT COUNT(*) AS total FROM contacts");
if ($countResult && $countRow = $countResult->fetch_assoc()) {
    $totalMessages = $countRow['total'];
}

$result = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Contacts</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/admin_navbar.php'; ?>

<div class="hero">
    <div class="hero-box">
        <h1>Contact Messages</h1>
        <p>Read and manage all contact form messages from the same admin panel theme.</p>
    </div>
</div>

<div class="stats">
    <div class="stat-card">
        <h3>Total Messages</h3>
        <div class="value"><?php echo $totalMessages; ?></div>
    </div>
    <div class="stat-card">
        <h3>Panel Type</h3>
        <div class="value">Admin</div>
    </div>
    <div class="stat-card">
        <h3>Status</h3>
        <div class="value">Live</div>
    </div>
</div>

<div class="section">
    <h2 class="section-title">All Contact Entries</h2>

    <?php if ($result && $result->num_rows > 0) { ?>
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo isset($row['subject']) ? htmlspecialchars($row['subject']) : 'N/A'; ?></td>
                            <td class="msg"><?php echo isset($row['message']) ? htmlspecialchars($row['message']) : 'N/A'; ?></td>
                            <td><?php echo isset($row['created_at']) ? htmlspecialchars($row['created_at']) : 'N/A'; ?></td>
                            <td>
                                <a class="delete-btn" href="admin_contact.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this contact message?')">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="empty-box">No contact messages found.</div>
    <?php } ?>
</div>

<div class="footer">
    <p>© 2026 Donation.com Admin Panel</p>
</div>

</body>
</html>
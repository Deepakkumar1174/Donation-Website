<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect('localhost', 'root', '', 'donation_site');
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

$sql = 'CREATE TABLE IF NOT EXISTS item_donations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    item_category VARCHAR(50),
    item_name VARCHAR(100),
    quantity VARCHAR(100),
    `condition` VARCHAR(50),
    description TEXT,
    address VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)';

if (mysqli_query($conn, $sql)) {
    echo '<h2 style="color: green; text-align: center; padding: 20px;">✅ Table created successfully!</h2>';
} else {
    echo '<h2 style="color: red; text-align: center; padding: 20px;">❌ Error: ' . mysqli_error($conn) . '</h2>';
}

$alterSql = "ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user'";
if (@mysqli_query($conn, $alterSql)) {
    echo '<p style="text-align: center;">✅ User role column added successfully.</p>';
} else {
    $error = mysqli_error($conn);
    if (stripos($error, 'Duplicate column name') !== false || stripos($error, 'Duplicate column') !== false) {
        echo '<p style="text-align: center;">ℹ️ role column already exists in users table.</p>';
    } else {
        echo '<p style="text-align: center;">⚠️ Could not add role column: ' . htmlspecialchars($error) . '</p>';
    }
}

$adminEmail = 'deepak.051897@tmu.ac.in';
$adminPassword = 'Deepakkrishna@0';
$adminName = 'Admin';
$adminRole = 'admin';

$existingAdmin = mysqli_query($conn, "SELECT * FROM users WHERE role='admin' LIMIT 1");
$existingUser = mysqli_query($conn, "SELECT * FROM users WHERE email='$adminEmail' LIMIT 1");

if ($existingAdmin && mysqli_num_rows($existingAdmin) === 0) {
    if ($existingUser && mysqli_num_rows($existingUser) === 1) {
        $updateUser = mysqli_query($conn, "UPDATE users SET password='$adminPassword', role='$adminRole' WHERE email='$adminEmail'");
        if ($updateUser) {
            echo '<p style="text-align: center;">✅ Existing user converted to admin successfully.</p>';
            echo '<p style="text-align: center;">Admin login: email <strong>' . $adminEmail . '</strong> / password <strong>' . $adminPassword . '</strong></p>';
        } else {
            echo '<p style="text-align: center;">⚠️ Could not convert existing user to admin: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
        }
    } else {
        $createAdmin = mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('$adminName', '$adminEmail', '$adminPassword', '$adminRole')");
        if ($createAdmin) {
            echo '<p style="text-align: center;">✅ Admin account created successfully.</p>';
            echo '<p style="text-align: center;">Admin login: email <strong>' . $adminEmail . '</strong> / password <strong>' . $adminPassword . '</strong></p>';
        } else {
            echo '<p style="text-align: center;">⚠️ Could not create admin account: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
        }
    }
} else {
    $adminRow = mysqli_fetch_assoc($existingAdmin);
    if ($adminRow['email'] !== $adminEmail) {
        // If requested email exists as a normal user, make that user admin and demote old admin if needed
        if ($existingUser && mysqli_num_rows($existingUser) === 1) {
            $updateUser = mysqli_query($conn, "UPDATE users SET password='$adminPassword', role='$adminRole' WHERE email='$adminEmail'");
            if ($updateUser) {
                mysqli_query($conn, "UPDATE users SET role='user' WHERE id='" . intval($adminRow['id']) . "'");
                echo '<p style="text-align: center;">✅ Admin account updated to the requested email successfully.</p>';
                echo '<p style="text-align: center;">Admin login: email <strong>' . $adminEmail . '</strong> / password <strong>' . $adminPassword . '</strong></p>';
            } else {
                echo '<p style="text-align: center;">⚠️ Could not update requested admin user: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
            }
        } else {
            $updateAdmin = mysqli_query($conn, "UPDATE users SET email='$adminEmail', password='$adminPassword' WHERE role='admin'");
            if ($updateAdmin) {
                echo '<p style="text-align: center;">✅ Admin credentials updated successfully.</p>';
                echo '<p style="text-align: center;">Admin login: email <strong>' . $adminEmail . '</strong> / password <strong>' . $adminPassword . '</strong></p>';
            } else {
                echo '<p style="text-align: center;">⚠️ Could not update admin credentials: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
            }
        }
    } else {
        $updateAdmin = mysqli_query($conn, "UPDATE users SET password='$adminPassword' WHERE role='admin'");
        if ($updateAdmin) {
            echo '<p style="text-align: center;">✅ Admin password updated successfully.</p>';
            echo '<p style="text-align: center;">Admin login: email <strong>' . $adminEmail . '</strong> / password <strong>' . $adminPassword . '</strong></p>';
        } else {
            echo '<p style="text-align: center;">⚠️ Could not update admin password: ' . htmlspecialchars(mysqli_error($conn)) . '</p>';
        }
    }
}

echo '<p style="text-align: center;">You can now use the donate items page. <a href="donate_items.php">Go back to Donate Items</a></p>';

mysqli_close($conn);
?>

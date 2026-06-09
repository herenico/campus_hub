<?php
session_start();
include 'config.php';

$msg = "";
$current_office = isset($_POST['office_id']) ? intval($_POST['office_id']) : (isset($_SESSION['staff_office']) ? $_SESSION['staff_office'] : 0);

if ($current_office > 0) {
    $_SESSION['staff_office'] = $current_office;
}

if (isset($_POST['call_next']) && $current_office > 0) {
    $conn->query("UPDATE tickets SET status='COMPLETED' WHERE dept_id=$current_office AND status='SERVING'");
    $nextTicket = $conn->query("SELECT id FROM tickets WHERE dept_id=$current_office AND status='WAITING' ORDER BY id ASC LIMIT 1")->fetch_assoc();

    if ($nextTicket) {
        $ticket_id = $nextTicket['id'];
        $conn->query("UPDATE tickets SET status='SERVING' WHERE id=$ticket_id");
        $msg = "Mwanafunzi anayefuata ameitwa rasmi!";
    } else {
        $msg = "Hakuna mwanafunzi anayesubiri kwenye foleni kwa sasa!";
    }
}

$office_name = "";
if ($current_office > 0) {
    $off_res = $conn->query("SELECT name FROM departments WHERE id=$current_office")->fetch_assoc();
    $office_name = $off_res['name'];
}

$departmentsList = $conn->query("SELECT * FROM departments");
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Staff Control Panel - Campus Hub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="width: 450px;">
        <span class="hub-title">Staff / Admin Dashboard</span>
        <h2>Ofisi Control Panel</h2>
        
        <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>

        <form method="POST" action="staff.php" style="margin-bottom: 20px;">
            <select name="office_id" class="select-input" onchange="this.form.submit()" required>
                <option value="">-- Jichague Ofisi Yako Hapa --</option>
                <?php while($dept = $departmentsList->fetch_assoc()): ?>
                    <option value="<?php echo $dept['id']; ?>" <?php if($current_office == $dept['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($dept['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>

        <?php if ($current_office > 0): 
            $serving = $conn->query("SELECT ticket_number FROM tickets WHERE dept_id=$current_office AND status='SERVING'")->fetch_assoc();
            $waiting_count = $conn->query("SELECT COUNT(*) as total FROM tickets WHERE dept_id=$current_office AND status='WAITING'")->fetch_assoc()['total'];
        ?>
            <div class="card" style="background: #ffffff; border-top: 4px solid #28a745;">
                <h3><?php echo htmlspecialchars($office_name); ?></h3>
                <p style="margin-top: 10px; color:#666;">Mwanafunzi Anayehudumiwa Sasa:</p>
                <strong style="font-size: 34px; color: #28a745; display: block; margin: 10px 0; letter-spacing: 1px;">
                    <?php echo $serving ? $serving['ticket_number'] : 'HAKUNA'; ?>
                </strong>
                <p style="color:#666;">Wanafunzi Waliobaki Kwenye Mstari: <span style="font-weight: bold; color:#e63946;"><?php echo $waiting_count; ?></span></p>
                
                <form method="POST">
                    <button type="submit" name="call_next" style="background: linear-gradient(135deg, #28a745, #1e7e34);">🔔 Muite Anayefuata (Call Next)</button>
                </form>
            </div>
        <?php endif; ?>

        <a href="home.php" style="text-decoration: none;"><button class="logout-btn" style="background: linear-gradient(135deg, #64748b, #475569); margin-top: 10px;">Rudi Nyumbani (Home)</button></a>
    </div>
</body>
</html>
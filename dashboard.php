<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";
$err = "";

if (isset($_POST['join_queue'])) {
    $dept_id = intval($_POST['department']);

    $checkTicket = $conn->query("SELECT id FROM tickets WHERE user_id = $user_id AND status IN ('WAITING', 'SERVING')");
    
    if ($checkTicket->num_rows > 0) {
        $err = "Tayari una tiketi inayofanya kazi! Subiri uhudumiwe kwanza.";
    } else {
        $countRes = $conn->query("SELECT COUNT(*) as total FROM tickets WHERE dept_id = $dept_id AND status = 'WAITING'");
        $countData = $countRes->fetch_assoc();
        $waitingCount = $countData['total'];

        $ticketNumber = "CH-" . $dept_id . "-" . (100 + $waitingCount + 1);

        $insertSql = "INSERT INTO tickets (user_id, dept_id, ticket_number, status) VALUES ($user_id, $dept_id, '$ticketNumber', 'WAITING')";
        if ($conn->query($insertSql) === TRUE) {
            $msg = "Umefanikiwa kukata tiketi! Namba yako ni: " . $ticketNumber;
        } else {
            $err = "Imeshindikana kutengeneza tiketi: " . $conn->error;
        }
    }
}

$ticketQuery = "SELECT t.ticket_number, t.status, d.name as dept_name, t.dept_id 
                FROM tickets t 
                JOIN departments d ON t.dept_id = d.id 
                WHERE t.user_id = $user_id AND t.status IN ('WAITING', 'SERVING') 
                ORDER BY t.id DESC LIMIT 1";
$ticketResult = $conn->query($ticketQuery);
$activeTicket = $ticketResult->fetch_assoc();

$peopleAhead = 0;
if ($activeTicket && $activeTicket['status'] == 'WAITING') {
    $currentTicketNum = $activeTicket['ticket_number'];
    $currentDeptId = $activeTicket['dept_id'];
    
    $positionQuery = "SELECT COUNT(*) as ahead FROM tickets 
                      WHERE dept_id = $currentDeptId AND status = 'WAITING' AND ticket_number < '$currentTicketNum'";
    $positionResult = $conn->query($positionQuery);
    $positionData = $positionResult->fetch_assoc();
    $peopleAhead = $positionData['ahead'];
}

$departmentsList = $conn->query("SELECT * FROM departments");
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Campus Hub - Portali ya Foleni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <span class="hub-title">Campus Hub Student Portal</span>
        <h2>Habari, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
        
        <?php if($msg) echo "<p class='msg'>$msg</p>"; ?>
        <?php if($err) echo "<p class='err'>$err</p>"; ?>

        <div class="card">
            <h4>Hali ya Tiketi Yako ya Foleni</h4>
            
            <?php if ($activeTicket): ?>
                <p style="margin-top: 10px;">Ofisi/Dawati: <br><strong><?php echo htmlspecialchars($activeTicket['dept_name']); ?></strong></p>
                <p style="margin-top: 10px;">Namba ya Tiketi:</p>
                <strong style="font-size: 36px; color: #28a745; display:block; margin: 10px 0; letter-spacing: 2px;">
                    <?php echo $activeTicket['ticket_number']; ?>
                </strong>
                
                <p>Hali ya Sasa: 
                    <span style="font-weight:bold; padding: 5px 10px; border-radius: 4px; background-color: <?php echo ($activeTicket['status'] == 'SERVING') ? '#d4edda' : '#fff3cd'; ?>; color: <?php echo ($activeTicket['status'] == 'SERVING') ? 'green' : '#856404'; ?>;">
                        <?php echo ($activeTicket['status'] == 'SERVING') ? 'INGIA UNAHUDUMIWA SASA' : 'UNASUBIRI FOLENI'; ?>
                    </span>
                </p>

                <?php if ($activeTicket['status'] == 'WAITING'): ?>
                    <p style="margin-top: 15px;">Wanafunzi waliopo mbele yako: <br>
                        <span style="font-weight: bold; color: #dc3545; font-size: 22px;"><?php echo $peopleAhead; ?></span>
                    </p>
                <?php endif; ?>

            <?php else: ?>
                <p>Haupo kwenye foleni yoyote kwa sasa. Tafadhali chagua ofisi unayotaka kwenda ili upewe namba ya huduma:</p>
                
                <form method="POST" action="dashboard.php">
                    <select name="department" class="select-input" required>
                        <option value="">-- Chagua Ofisi ya Chuo --</option>
                        <?php while($dept = $departmentsList->fetch_assoc()): ?>
                            <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                    <button type="submit" name="join_queue">Omba Namba ya Foleni</button>
                </form>
            <?php endif; ?>
        </div>

        <form action="logout.php" method="POST">
            <button type="submit" class="logout-btn">Ondoka (Logout)</button>
        </form>
    </div>
</body>
</html>
<?php
include 'config.php';

$total_waiting = $conn->query("SELECT COUNT(*) as total FROM tickets WHERE status='WAITING'")->fetch_assoc()['total'];
$total_serving = $conn->query("SELECT COUNT(*) as total FROM tickets WHERE status='SERVING'")->fetch_assoc()['total'];

$offices = $conn->query("SELECT d.id, d.name, 
    (SELECT COUNT(*) FROM tickets t WHERE t.dept_id = d.id AND t.status='WAITING') as waiting,
    (SELECT ticket_number FROM tickets t WHERE t.dept_id = d.id AND t.status='SERVING' ORDER BY t.updated_at DESC LIMIT 1) as current_ticket
    FROM departments d");
?>
<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Karibu Campus Hub</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .home-container { width: 850px; max-width: 95%; background: rgba(255, 255, 255, 0.95); padding: 40px; border-radius: 16px; text-align: center; box-shadow: 0 8px 32px rgba(0,0,0,0.3); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 20px; margin: 30px 0; }
        .stat-card { background: #e2e8f0; padding: 20px; border-radius: 12px; border-top: 5px solid #3a86c8; }
        .office-card { background: #ffffff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #cbd5e1; text-align: left; }
        .office-card h4 { color: #1b4965; margin-bottom: 10px; }
        .badge { display: inline-block; padding: 4px 8px; background: #e63946; color: white; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .badge-serving { background: #28a745; }
        .nav-buttons { display: flex; justify-content: center; gap: 15px; margin-top: 20px; }
        .btn-nav { max-width: 180px; margin-top: 0; }
    </style>
</head>
<body>
    <div class="home-container">
        <span class="hub-title">Mzumbe University Portal</span>
        <h2>📊 Campus Hub - Foleni Portal</h2>
        <p>Mfumo wa Kidijitali wa Kurahisisha Huduma na Foleni Ofisi za Chuo</p>

        <div class="grid">
            <div class="stat-card">
                <h3 style="font-size: 28px; color:#1b4965;"><?php echo $total_waiting; ?></h3>
                <p>Wanafunzi Wanaosubiri</p>
            </div>
            <div class="stat-card" style="border-top-color: #28a745;">
                <h3 style="font-size: 28px; color: #28a745;"><?php echo $total_serving; ?></h3>
                <p>Wanafunzi Wanaohudumiwa</p>
            </div>
        </div>

        <h3 style="margin-top: 20px; color: #1b4965;">Hali ya Ofisi za Chuo (Live Status)</h3>
        <div class="grid">
            <?php while($row = $offices->fetch_assoc()): ?>
                <div class="office-card">
                    <h4><?php echo htmlspecialchars($row['name']); ?></h4>
                    <p style="margin-bottom: 8px;">Wanaosubiri: <span class="badge"><?php echo $row['waiting']; ?></span></p>
                    <p>Inayohudumiwa: <span class="badge badge-serving"><?php echo $row['current_ticket'] ? $row['current_ticket'] : 'HAKUNA'; ?></span></p>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="nav-buttons">
            <a href="login.php" style="width: 100%; text-decoration:none;"><button class="btn-nav">Ingia (Login)</button></a>
            <a href="register.php" style="width: 100%; text-decoration:none;"><button class="btn-nav" style="background: linear-gradient(135deg, #64748b, #475569);">Jisajili</button></a>
            <a href="staff.php" style="width: 100%; text-decoration:none;"><button class="btn-nav" style="background: linear-gradient(135deg, #2c5364, #0f2027);">Staff Panel</button></a>
        </div>
    </div>
</body>
</html>
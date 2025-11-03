<?php
session_start();
include 'db_connect.php';

// (ดึงประกาศ - เหมือนเดิม)
$announcements_result = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RMUTSV YEARBOOK (หน้าแรก)</title>
    
    <link rel="stylesheet" href="rmutsv_style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1>ประชาสัมพันธ์</h1>
        
        <div class="announcement-list">
            
            <?php if ($announcements_result->num_rows > 0): ?>
                <?php while($row = $announcements_result->fetch_assoc()): ?>
                    
                    <div class="announcement-card">
                        <span class="meta">โพสต์เมื่อ: <?php echo $row['created_at']; ?></span>
                        
                        <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                        
                        <div class="content">
                            <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                        </div>
                    </div>
                
                <?php endwhile; ?>
            <?php else: ?>
                <p>ยังไม่มีประกาศในขณะนี้</p>
            <?php endif; ?>

        </div> </div>
    
    <script>
        const hamburgerIcon = document.getElementById('hamburgerIcon');
        const navLinks = document.getElementById('myNavLinks');
        hamburgerIcon.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    </script>
    
    <?php
    $conn->close();
    ?>
</body>
</html>
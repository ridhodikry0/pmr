<h2>Dashboard PMR</h2>
        <p><b>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user']['jabatan']); ?>!</b></p>
        <p style="background: #e9ecef; padding: 10px; border-radius: 4px;"><b>Message Info:</b><br>
            <?php echo htmlspecialchars($_SESSION['user']['message']); ?></p>
        <a href="index.php?logout=true"><button type="button" style="background: #0275d8;">LOGOUT</button></a>
<?php
    include 'config.php';
?>

<div class="konten">
    <aside>
        <h3>📋 Menu Navigasi</h3>
        <ul>
            <li ><a href="beranda.php">🏠 BERANDA</a></li>
            <li ><a href="index.php?page=pengaturan" >⚙️ PENGATURAN</a></li>
            <li ><a href="index.php?page=bahasa" >🌐 BAHASA</a></li>
            <li ><a href="index.php?page=tabel" >📊 TABEL</a></li>
            <li ><a href="index.php?page=tabel" >💾 Data</a></li>
        </ul>
    </aside>
    <main>
        <div style="text-align: center; margin-bottom: 2rem;">
            <h1 style="color: #4CAF50; font-size: 2.5rem; margin-bottom: 0.5rem;">📊 Data Pengguna</h1>
            <p style="color: #666; font-size: 1rem;">Daftar semua pengguna yang telah terdaftar</p>
        </div>
        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>NO</th> 
                        <th>👤 Nama</th>
                        <th>📧 Email</th>
                        <th>👥 Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $mysql = "SELECT * FROM user";
                        $result = mysqli_query($connect, $mysql);
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nama']; ?></td>
                        <td><?= $row['email']; ?></td>
                        <td><?= $row['role']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

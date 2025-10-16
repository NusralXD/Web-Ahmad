 <?php
     include 'config.php';

    if(isset($_POST['submit'])){
        $nama = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];
        $mysql = "INSERT INTO user (nama, email, password, role) values ('$nama', '$email', '$password', '$role')";
        mysqli_query($connect, $mysql);
        header('location: ./include/tabel.php');
    }
?>
<Style>
    .konten aside {
        background: linear-gradient(180deg, #f9f9f9 0%, #e0e0e0 100%); 
        padding: 2 rem; 
        border-right: 2px solid #ddd; 
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    }
    .konten h3 {
        margin-bottom: 1rem; 
        color: #4CAF50; 
        font-size: 1.2rem; 
        text-align: center; 
        font-weight: bold;
    }
    .konten ul {
        list-style: none; padding: 0;
    }
    .konten ul li{
        margin-bottom: 0.5rem;
    }
    .konten ul li a {
        display: block; 
        padding: 0.75rem; 
        text-decoration: none; 
        color: #333; 
        border-radius: 8px; 
        transition: all 0.3s; 
        font-weight: 500;
    }

    .a1{
        display: flex; 
        justify-content: center; 
        align-items: center; 
        min-height: 60vh; 
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    .a1 .a2{
        background: #fff; 
        padding: 2.5rem; 
        border-radius: 15px; 
        box-shadow: 0 8px 32px rgba(0,0,0,0.1); 
        max-width: 450px; 
        width: 100%; 
        border: 1px solid #e0e0e0; 
        position: relative;
    }
    .a1 .a2 .a3{
        text-align: center; 
        margin-bottom: 2rem;
    }

</Style>

<div class="konten">
    <aside>
        <h3>📋 Menu Navigasi</h3>
        <ul>
            <li ><a href="beranda.php">🏠 BERANDA</a></li>
            <li ><a href="index.php?page=pengaturan" >⚙️ PENGATURAN</a></li>
            <li ><a href="index.php?page=bahasa" >🌐 BAHASA</a></li>
            <li ><a href="index.php?page=tabel" >📊 TABEL</a></li>
            <li ><a href="tabel.php" >💾 Data</a></li>
        </ul>
    </aside>
    <main>
        <div class="a1">
            <div class="a2" >
                <div class="a3" style=>
                    <h1 style="color: #4CAF50; margin-bottom: 0.5rem; font-size: 2.2rem; font-weight: bold;">Form Input Data</h1>
                    <p style="color: #666; font-size: 0.9rem;">Silakan isi data pengguna baru</p>
                </div>
                <form method="post" class="form-input">
                    <div style="margin-bottom: 1.5rem;">
                        <label for="username" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333; font-size: 1rem;">👤 Nama</label>
                        <input type="text" id="username" name="username" required placeholder="Masukkan nama lengkap" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label for="email" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333; font-size: 1rem;">📧 Email</label>
                        <input type="email" id="email" name="email" required placeholder="Masukkan alamat email" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 1.5rem;">
                        <label for="password" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333; font-size: 1rem;">🔒 Password</label>
                        <input type="password" id="password" name="password" required placeholder="Masukkan password" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; box-sizing: border-box;">
                    </div>
                    <div style="margin-bottom: 2rem;">
                        <label for="role" style="display: block; margin-bottom: 0.5rem; font-weight: bold; color: #333; font-size: 1rem;">👥 Role</label>
                        <input type="text" id="role" name="role" required placeholder="Masukkan role pengguna" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 1rem; transition: border-color 0.3s; box-sizing: border-box;">
                    </div>
                    <button type="submit" name="submit" style="width: 100%; padding: 14px; background: linear-gradient(45deg, #4CAF50, #45a049); color: white; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;">➕ Tambahkan</button>
                </form>
            </div>
        </div>
    </main>
</div>

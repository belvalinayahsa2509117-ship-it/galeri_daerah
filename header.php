  <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
$link_account = isset($_SESSION['nama_user']) ? 'profil.php' : 'login orasis.php';
?>

<link rel="stylesheet" href="style.css">
  <header class="navbar">
    <div class="logo">
            <img src="Logo-orasis-hitam.png" alt="Logo Orasis Art Space" class="logo">
    </div>
        
   
  <form action="katalog.php" method="GET">
    <input type="search" name="kata_kunci" placeholder="Cari judul atau tahun perolehan..."
           value="<?= isset($_GET['kata_kunci']) ? htmlspecialchars($_GET['kata_kunci'], ENT_QUOTES, 'UTF-8') : ''; ?>" required>
    <button type="submit">🔍</button>
  </form>

        <nav class="list" >
            <b><a href="program museum.php">Memory of Peru - Where Traces Linger​</a>
            <a href="reservasi.php">Reservasi</a> 
            <a href="ruang (arsitektur).php">Ruang</a>
            <a href="pusat bantuan.php">FAQ</a>
           <a href="<?php echo $link_account; ?>">My Account</a>
        </nav> 
        <input type="checkbox" id="menu-toggle" style="display: none;">

        
<label for="menu-toggle" class="menu-button">≡</label>


<nav class="sidebar">
    <label for="menu-toggle" class="menu-button">X</label>
        <a href="program museum.php">Suradaya - What Remains Unseen</a>
        <a href="reservasi.php">Reservasi</a> 
        <a href="ruang (arsitektur).php">Ruang</a>
        <a href="index.php">Tentang</a>
        <a href="pusat bantuan.php">FAQ</a>
        <a href="<?php echo $link_account; ?>">My Account</a>
</nav>
    </header>




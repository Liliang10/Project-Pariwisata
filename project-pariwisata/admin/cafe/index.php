  <?php
  include '../../config/koneksi.php'; 

  if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
      header('Location: ../login.php');
      exit;
  }

  $query = "SELECT c.*, a.nama AS nama_admin FROM cafe c JOIN admin a ON c.id_admin = a.id";
  $result = $koneksi->query($query);
  ?>
  <!DOCTYPE html>
  <html lang="id">
  <head>
      <meta charset="UTF-8">
      <title>Data Cafe</title>
      <link rel="stylesheet" href="../../public/css/style.css">
      <style>
        td {text-align: center;}
      </style>
  </head>
  <body>
      <header>
          <nav style="text-align: left; padding-left: 20px;">
              <a href="../dashboard.php">📊 Dashboard</a>
              <a href="../wisata/index.php">🏞️ Manajemen Wisata</a>
              <a href="index.php">☕ Manajemen Cafe</a>
              <a href="../logout.php" style="float: right; margin-right: 20px;">🚪 Logout</a>
          </nav>
      </header>
      
      <main>
          <h1>Daftar Data Informasi Cafe</h1>
          <a href="tambah.php" class="btn">➕ Tambah Data Cafe</a>
          <br><br>

          <table border="1" style="width: 100%; border-collapse: collapse;">
              <thead>
                  <tr>
                      <th>No</th>
                      <th>Nama Cafe</th>
                      <th>Foto</th>
                      <th>Alamat</th>
                      <th>Diinput oleh</th>
                      <th>Aksi</th>
                  </tr>
              </thead>
              <tbody>
                <?php $no = 1; while($data = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($data['nama']); ?></td>
                        <td><img src="../../public/img/<?php echo htmlspecialchars($data['foto']); ?>" width="100"></td>
                        <td><?php echo htmlspecialchars($data['alamat']); ?></td>
                        <td><?php echo htmlspecialchars($data['nama_admin']); ?></td> 
                        <td>
                            <a href="edit.php?id=<?php echo $data['id_cafe']; ?>" class="btn">✏️ Edit</a> 
                            <a href="hapus.php?id=<?php echo $data['id_cafe']; ?>" class="btn" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
          </table>
      </main>
  </body>
  </html>
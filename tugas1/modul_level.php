<?php
// Proses Tambah Data
if (isset($_POST['add_level'])) {
    $nama = $_POST['nama_level'];
    mysqli_query($conn, "INSERT INTO level (nama) VALUES ('$nama')");
    echo "<script>window.location='index.php?page=level';</script>";
}

// Proses Hapus Data
if (isset($_GET['hapus_id'])) {
    $id = $_GET['hapus_id'];
    mysqli_query($conn, "DELETE FROM level WHERE id=$id");
    echo "<script>window.location='index.php?page=level';</script>";
}
?>

<h4>Data Level Pendidikan</h4>
<form method="POST" class="row g-3 mb-4">
    <div class="col-auto">
        <input type="text" name="nama_level" class="form-control" placeholder="Nama Level Baru" required>
    </div>
    <div class="col-auto">
        <button type="submit" name="add_level" class="btn btn-success">Tambah Level</button>
    </div>
</form>

<table class="table table-hover table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nama Level</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM level");
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['nama']}</td>
                    <td><a href='index.php?page=level&hapus_id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Hapus?\")'>Hapus</a></td>
                  </tr>";
        }
        ?>
    </tbody>
</table>
<?php
// Proses Tambah Data
if (isset($_POST['add_study'])) {
    $nama = $_POST['nama'];
    $idlevel = $_POST['idlevel'];
    $ket = $_POST['keterangan'];
    $tahun = $_POST['tahun'];
    
    mysqli_query($conn, "INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus) 
                         VALUES ('$nama', '$idlevel', '$ket', '$tahun')");
    echo "<script>window.location='index.php?page=studies';</script>";
}
?>

<h4>Data Riwayat Pendidikan</h4>
<form method="POST" class="mb-4 bg-light p-3 border rounded">
    <div class="row g-3">
        <div class="col-md-4">
            <label>Nama Sekolah</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label>Level</label>
            <select name="idlevel" class="form-select">
                <?php
                $lvls = mysqli_query($conn, "SELECT * FROM level");
                while($l = mysqli_fetch_assoc($lvls)) echo "<option value='{$l['id']}'>{$l['nama']}</option>";
                ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Tahun Lulus</label>
            <input type="number" name="tahun" class="form-control" required>
        </div>
        <div class="col-md-12">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2"></textarea>
        </div>
        <div class="col-md-12">
            <button type="submit" name="add_study" class="btn btn-primary">Simpan Data</button>
        </div>
    </div>
</form>

<table class="table table-striped table-bordered">
    <thead class="table-primary">
        <tr>
            <th>Sekolah</th>
            <th>Level</th>
            <th>Tahun</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $res = mysqli_query($conn, "SELECT studies.*, level.nama as lvl_nama 
                                    FROM studies 
                                    JOIN level ON studies.idlevel = level.id");
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>
                    <td>{$row['nama']}</td>
                    <td><span class='badge bg-info'>{$row['lvl_nama']}</span></td>
                    <td>{$row['tahun_lulus']}</td>
                    <td>{$row['keterangan']}</td>
                  </tr>";
        }
        ?>
    </tbody>
</table>
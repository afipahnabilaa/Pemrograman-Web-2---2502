<?php
if (isset($_POST['proses_login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    // Cek ke database (tabel users)
    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['user'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        echo "<script>alert('Login Berhasil!'); window.location='index.php?page=home';</script>";
    } else {
        echo "<div class='alert alert-danger'>Username atau Password Salah!</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white text-center">Form Login</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="admin" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="123" required>
                    </div>
                    <button type="submit" name="proses_login" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
include 'includes/header.php';

$errors = [];
$nama_lengkap = '';
$username = '';
$email = '';
$alamat = '';
$no_telepon = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $password_konfirmasi = $_POST['password_konfirmasi'];
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);

    // Validasi
    if (empty($nama_lengkap)) { $errors[] = "Nama lengkap wajib diisi."; }
    if (empty($username)) { $errors[] = "Username wajib diisi."; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Format email tidak valid."; }
    if (strlen($password) < 8) { $errors[] = "Password minimal harus 8 karakter."; }
    if ($password !== $password_konfirmasi) { $errors[] = "Konfirmasi password tidak cocok."; }
    if (empty($alamat)) { $errors[] = "Alamat wajib diisi."; }

    // Cek jika email sudah ada
    $stmt_check_email = mysqli_prepare($koneksi, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt_check_email, "s", $email);
    mysqli_stmt_execute($stmt_check_email);
    $result_check_email = mysqli_stmt_get_result($stmt_check_email);
    if (mysqli_num_rows($result_check_email) > 0) {
        $errors[] = "Email ini sudah terdaftar. Silakan gunakan email lain.";
    }
    
    // Cek jika username sudah ada
    $stmt_check_username = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt_check_username, "s", $username);
    mysqli_stmt_execute($stmt_check_username);
    $result_check_username = mysqli_stmt_get_result($stmt_check_username);
    if (mysqli_num_rows($result_check_username) > 0) {
        $errors[] = "Username ini sudah terdaftar. Silakan gunakan username lain.";
    }

    // Jika tidak ada error, proses data
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Gunakan pendekatan yang lebih aman dengan menyebutkan nama kolom secara eksplisit
        // Menambahkan nilai default 'user' untuk field role
        $sql = "INSERT INTO users (username, nama_lengkap, email, password, alamat, no_telepon, role) VALUES (?, ?, ?, ?, ?, ?, 'user')";
        $stmt = mysqli_prepare($koneksi, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssss", $username, $nama_lengkap, $email, $hashed_password, $alamat, $no_telepon);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success_message'] = "Registrasi berhasil! Silakan login dengan akun Anda.";
                header("Location: login.php");
                exit();
            } else {
                $errors[] = "Terjadi kesalahan saat menyimpan data: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Terjadi kesalahan dalam persiapan statement: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="my-2">Buat Akun Baru</h4>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <div><?php echo $error; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="register.php">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" value="<?php echo htmlspecialchars($nama_lengkap); ?>" required>
                        <label for="nama_lengkap">Nama Lengkap</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" value="<?php echo htmlspecialchars($username); ?>" required>
                        <label for="username">Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" value="<?php echo htmlspecialchars($email); ?>" required>
                        <label for="email">Alamat Email</label>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <label for="password">Password</label>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password_konfirmasi" name="password_konfirmasi" placeholder="Konfirmasi Password" required>
                                <label for="password_konfirmasi">Konfirmasi Password</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <textarea class="form-control" placeholder="Alamat Pengiriman" id="alamat" name="alamat" style="height: 100px" required><?php echo htmlspecialchars($alamat); ?></textarea>
                        <label for="alamat">Alamat Pengiriman</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="no_telepon" name="no_telepon" placeholder="No. Telepon" value="<?php echo htmlspecialchars($no_telepon); ?>">
                        <label for="no_telepon">No. Telepon (Opsional)</label>
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg" type="submit">Daftar</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small">Sudah punya akun? <a href="login.php">Login di sini</a></div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>

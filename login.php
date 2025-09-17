<?php
include 'includes/header.php';

// Jika user sudah login, redirect ke halaman utama
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$username = '';

// Cek pesan sukses dari halaman registrasi
$success_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Hapus pesan agar tidak muncul lagi
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi.";
    } else {
        $sql = "SELECT id, nama_lengkap, password FROM users WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($user = mysqli_fetch_assoc($result)) {
                // Verifikasi password
                if (password_verify($password, $user['password'])) {
                    // Jika password cocok, buat session
                    session_regenerate_id(); // Mencegah session fixation
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nama'] = $user['nama_lengkap'];
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Username atau password yang Anda masukkan salah.";
                }
            } else {
                $error = "Username atau password yang Anda masukkan salah.";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan dalam persiapan statement: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white text-center">
                <h4 class="my-2">Login Pelanggan</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" value="<?php echo htmlspecialchars($username); ?>" required>
                        <label for="username">Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg" type="submit">Login</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small">Belum punya akun? <a href="register.php">Daftar sekarang</a></div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>

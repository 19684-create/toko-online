<?php
// File ini tidak bisa diakses langsung
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die('Akses langsung tidak diizinkan.');
}
?>
</div> <!-- /container -->

<footer class="py-4 mt-auto bg-dark text-white-50">
    <div class="container text-center">
        <small>Copyright &copy; Toko Online Admin <?php echo date('Y'); ?></small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

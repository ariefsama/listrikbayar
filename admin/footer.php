<?php
/**
 * Footer aplikasi Listrik Bayar.
 *
 * Berisi penutup container, elemen footer HTML, dan skrip JavaScript:
 * - Bootstrap JS offline
 * - Fitur toggle tampil/sembunyi password
 * - Auto hide alert (pesan sukses/gagal) setelah 3 detik
 *
 * @author  Arief_sama <muhariffi@gmail.com>
 * @package listrikbayar/admin
 */
?>

</div> <!-- Penutup .container -->

<!-- Footer sederhana -->
<footer class="text-center text-muted py-3 mt-5 border-top">
    <small>&copy; <?= date('Y') ?> Aplikasi Listrik Bayar</small>
</footer>

<!-- Bootstrap JS Offline -->
<script src="../assets/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
// Toggle tampil/sembunyi password
document.querySelectorAll('.toggle-password').forEach(function(button) {
    button.addEventListener('click', function () {
        const input = this.previousElementSibling;
        if (input.type === "password") {
            input.type = "text";
            this.textContent = "🙈";
        } else {
            input.type = "password";
            this.textContent = "👁️";
        }
    });
});
</script>

<script>
    // auto hide 3 detik pesan
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) alert.classList.remove('show');
    }, 3000);
</script>

</body>
</html>

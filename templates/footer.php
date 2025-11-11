</main> <footer class="main-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> PPDB TK Aisyiyah Kuraitajis</p>
            <?php if (!isset($_SESSION['id_admin']) && !isset($_SESSION['id_orangtua'])): ?>
                <p><a href="login.php" style="color: #aaa; text-decoration: none;">Admin Login</a></p>
            <?php endif; ?>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <?php
        $path_prefix = (basename(getcwd()) == 'admin' || basename(getcwd()) == 'orangtua') ? '../' : '';
    ?>
    <script src="<?php echo $path_prefix; ?>assets/js/main.js"></script>
</body>
</html>
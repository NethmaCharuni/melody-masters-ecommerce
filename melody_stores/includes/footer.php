    </main>
    <footer>
        <div class="container">
            <div class="footer-grid">
                <!-- Column 1: Brand -->
                <div class="footer-column">
                    <a href="<?= $base_url ?>/index.php" class="logo" style="margin-bottom: 1.5rem; display: inline-block;">♪ Melody Masters</a>
                    <p style="max-width: 300px;">Elevating your musical journey with premium instruments and expert craftsmanship since 2026. Join the community of masters.</p>
                    <div class="social-icons">
                        <a href="#" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Column 2: Navigation -->
                <div class="footer-column">
                    <h4>Explore</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $base_url ?>/index.php">Home</a></li>
                        <li><a href="<?= $base_url ?>/shop.php">Browse Instruments</a></li>
                        <li><a href="<?= $base_url ?>/about.php">Our Heritage</a></li>
                        <li><a href="<?= $base_url ?>/contact.php">Support Center</a></li>
                    </ul>
                </div>

                <!-- Column 3: Collections -->
                <div class="footer-column">
                    <h4>Collections</h4>
                    <ul class="footer-links">
                        <li><a href="<?= $base_url ?>/shop.php?category=1">Strings</a></li>
                        <li><a href="<?= $base_url ?>/shop.php?category=2">Percussion</a></li>
                        <li><a href="<?= $base_url ?>/shop.php?category=3">Keys & Synths</a></li>
                        <li><a href="<?= $base_url ?>/shop.php?category=4">Wind Instruments</a></li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div class="footer-column">
                    <h4>Stay Tuned</h4>
                    <p style="margin-bottom: 1.5rem; font-size: 0.9rem;">Join our newsletter for exclusive offers and musical inspiration.</p>
                    <form onsubmit="event.preventDefault(); alert('Thank you for joining!');" style="display: flex; gap: 0.5rem;">
                        <input type="email" required placeholder="Email address" style="flex: 1; padding: 0.75rem; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(15,23,42,0.4); color: white; font-size: 0.9rem; outline: none;">
                        <button type="submit" class="btn" style="padding: 0.75rem 1.25rem;">Join</button>
                    </form>
                    <div style="margin-top: 1.5rem; font-size: 0.85rem; color: var(--text-muted); display: grid; gap: 0.5rem;">
                        <span><i class="fas fa-location-dot" style="margin-right: 0.5rem;"></i> 123 Music Lane, Harmony Bay</span>
                        <span><i class="fas fa-phone" style="margin-right: 0.5rem;"></i> +1 800-MELODY</span>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> Melody Masters Shop. All Rights Reserved.</p>
                <div style="display: flex; gap: 2rem;">
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                    <a href="#">Cookies</a>
                </div>
            </div>
        </div>
    </footer>
    <script src="<?= $base_url ?>/assets/js/main.js"></script>
</body>
</html>

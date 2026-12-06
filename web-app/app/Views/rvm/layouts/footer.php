<script src="<?= base_url('assets/sweetalert2/sweetalert2.min.js') ?>"></script>
<script src="<?= base_url('assets/js/rvm.js') ?>"></script>

<script>
    (function() {
        // Exclude the bottle transaction screen (/rvm/waiting) from this generic 30s timer.
        // The waiting screen handles its own 60-second inactivity rule with auto-finish session.
        const currentPath = window.location.pathname.toLowerCase();
        if (currentPath.includes('/rvm/waiting') || document.querySelector('.rvm-waiting')) {
            return;
        }

        // Set idle time to 30,000 milliseconds (30 seconds) for other RVM screens (e.g. Dashboard)
        const IDLE_TIME = 30000; 
        let idleTimer;

        function isHomePage() {
            const p = window.location.pathname.toLowerCase();
            return p.endsWith('/rvm/home') ||
                   p.endsWith('/rvm') ||
                   p.endsWith('/rvm/') ||
                   p.endsWith('/rvm/splash') ||
                   p === '/rvm/home' ||
                   p === '/rvm';
        }

        function resetTimer() {
            clearTimeout(idleTimer);
            // Redirect to home if idle
            idleTimer = setTimeout(function() {
                // Don't redirect if we are already on the home/splash page
                if (!isHomePage()) {
                    window.location.href = "<?= base_url('rvm/home') ?>";
                }
            }, IDLE_TIME);
        }

        // Listen for user activity
        window.addEventListener('load', resetTimer);
        document.addEventListener('mousemove', resetTimer);
        document.addEventListener('keypress', resetTimer);
        document.addEventListener('click', resetTimer);
        document.addEventListener('touchstart', resetTimer); // Crucial for touchscreens
    })();
</script>

</body>
</html>
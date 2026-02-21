<script>
    document.addEventListener("DOMContentLoaded", function() {
        const toggleBtn = document.getElementById("toggleBtn");
        const body = document.body;

        if (toggleBtn) {
            toggleBtn.addEventListener("click", function(e) {
                e.preventDefault(); // Prevent default button behavior
                
                // Toggle the class
                body.classList.toggle("collapsed");
                console.log("Button Clicked. Body class is now:", body.className);

                // Save preference
                const isCollapsed = body.classList.contains("collapsed");
                localStorage.setItem("sidebarState", isCollapsed ? "collapsed" : "expanded");
            });
        } else {
            console.error("Error: toggleBtn not found in the DOM");
        }

        // Apply saved preference on load
        if (localStorage.getItem("sidebarState") === "collapsed") {
            body.classList.add("collapsed");
        }
    });
</script>

<footer class="footer">
    <p>
        &copy; <?= date('Y'); ?> Bed & Breakfast Management System
        <span>| System Admin Panel</span>
    </p>
</footer>

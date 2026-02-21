document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. SIDEBAR TOGGLE LOGIC ---
    const body = document.body;
    const toggleBtn = document.getElementById('toggleBtn');

    // Load User Preference on startup
    if (localStorage.getItem('sidebarState') === 'collapsed') {
        body.classList.add('collapsed');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            body.classList.toggle('collapsed');
            
            // Save state
            const isCollapsed = body.classList.contains('collapsed');
            localStorage.setItem('sidebarState', isCollapsed ? 'collapsed' : 'expanded');
        });
    }

    // --- 2. TABLE ROW EXPANSION (Support Tickets) ---
    document.querySelectorAll('.table tr:not(.sub-row)').forEach(row => {
        row.addEventListener('click', () => {
            const nextRow = row.nextElementSibling;
            if (nextRow && nextRow.classList.contains('sub-row')) {
                // Toggle display between 'table-row' and 'none'
                nextRow.style.display = (getComputedStyle(nextRow).display === 'none') ? 'table-row' : 'none';
            }
        });
    });

    // --- 3. CHAT SCROLLING & SENDING ---
    const msgContainer = document.querySelector('.messages-container');
    if (msgContainer) {
        msgContainer.scrollTop = msgContainer.scrollHeight;
    }

    const sendBtn = document.getElementById("sendBtn");
    if (sendBtn) {
        sendBtn.onclick = handleSendMessage;
    }
});

// Separated function for cleanliness
function handleSendMessage() {
    const messageInput = document.getElementById("messageInput");
    const msgStatus = document.getElementById("msgStatus");
    const msg = messageInput.value.trim();

    if (!msg) {
        alert("Please enter a message");
        return;
    }

    fetch("../api/send_message.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: msg })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            msgStatus.innerHTML = "<span style='color:green;'>Message sent!</span>";
            messageInput.value = "";
            // Refresh to see new message
            setTimeout(() => location.reload(), 1000); 
        } else {
            msgStatus.innerHTML = "<span style='color:red;'>Failed to send.</span>";
        }
    })
    .catch(err => {
        console.error(err);
        msgStatus.innerHTML = "<span style='color:red;'>Error sending message.</span>";
    });
}
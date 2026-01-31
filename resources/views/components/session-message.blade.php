
<div id="session-message" class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative transition-opacity duration-500"
        role="alert">
        <span class="block sm:inline">{{ session('message') }}</span>
    </div>
</div>

<script>
    setTimeout(() => {
        const wrapper = document.getElementById('session-message');
        if (!wrapper) return;
        const alert = wrapper.querySelector('[role="alert"]');
        if (alert) {
            alert.classList.add('opacity-0');
            alert.addEventListener('transitionend', () => wrapper.remove(), {
                once: true
            });
        } else {
            wrapper.remove();
        }
    }, 3000);
</script>

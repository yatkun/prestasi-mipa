<div id="toastContainer" class="fixed bottom-4 right-4 z-50 space-y-2 pointer-events-none"></div>

<script>
    // Handle Livewire events
    document.addEventListener('livewire:init', () => {
        Livewire.on('success', (data) => {
            showToast(data.message || 'Operasi berhasil!', 'success');
        });

        Livewire.on('error', (data) => {
            showToast(data.message || 'Terjadi kesalahan!', 'error');
        });
    });

    function showToast(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto px-4 py-3 rounded-lg shadow-lg flex items-center gap-3 ${
            type === 'success' 
                ? 'bg-green-500 text-white' 
                : 'bg-red-500 text-white'
        }`;
        
        const icon = type === 'success' ? '✓' : '✕';
        toast.innerHTML = `
            <span class="text-lg font-bold flex-shrink-0">${icon}</span>
            <span class="flex-1">${message}</span>
            <button onclick="this.parentElement.remove()" class="text-lg leading-none opacity-70 hover:opacity-100 flex-shrink-0">×</button>
        `;
        
        container.appendChild(toast);
        
        // Add animation
        toast.style.animation = 'slideInRight 0.3s ease-out';
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease-in forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
</script>

<style>
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
</style>

document.addEventListener('DOMContentLoaded', () => {
    const themeToggleBtn = document.getElementById('theme-toggle');
    const htmlElement = document.documentElement;
    const icon = themeToggleBtn?.querySelector('i');

    // Check local storage or system preference
    if (localStorage.getItem('theme') === 'dark' || 
        (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        htmlElement.classList.add('dark');
        if(icon) {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        }
    }

    if(themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            htmlElement.classList.toggle('dark');
            const isDark = htmlElement.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            if (isDark) {
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun');
                icon.style.transform = 'rotate(180deg)';
            } else {
                icon.classList.remove('fa-sun');
                icon.classList.add('fa-moon');
                icon.style.transform = 'rotate(0deg)';
            }
        });
    }

    // Handle Form Floating Labels if needed
    const inputs = document.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement.classList.add('is-focused');
        });
        input.addEventListener('blur', () => {
            input.parentElement.classList.remove('is-focused');
        });
    });
});

// Confirmation Modal Functionality
function confirmDelete(url, itemName) {
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 z-[100] flex items-center justify-center bg-slate-950/60 backdrop-blur-sm opacity-0 transition-opacity duration-300';
    modal.innerHTML = `
        <div class="bg-white dark:bg-slate-900 rounded-3xl shadow-2xl max-w-sm w-full mx-4 p-8 transform scale-90 transition-transform duration-300 border border-slate-100 dark:border-slate-800">
            <div class="flex items-center justify-center w-16 h-16 rounded-2xl bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 mx-auto mb-6">
                <i class="fa-solid fa-triangle-exclamation text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-center text-slate-900 dark:text-white mb-2">Delete ${itemName}?</h3>
            <p class="text-slate-500 dark:text-slate-400 text-center text-sm mb-8 leading-relaxed">Are you sure you want to delete this ${itemName}? This action is permanent and cannot be reversed.</p>
            <div class="flex gap-4">
                <button id="cancel-btn" class="flex-1 px-4 py-3 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 rounded-xl font-semibold transition-all">Cancel</button>
                <a href="${url}" class="flex-1 px-4 py-3 bg-red-600 hover:bg-red-700 text-white text-center rounded-xl font-semibold shadow-lg shadow-red-500/30 transition-all">Delete Now</a>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Trigger animations
    setTimeout(() => {
        modal.classList.add('opacity-100');
        modal.querySelector('div').classList.remove('scale-90');
    }, 10);

    const close = () => {
        modal.classList.remove('opacity-100');
        modal.querySelector('div').classList.add('scale-90');
        setTimeout(() => modal.remove(), 300);
    };

    modal.querySelector('#cancel-btn').addEventListener('click', close);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) close();
    });
}

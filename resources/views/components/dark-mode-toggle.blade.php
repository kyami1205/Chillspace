<div class="flex w-full justify-end ml-auto pb-4" style="margin-left: auto;" x-data="{
    mode: localStorage.getItem('theme') || 'light',
    init() {
        if (this.mode === 'system') {
            this.mode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        }
        this.apply(this.mode);
    },
    toggle() {
        this.mode = this.mode === 'dark' ? 'light' : 'dark';
        this.apply(this.mode);
        localStorage.setItem('theme', this.mode);
    },
    apply(val) {
        if (val === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
}">
    <button @click="toggle()" 
            class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors duration-200 focus:outline-none p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800"
            title="Toggle Dark Mode">
        
        <!-- Sun (Show when Dark to switch to Light) -->
        <svg x-show="mode === 'dark'" style="width: 20px; height: 20px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
        </svg>

        <!-- Moon (Show when Light to switch to Dark) -->
        <svg x-show="mode === 'light'" style="width: 20px; height: 20px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
             <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
        </svg>
    </button>
</div>

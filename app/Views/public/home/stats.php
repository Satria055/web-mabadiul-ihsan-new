<section class="relative py-24 bg-primary-dark overflow-hidden">
    
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full object-cover" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="islamic-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M0 20L20 0L40 20L20 40Z" fill="none" stroke="#D4AF37" stroke-width="1"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#islamic-pattern)" />
        </svg>
    </div>

    <div class="absolute inset-0 bg-gradient-to-r from-primary-dark via-primary to-primary-dark opacity-90"></div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12 text-center">
            
            <div x-data="{ current: 0, target: <?= esc($landing['stat_students'] ?? 1250) ?> }" x-intersect.once="let interval = setInterval(() => { if(current < target) { current += Math.ceil(target / 50); } else { current = target; clearInterval(interval); } }, 30)">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center text-secondary border border-white/20 shadow-inner">
                        <i class="ph-fill ph-users-three text-3xl"></i>
                    </div>
                </div>
                <h3 class="font-sans text-5xl md:text-6xl font-black text-white mb-2 tracking-tighter drop-shadow-md">
                    <span x-text="current">0</span>+
                </h3>
                <p class="text-secondary font-sans text-sm font-bold tracking-widest uppercase mt-3">Peserta Didik</p>
            </div>

            <div x-data="{ current: 0, target: <?= esc($landing['stat_teachers'] ?? 85) ?> }" x-intersect.once="let interval = setInterval(() => { if(current < target) { current += Math.ceil(target / 50); } else { current = target; clearInterval(interval); } }, 30)">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center text-secondary border border-white/20 shadow-inner">
                        <i class="ph-fill ph-chalkboard-teacher text-3xl"></i>
                    </div>
                </div>
                <h3 class="font-sans text-5xl md:text-6xl font-black text-white mb-2 tracking-tighter drop-shadow-md">
                    <span x-text="current">0</span>
                </h3>
                <p class="text-secondary font-sans text-sm font-bold tracking-widest uppercase mt-3">Guru & Staff</p>
            </div>

            <div x-data="{ current: 0, target: <?= esc($landing['stat_awards'] ?? 120) ?> }" x-intersect.once="let interval = setInterval(() => { if(current < target) { current += Math.ceil(target / 50); } else { current = target; clearInterval(interval); } }, 30)">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center text-secondary border border-white/20 shadow-inner">
                        <i class="ph-fill ph-trophy text-3xl"></i>
                    </div>
                </div>
                <h3 class="font-sans text-5xl md:text-6xl font-black text-white mb-2 tracking-tighter drop-shadow-md">
                    <span x-text="current">0</span>+
                </h3>
                <p class="text-secondary font-sans text-sm font-bold tracking-widest uppercase mt-3">Penghargaan</p>
            </div>

            <div x-data="{ current: 0, target: <?= esc($landing['stat_years'] ?? 25) ?> }" x-intersect.once="let interval = setInterval(() => { if(current < target) { current += Math.ceil(target / 50); } else { current = target; clearInterval(interval); } }, 50)">
                <div class="flex justify-center mb-6">
                    <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center text-secondary border border-white/20 shadow-inner">
                        <i class="ph-fill ph-buildings text-3xl"></i>
                    </div>
                </div>
                <h3 class="font-sans text-5xl md:text-6xl font-black text-white mb-2 tracking-tighter drop-shadow-md">
                    <span x-text="current">0</span><span class="text-3xl md:text-4xl font-bold tracking-normal opacity-90 ml-1">Th</span>
                </h3>
                <p class="text-secondary font-sans text-sm font-bold tracking-widest uppercase mt-3">Tahun Mengabdi</p>
            </div>

        </div>
    </div>
</section>
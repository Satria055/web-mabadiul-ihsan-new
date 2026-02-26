<div class="relative z-30 container mx-auto px-4 -mt-24 md:-mt-32 mb-24">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-10">
        
        <?php if(!empty($home_programs)): ?>
            <?php foreach($home_programs as $index => $prog): 
                // Jika index ke-2 (kartu ke-3), gunakan styling warna primary khusus
                $isHighlighted = ($index == 2);
                
                // Decode JSON features dari database
                $features = !empty($prog['features']) ? json_decode($prog['features'], true) : [];
            ?>
            
            <div class="group <?= $isHighlighted ? 'bg-primary text-white border-secondary shadow-[0_20px_40px_-10px_rgba(128,0,0,0.4)] hover:shadow-[0_30px_60px_-10px_rgba(128,0,0,0.5)]' : 'bg-white border-transparent shadow-[0_10px_40px_-15px_rgba(0,0,0,0.1)] hover:shadow-[0_20px_50px_-15px_rgba(0,0,0,0.15)]' ?> rounded-[2rem] p-8 border-b-[6px] hover:border-secondary transition-all duration-500 transform hover:-translate-y-3 relative overflow-hidden flex flex-col h-full">
                
                <?php if($isHighlighted): ?>
                    <div class="absolute top-0 right-0 opacity-[0.08] pointer-events-none group-hover:scale-110 group-hover:rotate-3 transition-all duration-700 ease-in-out">
                        <i class="ph-fill ph-mosque text-[200px] -mr-16 -mt-16"></i>
                    </div>
                <?php endif; ?>

                <div class="flex items-center gap-5 mb-6 relative z-10">
                    <div class="w-16 h-16 shrink-0 <?= $isHighlighted ? 'bg-white/10 text-secondary backdrop-blur-sm group-hover:bg-secondary group-hover:text-primary' : 'bg-primary/5 text-primary group-hover:bg-primary group-hover:text-secondary' ?> rounded-2xl flex items-center justify-center transition-colors duration-500">
                        <i class="ph-fill <?= esc($prog['icon']) ?> text-[2.5rem]"></i>
                    </div>
                    
                    <h3 class="font-serif font-bold text-xl md:text-2xl leading-tight <?= $isHighlighted ? 'text-white' : 'text-neutral-800 group-hover:text-primary' ?> transition-colors duration-300">
                        <?= esc($prog['title']) ?>
                    </h3>
                </div>
                
                <p class="<?= $isHighlighted ? 'text-white/80 border-white/20' : 'text-neutral-500 border-neutral-200' ?> mb-6 text-[0.925rem] leading-relaxed border-b border-dashed pb-6 font-light relative z-10 flex-grow">
                    <?= esc($prog['description']) ?>
                </p>
                
                <ul class="space-y-4 mb-8 relative z-10">
                    <?php if(is_array($features)): foreach($features as $feat): ?>
                        <li class="flex items-start gap-3 <?= $isHighlighted ? 'text-white/90' : 'text-neutral-700' ?> text-sm font-medium">
                            <i class="ph-fill <?= $isHighlighted ? 'ph-circle text-[10px] mt-1' : 'ph-check-circle text-lg mt-0.5' ?> text-secondary shrink-0"></i>
                            <span class="leading-relaxed"><?= esc($feat) ?></span>
                        </li>
                    <?php endforeach; endif; ?>
                </ul>

                <div class="mt-auto relative z-10 pt-2">
                    <a href="<?= base_url('program') ?>" class="inline-flex items-center gap-3 <?= $isHighlighted ? 'text-secondary hover:text-white' : 'text-primary hover:text-secondary' ?> font-bold text-xs tracking-[0.15em] uppercase transition-colors group-hover:gap-4 duration-300">
                        Selengkapnya <i class="ph-bold ph-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>
<section class="py-24 bg-neutral-50" id="unit-pendidikan">
    <div class="container mx-auto px-4">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h4 class="text-primary font-bold tracking-widest uppercase mb-3 text-sm">Unit Pendidikan</h4>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-neutral-800 mb-6">Membangun Generasi Cerdas & Berakhlak</h2>
            <div class="w-24 h-1 bg-secondary mx-auto rounded-full mb-6"></div>
            <p class="text-neutral-500 font-light">Kami menyediakan jenjang pendidikan lengkap mulai dari tingkat dasar hingga menengah, serta pendidikan diniyah yang terintegrasi.</p>
        </div>

        <div x-data="{ activeTab: 'formal' }">
            
            <div class="flex justify-center mb-12">
                <div class="inline-flex bg-white p-1.5 rounded-full shadow-lg border border-neutral-100 flex-col md:flex-row gap-2 md:gap-0">
                    
                    <button @click="activeTab = 'formal'" 
                            :class="activeTab === 'formal' ? 'bg-primary text-white shadow-md' : 'text-neutral-500 hover:text-primary'"
                            class="px-8 py-3 rounded-full text-sm font-bold transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="ph-bold ph-student"></i> PENDIDIKAN FORMAL
                    </button>
                    
                    <button @click="activeTab = 'nonformal'" 
                            :class="activeTab === 'nonformal' ? 'bg-primary text-white shadow-md' : 'text-neutral-500 hover:text-primary'"
                            class="px-8 py-3 rounded-full text-sm font-bold transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="ph-bold ph-mosque"></i> NON-FORMAL & PESANTREN
                    </button>

                </div>
            </div>

            <div x-show="activeTab === 'formal'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <?php if(!empty($formal_units)): ?>
                    <?php foreach($formal_units as $unit): ?>
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg group hover:shadow-2xl transition-all duration-300 border border-neutral-100 flex flex-col h-full">
                            
                            <div class="h-48 bg-neutral-100 relative overflow-hidden shrink-0">
                                <?php if($unit['hero_image'] != 'default-hero.jpg'): ?>
                                    <img src="<?= base_url('uploads/units/' . $unit['hero_image']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-primary/20 group-hover:bg-primary/10 transition-colors"></div>
                                <?php else: ?>
                                    <div class="absolute inset-0 bg-primary/5 flex items-center justify-center group-hover:bg-primary/10 transition-colors">
                                        <?php if($unit['logo'] != 'default-logo.png'): ?>
                                            <img src="<?= base_url('uploads/units/' . $unit['logo']) ?>" class="h-24 object-contain">
                                        <?php else: ?>
                                            <i class="ph-fill ph-graduation-cap text-6xl text-primary/30"></i>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="p-8 flex flex-col flex-grow">
                                <h3 class="font-serif text-xl font-bold text-neutral-800 mb-2 group-hover:text-primary transition-colors">
                                    <?= esc($unit['name']) ?>
                                </h3>
                                <div class="text-sm text-neutral-500 mb-6 leading-relaxed line-clamp-3">
                                    <?= strip_tags($unit['description'] ?? 'Unit pendidikan unggulan kami.') ?>
                                </div>
                                <div class="mt-auto">
                                    <a href="<?= base_url('pendidikan/' . $unit['slug']) ?>" class="text-primary text-sm font-bold tracking-wide border-b-2 border-primary/20 pb-1 hover:border-primary transition-colors inline-flex items-center gap-1">
                                        LIHAT PROFIL <i class="ph-bold ph-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-10 text-neutral-400">
                        Belum ada data unit formal.
                    </div>
                <?php endif; ?>

            </div>

            <div x-show="activeTab === 'nonformal'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="grid grid-cols-1 md:grid-cols-2 gap-8" style="display: none;">
                
                <?php if(!empty($nonformal_units)): ?>
                    <?php foreach($nonformal_units as $unit): ?>
                        <div class="flex flex-col md:flex-row bg-white rounded-2xl overflow-hidden shadow-lg border border-neutral-100 group h-full hover:shadow-xl transition-all">
                            
                            <div class="md:w-2/5 bg-primary relative flex items-center justify-center p-6 min-h-[150px]">
                                <div class="absolute inset-0 bg-[url('<?= base_url('assets/img/arabic.png') ?>')] bg-repeat opacity-10"></div>
                                <?php if($unit['logo'] != 'default-logo.png'): ?>
                                    <img src="<?= base_url('uploads/units/' . $unit['logo']) ?>" class="w-24 h-24 object-contain brightness-0 invert opacity-90 relative z-10">
                                <?php else: ?>
                                    <i class="ph-fill ph-mosque text-6xl text-white/50 relative z-10"></i>
                                <?php endif; ?>
                            </div>

                            <div class="p-8 md:w-3/5 flex flex-col justify-center">
                                <h3 class="font-serif text-xl font-bold text-neutral-800 mb-2 group-hover:text-primary transition-colors">
                                    <?= esc($unit['name']) ?>
                                </h3>
                                <div class="text-sm text-neutral-500 mb-6 line-clamp-2">
                                    <?= strip_tags($unit['description'] ?? 'Program pendidikan keagamaan.') ?>
                                </div>
                                <div>
                                    <a href="<?= base_url('pendidikan/' . $unit['slug']) ?>" class="text-primary text-sm font-bold flex items-center gap-2 hover:gap-3 transition-all">
                                        SELENGKAPNYA <i class="ph-bold ph-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                     <div class="col-span-2 text-center py-10 text-neutral-400">
                        Belum ada data unit non-formal.
                    </div>
                <?php endif; ?>

            </div>

        </div>
    </div>
</section>
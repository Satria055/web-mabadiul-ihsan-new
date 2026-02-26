<!DOCTYPE html>
<html lang="id" class="scroll-smooth bg-neutral-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="turbo-cache-control" content="no-preview">
    <title><?= $title ?? "Yayasan Mabadi'ul Ihsan" ?></title>

    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/favicon.png') ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    
    <style>
        [x-cloak] { display: none !important; }
        .turbo-progress-bar { height: 3px; background-color: #D4AF37; }
    </style>

    <script type="module">
        import 'https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.4/+esm';
    </script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body class="font-sans antialiased text-neutral-900 flex flex-col min-h-screen">

    <?= $this->include('_partials/public/header') ?>

    <main class="flex-grow" id="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('_partials/public/cta') ?>

    <?= $this->include('_partials/public/footer') ?>


    <div 
        x-data="{ show: false }" 
        @scroll.window="show = (window.pageYOffset > 400)"
        class="fixed bottom-6 right-6 md:bottom-10 md:right-10 z-[99]"
        x-cloak
        >
        <button 
            @click="window.scrollTo({top: 0, behavior: 'smooth'})"
            :class="show ? 'translate-y-0 opacity-100' : 'translate-y-10 opacity-0 pointer-events-none'"
            class="flex items-center justify-center w-12 h-12 md:w-14 md:h-14 bg-secondary text-primary-dark rounded-full shadow-[0_5px_20px_rgba(212,175,55,0.4)] hover:bg-secondary-light transition-all duration-500 focus:outline-none group"
            aria-label="Kembali ke atas"
        >
            <i class="ph-bold ph-caret-up text-2xl md:text-3xl group-hover:-translate-y-1 transition-transform"></i>
        </button>
    </div>

</body>
</html>
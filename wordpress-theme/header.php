<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <style>
        body { font-family: 'Montserrat', sans-serif; }
        .clip-diagonal { clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%); }
        .clip-diagonal-reverse { clip-path: polygon(0 15%, 100% 0, 100% 100%, 0 100%); }
    </style>
</head>
<body <?php body_class('flex flex-col min-h-screen text-gray-800 bg-white'); ?>>

<nav class="fixed w-full z-50 bg-white/95 backdrop-blur-sm py-4 border-b border-gray-100 transition-all duration-300">
    <div class="container mx-auto px-4 md:px-8 flex justify-between items-center">
        <!-- Logo Area -->
        <a href="<?php echo home_url('/'); ?>" class="flex items-center">
            <img 
                src="https://i.imgur.com/W9sdyEd.png" 
                alt="IGP - Negócios de Impacto" 
                class="h-10 md:h-14 w-auto object-contain"
            />
        </a>

        <!-- Desktop Navigation -->
        <div class="hidden lg:flex items-center gap-8">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'flex items-center gap-8',
                    'items_wrap' => '<ul class="%2$s">%3$s</ul>',
                    'walker' => new IGP_Tailwind_Walker(),
                ));
            } else {
                // Fallback if no menu is assigned
                echo '<a href="' . home_url('/') . '" class="text-sm font-bold uppercase tracking-wide text-gray-600 hover:text-igp-green">Home</a>';
                echo '<a href="' . home_url('/atuacoes') . '" class="text-sm font-bold uppercase tracking-wide text-gray-600 hover:text-igp-green">Atuações</a>';
                echo '<a href="' . home_url('/servicos') . '" class="text-sm font-bold uppercase tracking-wide text-gray-600 hover:text-igp-green">Serviços</a>';
                echo '<a href="' . home_url('/advocacy') . '" class="text-sm font-bold uppercase tracking-wide text-gray-600 hover:text-igp-green">Advocacy</a>';
                echo '<a href="' . home_url('/contato') . '" class="text-sm font-bold uppercase tracking-wide text-gray-600 hover:text-igp-green">Contato</a>';
            }
            ?>
        </div>

        <!-- CTA Button -->
        <div class="hidden lg:block">
            <a href="<?php echo home_url('/contato'); ?>" class="bg-igp-yellow text-igp-blue font-bold py-2 px-6 rounded-full hover:bg-igp-blue hover:text-white transition-all duration-300 shadow-md">
                Fale Conosco
            </a>
        </div>

        <!-- Mobile Menu Button -->
        <button class="lg:hidden text-igp-blue focus:outline-none" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
            <i data-lucide="menu" class="w-8 h-8"></i>
        </button>
    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="hidden lg:hidden absolute top-full left-0 w-full bg-white shadow-xl border-t border-gray-100 animate-fade-in-down">
        <div class="flex flex-col p-4 space-y-4">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'items_wrap' => '%3$s',
                    'walker' => new IGP_Tailwind_Walker(), // Reusing walker for simplicity, though styling might need tweaks for mobile
                ));
            } else {
                ?>
                <a href="<?php echo home_url('/'); ?>" class="flex items-center justify-between text-lg font-bold text-igp-blue border-b border-gray-100 pb-2">Home</a>
                <a href="<?php echo home_url('/atuacoes'); ?>" class="flex items-center justify-between text-lg font-bold text-igp-blue border-b border-gray-100 pb-2">Atuações</a>
                <a href="<?php echo home_url('/servicos'); ?>" class="flex items-center justify-between text-lg font-bold text-igp-blue border-b border-gray-100 pb-2">Serviços</a>
                <a href="<?php echo home_url('/advocacy'); ?>" class="flex items-center justify-between text-lg font-bold text-igp-blue border-b border-gray-100 pb-2">Advocacy</a>
                <?php
            }
            ?>
            <a href="<?php echo home_url('/contato'); ?>" class="bg-igp-yellow text-igp-blue font-bold py-3 text-center rounded-full mt-4">Fale Conosco</a>
        </div>
    </div>
</nav>
<main class="flex-grow pt-20">

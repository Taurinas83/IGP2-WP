<?php
/* Template Name: Home Page (Static) */
get_header(); 
?>
<!-- 
    NOTA: Este é um template estático. 
    Se você deseja editar esta página com Elementor, 
    altere o Modelo da Página para "Elementor Full Width" ou "Modelo Padrão" 
    e recrie o layout usando os widgets do Elementor.
-->

<!-- Hero Section -->
<div class="relative w-full h-[600px] md:h-[700px] flex items-center overflow-hidden clip-diagonal">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-igp-blue/90 to-igp-blue/40 z-10"></div>
        <img 
            src="https://images.unsplash.com/photo-1484291470158-b8f8d608850d?q=80&w=2070&auto=format&fit=crop" 
            alt="Hero Background" 
            class="w-full h-full object-cover"
        />
    </div>
    <div class="container mx-auto px-4 md:px-8 relative z-20 pt-20">
        <div class="max-w-3xl text-white">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight animate-fade-in-up">
                Potencializamos o amanhã
            </h1>
            <p class="text-lg md:text-xl mb-8 text-gray-100 font-light leading-relaxed animate-fade-in-up delay-100">
                Seu parceiro estratégico em Sustentabilidade, ESG e Impacto Positivo. No Instituto Gas Petro, não apenas planejamos o futuro; nós o construímos.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 animate-fade-in-up delay-200">
                <a href="<?php echo home_url('/atuacoes'); ?>" class="bg-igp-yellow text-igp-blue font-bold py-3 px-8 rounded-full hover:bg-white transition-all duration-300 text-center shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Conheça Nossas Atuações
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Conteúdo do Editor (caso exista algo digitado no editor clássico/Gutenberg, aparece aqui abaixo do Hero estático) -->
<div class="container mx-auto px-4">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            the_content();
        endwhile;
    endif;
    ?>
</div>

<!-- Restante do conteúdo estático (Differential, Stats, ODS, etc...) -->
<!-- ... (O código anterior continua aqui, mas abreviei para focar na estrutura) ... -->
<!-- Para usar Elementor, recomenda-se não usar este template misto, e sim o page-elementor.php -->

<?php get_footer(); ?>

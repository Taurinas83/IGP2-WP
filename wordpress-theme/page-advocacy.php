<?php
/* Template Name: Advocacy */
get_header(); 
?>

<!-- Hero -->
<div class="relative w-full h-[600px] md:h-[700px] flex items-center overflow-hidden clip-diagonal">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-igp-blue/90 to-igp-blue/40 z-10"></div>
        <img 
            src="https://images.unsplash.com/photo-1621451537084-482c73073a0f?q=80&w=1974&auto=format&fit=crop" 
            alt="Hero Background" 
            class="w-full h-full object-cover"
        />
    </div>
    <div class="container mx-auto px-4 md:px-8 relative z-20 pt-20">
        <div class="max-w-3xl text-white">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight animate-fade-in-up">
                Por que o Agora é o nosso único tempo
            </h1>
            <p class="text-lg md:text-xl mb-8 text-gray-100 font-light leading-relaxed animate-fade-in-up delay-100">
                Não atuamos apenas por dever, mas por necessidade sistêmica. Entenda os dados que moldam nossas frentes de trabalho.
            </p>
        </div>
    </div>
</div>

<!-- Urgent Data Grid -->
<section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            
            <!-- Microplastics -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-red-50 p-6 flex items-center gap-4 border-b border-red-100">
                    <i data-lucide="alert-triangle" class="text-red-500 w-8 h-8"></i>
                    <h3 class="text-xl font-bold text-gray-800">Oceanos e Microplásticos</h3>
                </div>
                <div class="p-8">
                    <p class="font-bold text-4xl text-igp-blue mb-2">11 Milhões</p>
                    <p class="text-gray-500 mb-6">de toneladas de plástico entram nos oceanos anualmente.</p>
                    <p class="text-gray-700 leading-relaxed">
                        Microplásticos já foram detectados em tecidos humanos. É uma crise de saúde pública. Nossa engenharia atua para interceptar esse ciclo.
                    </p>
                </div>
            </div>

            <!-- Amazonia Azul -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-blue-50 p-6 flex items-center gap-4 border-b border-blue-100">
                    <i data-lucide="activity" class="text-blue-500 w-8 h-8"></i>
                    <h3 class="text-xl font-bold text-gray-800">Amazônia Azul</h3>
                </div>
                <div class="p-8">
                    <p class="font-bold text-4xl text-igp-blue mb-2">4.5 Mi km²</p>
                    <p class="text-gray-500 mb-6">Metade do território terrestre brasileiro.</p>
                    <p class="text-gray-700 leading-relaxed">
                        Por onde passa 95% do comércio exterior. A soberania e a economia do futuro dependem do uso sustentável deste mar territorial.
                    </p>
                </div>
            </div>

            <!-- Biodiversity -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-green-50 p-6 flex items-center gap-4 border-b border-green-100">
                    <i data-lucide="clock" class="text-green-600 w-8 h-8"></i>
                    <h3 class="text-xl font-bold text-gray-800">Biodiversidade</h3>
                </div>
                <div class="p-8">
                    <p class="font-bold text-4xl text-igp-blue mb-2">69%</p>
                    <p class="text-gray-500 mb-6">Perda de populações de vida selvagem desde 1970.</p>
                    <p class="text-gray-700 leading-relaxed">
                        Estamos próximos de "pontos de não retorno". Nossos projetos focam na recomposição imediata do capital natural.
                    </p>
                </div>
            </div>

            <!-- Education -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <div class="bg-yellow-50 p-6 flex items-center gap-4 border-b border-yellow-100">
                    <i data-lucide="brain" class="text-yellow-600 w-8 h-8"></i>
                    <h3 class="text-xl font-bold text-gray-800">Crise Cognitiva</h3>
                </div>
                <div class="p-8">
                    <p class="font-bold text-4xl text-igp-blue mb-2">Efeito Flynn</p>
                    <p class="text-gray-500 mb-6">Reverso (Estagnação do QI).</p>
                    <p class="text-gray-700 leading-relaxed">
                        Sem uma base educacional sólida, a população torna-se incapaz de operar soluções de sustentabilidade.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Treinão Brasil Highlight -->
<section class="py-16 md:py-24 bg-igp-blue text-center">
    <div class="container mx-auto px-4 md:px-8">
        <h2 class="text-3xl font-bold text-white mb-6">Projeto Treinão Brasil 🏃‍♂️🇧🇷</h2>
        <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-8">
            O Brasil ocupa o topo do ranking mundial em prevalência de ansiedade. "Mente sã, corpo são" é uma premissa técnica para a produtividade e engajamento climático.
        </p>
        <button class="bg-white text-igp-blue font-bold py-3 px-8 rounded-full hover:bg-igp-green hover:text-white transition-colors">
            Conheça o Programa
        </button>
    </div>
</section>

<?php get_footer(); ?>

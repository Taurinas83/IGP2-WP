<?php
/* Template Name: Atuacoes */
get_header(); 
?>

<!-- Hero -->
<div class="relative w-full h-[600px] md:h-[700px] flex items-center overflow-hidden clip-diagonal">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-igp-blue/90 to-igp-blue/40 z-10"></div>
        <img 
            src="https://images.unsplash.com/photo-1518173946687-a4c8892bbd9f?q=80&w=2070&auto=format&fit=crop" 
            alt="Hero Background" 
            class="w-full h-full object-cover"
        />
    </div>
    <div class="container mx-auto px-4 md:px-8 relative z-20 pt-20">
        <div class="max-w-3xl text-white">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight animate-fade-in-up">
                Engenharia de Impacto e Gestão Estratégica
            </h1>
            <p class="text-lg md:text-xl mb-8 text-gray-100 font-light leading-relaxed animate-fade-in-up delay-100">
                Operamos na intersecção entre ciência, estratégia e execução in-house.
            </p>
        </div>
    </div>
</div>

<section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 md:px-8">
        <div class="max-w-4xl mx-auto mb-16 text-center">
            <h2 class="text-3xl font-bold text-igp-blue mb-6">Nossa Metodologia: O Ciclo de Entrega IGP</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-8">
                <div class="bg-gray-50 p-4 rounded border-b-4 border-igp-green shadow-sm">
                    <span class="text-2xl font-bold text-igp-green block mb-2">1</span>
                    <span class="font-semibold text-gray-700">Diagnóstico & PD&I</span>
                </div>
                <div class="bg-gray-50 p-4 rounded border-b-4 border-igp-green shadow-sm">
                    <span class="text-2xl font-bold text-igp-green block mb-2">2</span>
                    <span class="font-semibold text-gray-700">Desenvolvimento In-house</span>
                </div>
                <div class="bg-gray-50 p-4 rounded border-b-4 border-igp-green shadow-sm">
                    <span class="text-2xl font-bold text-igp-green block mb-2">3</span>
                    <span class="font-semibold text-gray-700">Execução & Monitoramento</span>
                </div>
                <div class="bg-gray-50 p-4 rounded border-b-4 border-igp-green shadow-sm">
                    <span class="text-2xl font-bold text-igp-green block mb-2">4</span>
                    <span class="font-semibold text-gray-700">Relatório de Impacto</span>
                </div>
            </div>
        </div>

        <div class="space-y-16">
            <!-- Oceanos -->
            <div class="flex flex-col md:flex-row gap-8 items-center">
                <div class="w-full md:w-1/3 p-8 rounded-2xl shadow-xl flex items-center justify-center bg-blue-600">
                    <i data-lucide="waves" class="w-12 h-12 text-white"></i>
                </div>
                <div class="w-full md:w-2/3">
                    <span class="text-sm font-bold tracking-widest text-gray-500 uppercase mb-2 block">ODS 14 (Vida na Água)</span>
                    <h3 class="text-2xl md:text-3xl font-bold text-igp-blue mb-4">Oceanos e Microplásticos</h3>
                    <p class="text-lg text-gray-700 mb-4">O IGP é referência no monitoramento e mitigação da poluição por plásticos. Desenvolvemos expedições científicas e tecnologias de contenção para proteger o bioma marinho.</p>
                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-igp-yellow">
                        <span class="font-bold text-gray-800">Ações: </span>
                        <span class="text-gray-600">Mapeamento de resíduos poliméricos, análise de qualidade da água e programas de recuperação.</span>
                    </div>
                </div>
            </div>

            <!-- Amazônia Azul -->
            <div class="flex flex-col md:flex-row-reverse gap-8 items-center">
                <div class="w-full md:w-1/3 p-8 rounded-2xl shadow-xl flex items-center justify-center bg-igp-blue">
                    <i data-lucide="ship" class="w-12 h-12 text-white"></i>
                </div>
                <div class="w-full md:w-2/3">
                    <span class="text-sm font-bold tracking-widest text-gray-500 uppercase mb-2 block">Gestão de Recursos Oceânicos</span>
                    <h3 class="text-2xl md:text-3xl font-bold text-igp-blue mb-4">Amazônia Azul</h3>
                    <p class="text-lg text-gray-700 mb-4">Atuamos na valorização estratégica do patrimônio marinho brasileiro, integrando desenvolvimento econômico com conservação.</p>
                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-igp-yellow">
                        <span class="font-bold text-gray-800">Ações: </span>
                        <span class="text-gray-600">Projetos de economia azul, suporte à infraestrutura portuária sustentável.</span>
                    </div>
                </div>
            </div>

            <!-- Clima -->
            <div class="flex flex-col md:flex-row gap-8 items-center">
                <div class="w-full md:w-1/3 p-8 rounded-2xl shadow-xl flex items-center justify-center bg-red-500">
                    <i data-lucide="factory" class="w-12 h-12 text-white"></i>
                </div>
                <div class="w-full md:w-2/3">
                    <span class="text-sm font-bold tracking-widest text-gray-500 uppercase mb-2 block">ODS 13 (Ação Climática)</span>
                    <h3 class="text-2xl md:text-3xl font-bold text-igp-blue mb-4">Clima e Descarbonização</h3>
                    <p class="text-lg text-gray-700 mb-4">Ajudamos empresas a navegarem na transição para a economia de baixo carbono através de soluções práticas de mitigação.</p>
                    <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-igp-yellow">
                        <span class="font-bold text-gray-800">Ações: </span>
                        <span class="text-gray-600">Inventários de emissões, estratégias de Net Zero e projetos de resiliência climática.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

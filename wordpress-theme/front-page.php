<?php
/* Template Name: Home Page */
get_header(); 
?>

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

<!-- Differential Section -->
<section class="py-16 md:py-24 pt-0 md:pt-8 bg-white">
    <div class="container mx-auto px-4 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-igp-yellow transform hover:-translate-y-2 transition-transform duration-300">
                <div class="text-igp-blue mb-4"><i data-lucide="users" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-2">Impacto Social & ESG</h3>
                <p class="text-gray-600 font-medium">Estratégias sólidas para um crescimento consciente.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-igp-yellow transform hover:-translate-y-2 transition-transform duration-300">
                <div class="text-igp-blue mb-4"><i data-lucide="globe-2" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-2">Agenda 2030</h3>
                <p class="text-gray-600 font-medium">Alinhamento direto com os Objetivos de Desenvolvimento Sustentável.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-igp-yellow transform hover:-translate-y-2 transition-transform duration-300">
                <div class="text-igp-blue mb-4"><i data-lucide="lightbulb" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-2">PD&I</h3>
                <p class="text-gray-600 font-medium">Pesquisa, Desenvolvimento e Inovação para a nova economia.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Banner -->
<div class="w-full bg-white py-8">
    <div class="container mx-auto px-4 md:px-6">
        <div class="bg-igp-blue rounded-[2.5rem] md:rounded-[3.5rem] shadow-2xl overflow-hidden py-16 md:py-20">
            <div class="container mx-auto px-4 md:px-8">
                <div class="flex flex-wrap justify-center items-center gap-12 md:gap-24 text-center">
                    <div class="flex flex-col items-center group">
                        <span class="text-4xl md:text-6xl font-extrabold text-igp-yellow mb-2 group-hover:scale-110 transition-transform">15+</span>
                        <span class="text-white font-bold uppercase tracking-wider text-sm">Anos de Legado</span>
                    </div>
                    <div class="flex flex-col items-center group">
                        <span class="text-4xl md:text-6xl font-extrabold text-igp-yellow mb-2 group-hover:scale-110 transition-transform">360°</span>
                        <span class="text-white font-bold uppercase tracking-wider text-sm">Gestão Integrada</span>
                    </div>
                    <div class="flex flex-col items-center group">
                        <span class="text-4xl md:text-6xl font-extrabold text-igp-yellow mb-2 group-hover:scale-110 transition-transform">17</span>
                        <span class="text-white font-bold uppercase tracking-wider text-sm">ODS Alinhados</span>
                    </div>
                    <div class="flex flex-col items-center group">
                        <span class="text-4xl md:text-6xl font-extrabold text-igp-yellow mb-2 group-hover:scale-110 transition-transform">100%</span>
                        <span class="text-white font-bold uppercase tracking-wider text-sm">Compromisso Ético</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ODS Section -->
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-igp-green font-bold uppercase tracking-widest text-sm mb-2 block">Nossas Frentes</span>
            <h2 class="text-3xl md:text-4xl font-bold text-igp-blue mb-4">Compromisso com a Agenda 2030</h2>
            <p class="text-gray-600">
                Nossas frentes de trabalho são guiadas pelos Objetivos de Desenvolvimento Sustentável da ONU, atuando de forma sistêmica.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- ODS 14 -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
                <div class="h-48 bg-cover bg-center bg-gray-200" style="background-image: url('https://images.unsplash.com/photo-1468581264429-2548ef9eb732?q=80&w=2074&auto=format&fit=crop')"></div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="flex items-center gap-2 text-igp-blue font-bold mb-3">
                        <i data-lucide="droplets" class="text-igp-blue"></i>
                        <span>ODS 14: Vida na Água</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4 flex-grow">Preservação Oceânica e Combate aos Microplásticos. Soluções de engenharia e gestão para mitigação de resíduos.</p>
                    <a href="<?php echo home_url('/atuacoes'); ?>" class="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                </div>
            </div>
            
            <!-- ODS 13 -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
                <div class="h-48 bg-cover bg-center bg-gray-200" style="background-image: url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=2070&auto=format&fit=crop')"></div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="flex items-center gap-2 text-red-600 font-bold mb-3">
                        <i data-lucide="thermometer"></i>
                        <span>ODS 13: Ação Climática</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4 flex-grow">Descarbonização e Resiliência Climática. Redução da pegada de carbono e estratégias de adaptação.</p>
                    <a href="<?php echo home_url('/atuacoes'); ?>" class="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                </div>
            </div>

            <!-- ODS 15 -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
                <div class="h-48 bg-cover bg-center bg-gray-200" style="background-image: url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=2070&auto=format&fit=crop')"></div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="flex items-center gap-2 text-green-600 font-bold mb-3">
                        <i data-lucide="tree-pine"></i>
                        <span>ODS 15: Vida Terrestre</span>
                    </div>
                    <p class="text-gray-600 text-sm mb-4 flex-grow">Proteção de Ecossistemas e Biodiversidade. Regeneração de solos e preservação de florestas.</p>
                    <a href="<?php echo home_url('/atuacoes'); ?>" class="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mantra Quote -->
<div class="w-full bg-white py-8">
    <div class="container mx-auto px-4 md:px-6">
        <div class="bg-igp-green rounded-[2.5rem] md:rounded-[3.5rem] shadow-2xl overflow-hidden relative py-24 md:py-32">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10"></div>
            <div class="container mx-auto px-4 relative z-10 text-center">
                <blockquote class="text-2xl md:text-4xl font-extrabold text-white leading-tight max-w-4xl mx-auto drop-shadow-sm">
                    "Mais do que educar, transformamos. Construímos caminhos colaborativos para uma sociedade consciente e um futuro sustentável."
                </blockquote>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 md:px-8">
        <div class="flex flex-col md:flex-row items-center gap-12 md:gap-24">
            <div class="w-full md:w-1/2">
                <img 
                    src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=2032&auto=format&fit=crop" 
                    alt="Equipe IGP em reunião estratégica" 
                    class="rounded-[2.5rem] shadow-2xl w-full h-auto object-cover aspect-[4/3] transform hover:scale-[1.02] transition-transform duration-500"
                />
            </div>
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl md:text-4xl font-bold text-igp-blue mb-6">Sobre o Instituto Gas Petro (IGP)</h2>
                <h3 class="text-xl font-bold text-igp-green mb-6 leading-tight">Liderando a Convergência entre Estratégia Corporativa e Regeneração Planetária</h3>
                <p class="text-gray-600 mb-8 leading-relaxed text-lg">
                    Desde 2014, o IGP atua na vanguarda do desenvolvimento sustentável no Brasil. Preenchemos a lacuna entre metas globais e execução técnica, transformando conhecimento em ferramentas práticas.
                </p>
                <ul class="flex flex-col gap-4">
                    <li class="flex items-center gap-3 text-igp-blue font-bold text-lg">
                        <div class="w-3 h-3 bg-igp-yellow rounded-full shadow-sm flex-shrink-0"></div>
                        Oceanos e Microplásticos
                    </li>
                    <li class="flex items-center gap-3 text-igp-blue font-bold text-lg">
                        <div class="w-3 h-3 bg-igp-yellow rounded-full shadow-sm flex-shrink-0"></div>
                        Amazônia Azul
                    </li>
                    <li class="flex items-center gap-3 text-igp-blue font-bold text-lg">
                        <div class="w-3 h-3 bg-igp-yellow rounded-full shadow-sm flex-shrink-0"></div>
                        Biodiversidade
                    </li>
                    <li class="flex items-center gap-3 text-igp-blue font-bold text-lg">
                        <div class="w-3 h-3 bg-igp-yellow rounded-full shadow-sm flex-shrink-0"></div>
                        Impacto Social
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

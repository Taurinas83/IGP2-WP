<?php
/* Template Name: Servicos */
get_header(); 
?>

<!-- Hero -->
<div class="relative w-full h-[600px] md:h-[700px] flex items-center overflow-hidden clip-diagonal">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-igp-blue/90 to-igp-blue/40 z-10"></div>
        <img 
            src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop" 
            alt="Hero Background" 
            class="w-full h-full object-cover"
        />
    </div>
    <div class="container mx-auto px-4 md:px-8 relative z-20 pt-20">
        <div class="max-w-3xl text-white">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight animate-fade-in-up">
                Gestão de Impacto Estratégico - GIE
            </h1>
            <p class="text-lg md:text-xl mb-8 text-gray-100 font-light leading-relaxed animate-fade-in-up delay-100">
                Transformando impostos em projetos de impacto a custo zero. Conectando benefício fiscal a um legado social.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 animate-fade-in-up delay-200">
                <a href="<?php echo home_url('/contato'); ?>" class="bg-igp-yellow text-igp-blue font-bold py-3 px-8 rounded-full hover:bg-white transition-all duration-300 text-center shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Agende uma Reunião
                </a>
            </div>
        </div>
    </div>
</div>

<section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 md:px-8">
        <div class="text-center max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-igp-blue mb-6">A Proposta de Valor</h2>
            <p class="text-xl text-gray-600 leading-relaxed">
                Maximizamos a eficiência de recursos e incentivos fiscais, transformando-os em projetos mensuráveis nas verticais de Educação, Cultura, Esporte, Meio Ambiente, Inovação e Desenvolvimento Social.
            </p>
        </div>
    </div>
</section>

<!-- Solutions Grid -->
<section class="py-16 md:py-24 bg-gray-50">
    <div class="container mx-auto px-4 md:px-8">
        <h2 class="text-3xl font-bold text-igp-blue text-center mb-12">Soluções 360º: Da Estratégia à Execução</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all group">
                <div class="text-igp-green mb-4 transform group-hover:scale-110 transition-transform"><i data-lucide="cog" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-3">Engenharia Fiscal Social</h3>
                <p class="text-gray-600">Diagnóstico especializado para otimização de incentivos.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all group">
                <div class="text-igp-green mb-4 transform group-hover:scale-110 transition-transform"><i data-lucide="target" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-3">Gestão End-to-End</h3>
                <p class="text-gray-600">Da estruturação à prestação de contas.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all group">
                <div class="text-igp-green mb-4 transform group-hover:scale-110 transition-transform"><i data-lucide="bar-chart" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-3">Diretrizes ESG</h3>
                <p class="text-gray-600">Fortalecimento do relacionamento com stakeholders.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all group">
                <div class="text-igp-green mb-4 transform group-hover:scale-110 transition-transform"><i data-lucide="lightbulb" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-3">Alinhamento Global</h3>
                <p class="text-gray-600">Conexão com metas de sustentabilidade da companhia.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all group">
                <div class="text-igp-green mb-4 transform group-hover:scale-110 transition-transform"><i data-lucide="shield-check" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-3">Governança</h3>
                <p class="text-gray-600">Rigor absoluto e conformidade auditável.</p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all group">
                <div class="text-igp-green mb-4 transform group-hover:scale-110 transition-transform"><i data-lucide="file-check" class="w-8 h-8"></i></div>
                <h3 class="text-xl font-bold text-igp-blue mb-3">Segurança Jurídica</h3>
                <p class="text-gray-600">Conformidade total com LGPD e normas do setor.</p>
            </div>
        </div>
    </div>
</section>

<!-- Why IGP -->
<section class="py-16 md:py-24 bg-igp-blue">
    <div class="container mx-auto px-4 md:px-8">
        <div class="flex flex-col md:flex-row items-center gap-12">
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Por que o Instituto Gas Petro?</h2>
                <p class="text-xl text-igp-yellow font-bold mb-6">"Transformamos seus impostos em Projetos de Impacto a custo zero."</p>
                <ul class="space-y-4">
                    <li class="flex gap-3">
                        <div class="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                        <span class="text-gray-200">Expertise em Leis de Incentivo e editais.</span>
                    </li>
                    <li class="flex gap-3">
                        <div class="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                        <span class="text-gray-200">Vivência corporativa no setor de Energia (desde 2014).</span>
                    </li>
                    <li class="flex gap-3">
                        <div class="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                        <span class="text-gray-200">Soluções Tailor-Made para desafios logísticos.</span>
                    </li>
                    <li class="flex gap-3">
                        <div class="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                        <span class="text-gray-200">Success Fee & Exclusividade: Sem custo de consultoria inicial.</span>
                    </li>
                </ul>
            </div>
            <div class="w-full md:w-1/2 bg-white/10 p-8 rounded-2xl backdrop-blur-sm border border-white/20">
                <h3 class="text-2xl font-bold text-white mb-4">Próximos Passos</h3>
                <p class="text-gray-300 mb-6">Transforme seus impostos em Impacto positivo. Agende uma reunião para conhecer nosso portfólio.</p>
                <a href="<?php echo home_url('/contato'); ?>" class="block w-full bg-igp-yellow text-igp-blue font-bold text-center py-4 rounded hover:bg-white transition-colors">
                    Solicitar Reunião
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

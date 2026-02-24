<?php
/* Template Name: Contato */
get_header(); 
?>

<!-- Hero -->
<div class="relative w-full h-[600px] md:h-[700px] flex items-center overflow-hidden clip-diagonal">
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-igp-blue/90 to-igp-blue/40 z-10"></div>
        <img 
            src="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=2069&auto=format&fit=crop" 
            alt="Hero Background" 
            class="w-full h-full object-cover"
        />
    </div>
    <div class="container mx-auto px-4 md:px-8 relative z-20 pt-20">
        <div class="max-w-3xl text-white">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight animate-fade-in-up">
                Vamos Construir o Legado Juntos?
            </h1>
            <p class="text-lg md:text-xl mb-8 text-gray-100 font-light leading-relaxed animate-fade-in-up delay-100">
                O ponto de partida para transformar sua visão em impacto real. Parcerias sólidas são a base para a mudança sistêmica.
            </p>
        </div>
    </div>
</div>

<section class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 md:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <!-- Info Side -->
            <div>
                <h2 class="text-3xl font-bold text-igp-blue mb-6">Entre em Contato</h2>
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Seja você uma liderança empresarial em busca de soluções ESG, um gestor público ou uma organização interessada em apoiar nossas iniciativas, o seu lugar é aqui.
                </p>

                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="bg-igp-green/10 p-3 rounded-full text-igp-green"><i data-lucide="mail" class="w-6 h-6"></i></div>
                        <div>
                            <h4 class="font-bold text-igp-blue">Parcerias Estratégicas</h4>
                            <p class="text-gray-600">contato@institutogaspetro.org</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="bg-igp-green/10 p-3 rounded-full text-igp-green"><i data-lucide="mail" class="w-6 h-6"></i></div>
                        <div>
                            <h4 class="font-bold text-igp-blue">Imprensa e Comunicação</h4>
                            <p class="text-gray-600">comunicacao@institutogaspetro.org</p>
                        </div>
                    </div>
                </div>

                <div class="mt-12">
                    <h4 class="font-bold text-igp-blue mb-4">Conecte-se ao Impacto</h4>
                    <div class="flex gap-4">
                        <a href="#" class="bg-igp-blue text-white p-3 rounded hover:bg-igp-yellow hover:text-igp-blue transition-colors"><i data-lucide="linkedin" class="w-6 h-6"></i></a>
                        <a href="#" class="bg-igp-blue text-white p-3 rounded hover:bg-igp-yellow hover:text-igp-blue transition-colors"><i data-lucide="instagram" class="w-6 h-6"></i></a>
                        <a href="#" class="bg-igp-blue text-white p-3 rounded hover:bg-igp-yellow hover:text-igp-blue transition-colors"><i data-lucide="youtube" class="w-6 h-6"></i></a>
                    </div>
                </div>
            </div>

            <!-- Form Side -->
            <div class="bg-gray-50 p-8 rounded-2xl shadow-lg border border-gray-100">
                <h3 class="text-2xl font-bold text-igp-blue mb-6">Solicitar Consultoria Técnica</h3>
                <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post" class="space-y-4">
                    <input type="hidden" name="action" value="igp_contact_form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Nome Completo</label>
                            <input required name="name" class="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-1">Cargo</label>
                            <input name="role" class="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" />
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">E-mail Corporativo</label>
                        <input required type="email" name="email" class="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Empresa / Instituição</label>
                        <input required name="company" class="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pilar de Interesse</label>
                        <select name="interest" class="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none">
                            <option>Oceanos e Microplásticos</option>
                            <option>Biodiversidade</option>
                            <option>Educação e Saúde</option>
                            <option>ESG / Consultoria Empresarial</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Mensagem</label>
                        <textarea required name="message" rows="4" class="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-igp-yellow text-igp-blue font-bold py-4 rounded hover:bg-igp-blue hover:text-white transition-colors uppercase tracking-wider shadow-md">
                        Enviar Solicitação
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

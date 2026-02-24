</main>

<footer class="bg-igp-blue text-white pt-16 pb-8">
    <div class="container mx-auto px-4 md:px-8">
        
        <!-- Top Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            
            <!-- Brand & Description -->
            <div>
                <a href="<?php echo home_url('/'); ?>" class="inline-block mb-6">
                    <img 
                        src="https://i.imgur.com/Ox48vNt.png" 
                        alt="IGP - Negócios de Impacto" 
                        class="h-16 w-auto object-contain"
                    />
                </a>
                <p class="text-gray-300 text-sm mb-6 leading-relaxed">
                    Liderando a convergência entre estratégia corporativa e regeneração planetária. 
                    Transformamos conhecimento técnico em ferramentas práticas para a economia regenerativa.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="bg-white/10 hover:bg-igp-yellow hover:text-igp-blue p-2 rounded-full transition-all">
                        <i data-lucide="linkedin" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="bg-white/10 hover:bg-igp-yellow hover:text-igp-blue p-2 rounded-full transition-all">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="bg-white/10 hover:bg-igp-yellow hover:text-igp-blue p-2 rounded-full transition-all">
                        <i data-lucide="youtube" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-bold text-igp-yellow mb-6 uppercase tracking-wider">Instituto</h4>
                <ul class="space-y-3 text-sm text-gray-300">
                    <li><a href="<?php echo home_url('/'); ?>" class="hover:text-white hover:underline decoration-igp-green underline-offset-4">Quem Somos</a></li>
                    <li><a href="<?php echo home_url('/atuacoes'); ?>" class="hover:text-white hover:underline decoration-igp-green underline-offset-4">Nossas Atuações</a></li>
                    <li><a href="<?php echo home_url('/servicos'); ?>" class="hover:text-white hover:underline decoration-igp-green underline-offset-4">Soluções Corporativas</a></li>
                    <li><a href="<?php echo home_url('/advocacy'); ?>" class="hover:text-white hover:underline decoration-igp-green underline-offset-4">Dados e Advocacy</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-lg font-bold text-igp-yellow mb-6 uppercase tracking-wider">Contato</h4>
                <ul class="space-y-4 text-sm text-gray-300">
                    <li class="flex items-start gap-3">
                        <i data-lucide="mail" class="mt-1 text-igp-green w-4 h-4 flex-shrink-0"></i>
                        <span>
                            contato@institutogaspetro.org<br/>
                            comunicacao@institutogaspetro.org
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="mt-1 text-igp-green w-4 h-4 flex-shrink-0"></i>
                        <span>
                            São Paulo / SP<br/>
                            Brasil
                        </span>
                    </li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="text-lg font-bold text-igp-yellow mb-6 uppercase tracking-wider">Fique Conectado</h4>
                <p class="text-xs text-gray-300 mb-4">
                    Receba nossa curadoria de inteligência em sustentabilidade mensalmente.
                </p>
                <form class="flex flex-col gap-3">
                    <input 
                        type="email" 
                        placeholder="Seu e-mail corporativo" 
                        class="bg-white/10 border border-white/20 text-white px-4 py-2 rounded focus:outline-none focus:border-igp-yellow placeholder-gray-400 text-sm"
                    />
                    <button class="bg-igp-green text-white font-bold py-2 px-4 rounded hover:bg-white hover:text-igp-green transition-colors text-sm uppercase">
                        Inscrever-se
                    </button>
                </form>
            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-white/10 my-8"></div>

        <!-- Bottom Bar -->
        <div class="flex flex-col md:flex-row justify-between items-center text-xs text-gray-400">
            <p>&copy; <?php echo date('Y'); ?> Instituto Gas Petro. Todos os direitos reservados.</p>
            <div class="flex gap-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-white">Política de Privacidade</a>
                <a href="#" class="hover:text-white">Termos de Uso</a>
                <a href="#" class="hover:text-white">Compliance</a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

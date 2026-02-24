import React from 'react';
import { Link } from 'react-router-dom';
import { Instagram, Linkedin, Youtube, Mail, MapPin } from 'lucide-react';

const Footer: React.FC = () => {
  return (
    <footer className="bg-igp-blue text-white pt-16 pb-8">
      <div className="container mx-auto px-4 md:px-8">
        
        {/* Top Section */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
          
          {/* Brand & Description */}
          <div>
            <Link to="/" className="inline-block mb-6">
               <img 
                 src="https://i.imgur.com/Ox48vNt.png" 
                 alt="IGP - Negócios de Impacto" 
                 className="h-16 w-auto object-contain"
                 onError={(e) => {
                    // Fallback
                    e.currentTarget.style.display = 'none';
                    e.currentTarget.parentElement!.innerHTML = '<span class="text-2xl font-bold">IGP</span>';
                 }}
               />
            </Link>
            <p className="text-gray-300 text-sm mb-6 leading-relaxed">
              Liderando a convergência entre estratégia corporativa e regeneração planetária. 
              Transformamos conhecimento técnico em ferramentas práticas para a economia regenerativa.
            </p>
            <div className="flex gap-4">
              <a href="#" className="bg-white/10 hover:bg-igp-yellow hover:text-igp-blue p-2 rounded-full transition-all">
                <Linkedin size={20} />
              </a>
              <a href="#" className="bg-white/10 hover:bg-igp-yellow hover:text-igp-blue p-2 rounded-full transition-all">
                <Instagram size={20} />
              </a>
              <a href="#" className="bg-white/10 hover:bg-igp-yellow hover:text-igp-blue p-2 rounded-full transition-all">
                <Youtube size={20} />
              </a>
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h4 className="text-lg font-bold text-igp-yellow mb-6 uppercase tracking-wider">Instituto</h4>
            <ul className="space-y-3 text-sm text-gray-300">
              <li><Link to="/" className="hover:text-white hover:underline decoration-igp-green underline-offset-4">Quem Somos</Link></li>
              <li><Link to="/atuacoes" className="hover:text-white hover:underline decoration-igp-green underline-offset-4">Nossas Atuações</Link></li>
              <li><Link to="/servicos" className="hover:text-white hover:underline decoration-igp-green underline-offset-4">Soluções Corporativas</Link></li>
              <li><Link to="/advocacy" className="hover:text-white hover:underline decoration-igp-green underline-offset-4">Dados e Advocacy</Link></li>
            </ul>
          </div>

          {/* Contact */}
          <div>
            <h4 className="text-lg font-bold text-igp-yellow mb-6 uppercase tracking-wider">Contato</h4>
            <ul className="space-y-4 text-sm text-gray-300">
              <li className="flex items-start gap-3">
                <Mail className="mt-1 text-igp-green flex-shrink-0" size={18} />
                <span>
                  contato@institutogaspetro.org<br/>
                  comunicacao@institutogaspetro.org
                </span>
              </li>
              <li className="flex items-start gap-3">
                <MapPin className="mt-1 text-igp-green flex-shrink-0" size={18} />
                <span>
                  São Paulo / SP<br/>
                  Brasil
                </span>
              </li>
            </ul>
          </div>

          {/* Newsletter */}
          <div>
            <h4 className="text-lg font-bold text-igp-yellow mb-6 uppercase tracking-wider">Fique Conectado</h4>
            <p className="text-xs text-gray-300 mb-4">
              Receba nossa curadoria de inteligência em sustentabilidade mensalmente.
            </p>
            <form className="flex flex-col gap-3">
              <input 
                type="email" 
                placeholder="Seu e-mail corporativo" 
                className="bg-white/10 border border-white/20 text-white px-4 py-2 rounded focus:outline-none focus:border-igp-yellow placeholder-gray-400 text-sm"
              />
              <button className="bg-igp-green text-white font-bold py-2 px-4 rounded hover:bg-white hover:text-igp-green transition-colors text-sm uppercase">
                Inscrever-se
              </button>
            </form>
          </div>
        </div>

        {/* Divider */}
        <div className="border-t border-white/10 my-8"></div>

        {/* Bottom Bar */}
        <div className="flex flex-col md:flex-row justify-between items-center text-xs text-gray-400">
          <p>&copy; {new Date().getFullYear()} Instituto Gas Petro. Todos os direitos reservados.</p>
          <div className="flex gap-6 mt-4 md:mt-0">
            <a href="#" className="hover:text-white">Política de Privacidade</a>
            <a href="#" className="hover:text-white">Termos de Uso</a>
            <a href="#" className="hover:text-white">Compliance</a>
          </div>
        </div>
      </div>
    </footer>
  );
};

export default Footer;
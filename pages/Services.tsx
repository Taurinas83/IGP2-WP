import React from 'react';
import Hero from '../components/UI/Hero';
import Section from '../components/UI/Section';
import { Link } from 'react-router-dom';
import { Target, ShieldCheck, Cog, BarChart, FileCheck, Lightbulb } from 'lucide-react';

const Services: React.FC = () => {
  return (
    <>
      <Hero 
        headline="Gestão de Impacto Estratégico - GIE"
        subtext="Transformando impostos em projetos de impacto a custo zero. Conectando benefício fiscal a um legado social."
        ctaText="Agende uma Reunião"
        ctaLink="/contato"
        backgroundImageUrl="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop"
      />

      <Section>
        <div className="text-center max-w-4xl mx-auto">
          <h2 className="text-3xl font-bold text-igp-blue mb-6">A Proposta de Valor</h2>
          <p className="text-xl text-gray-600 leading-relaxed">
            Maximizamos a eficiência de recursos e incentivos fiscais, transformando-os em projetos mensuráveis nas verticais de Educação, Cultura, Esporte, Meio Ambiente, Inovação e Desenvolvimento Social.
          </p>
        </div>
      </Section>

      {/* Solutions Grid */}
      <Section bg="gray">
        <h2 className="text-3xl font-bold text-igp-blue text-center mb-12">Soluções 360º: Da Estratégia à Execução</h2>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {[
              { title: "Engenharia Fiscal Social", text: "Diagnóstico especializado para otimização de incentivos.", icon: <Cog /> },
              { title: "Gestão End-to-End", text: "Da estruturação à prestação de contas.", icon: <Target /> },
              { title: "Diretrizes ESG", text: "Fortalecimento do relacionamento com stakeholders.", icon: <BarChart /> },
              { title: "Alinhamento Global", text: "Conexão com metas de sustentabilidade da companhia.", icon: <Lightbulb /> },
              { title: "Governança", text: "Rigor absoluto e conformidade auditável.", icon: <ShieldCheck /> },
              { title: "Segurança Jurídica", text: "Conformidade total com LGPD e normas do setor.", icon: <FileCheck /> },
            ].map((sol, i) => (
              <div key={i} className="bg-white p-8 rounded-xl shadow-md hover:shadow-xl transition-all group">
                <div className="text-igp-green mb-4 transform group-hover:scale-110 transition-transform">{sol.icon}</div>
                <h3 className="text-xl font-bold text-igp-blue mb-3">{sol.title}</h3>
                <p className="text-gray-600">{sol.text}</p>
              </div>
            ))}
        </div>
      </Section>

      {/* Why IGP */}
      <Section bg="blue">
        <div className="flex flex-col md:flex-row items-center gap-12">
          <div className="w-full md:w-1/2">
            <h2 className="text-3xl md:text-4xl font-bold text-white mb-6">Por que o Instituto Gas Petro?</h2>
            <p className="text-xl text-igp-yellow font-bold mb-6">"Transformamos seus impostos em Projetos de Impacto a custo zero."</p>
            <ul className="space-y-4">
              <li className="flex gap-3">
                <div className="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                <span className="text-gray-200">Expertise em Leis de Incentivo e editais.</span>
              </li>
              <li className="flex gap-3">
                <div className="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                <span className="text-gray-200">Vivência corporativa no setor de Energia (desde 2014).</span>
              </li>
              <li className="flex gap-3">
                <div className="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                <span className="text-gray-200">Soluções Tailor-Made para desafios logísticos.</span>
              </li>
              <li className="flex gap-3">
                <div className="w-6 h-6 rounded-full bg-igp-green flex-shrink-0 flex items-center justify-center text-white text-xs">✓</div>
                <span className="text-gray-200">Success Fee & Exclusividade: Sem custo de consultoria inicial.</span>
              </li>
            </ul>
          </div>
          <div className="w-full md:w-1/2 bg-white/10 p-8 rounded-2xl backdrop-blur-sm border border-white/20">
             <h3 className="text-2xl font-bold text-white mb-4">Próximos Passos</h3>
             <p className="text-gray-300 mb-6">Transforme seus impostos em Impacto positivo. Agende uma reunião para conhecer nosso portfólio.</p>
             <Link to="/contato" className="block w-full bg-igp-yellow text-igp-blue font-bold text-center py-4 rounded hover:bg-white transition-colors">
               Solicitar Reunião
             </Link>
          </div>
        </div>
      </Section>
    </>
  );
};

export default Services;
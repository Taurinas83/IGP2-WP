import React from 'react';
import Hero from '../components/UI/Hero';
import Section from '../components/UI/Section';
import { Droplets, Thermometer, BookOpen, HeartPulse, TreePine, ArrowRight, Users, Globe2, Lightbulb } from 'lucide-react';
import { Link } from 'react-router-dom';

const Home: React.FC = () => {
  return (
    <>
      <Hero 
        headline="Potencializamos o amanhã"
        subtext="Seu parceiro estratégico em Sustentabilidade, ESG e Impacto Positivo. No Instituto Gas Petro, não apenas planejamos o futuro; nós o construímos."
        ctaText="Conheça Nossas Atuações"
        ctaLink="/atuacoes"
        backgroundImageUrl="https://images.unsplash.com/photo-1484291470158-b8f8d608850d?q=80&w=2070&auto=format&fit=crop"
      />

      {/* Differential Section (In-House) */}
      <Section className="pt-0 md:pt-8 bg-white">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
           {[
             { title: "Impacto Social & ESG", text: "Estratégias sólidas para um crescimento consciente.", icon: <Users size={32} /> },
             { title: "Agenda 2030", text: "Alinhamento direto com os Objetivos de Desenvolvimento Sustentável.", icon: <Globe2 size={32} /> },
             { title: "PD&I", text: "Pesquisa, Desenvolvimento e Inovação para a nova economia.", icon: <Lightbulb size={32} /> }
           ].map((item, idx) => (
             <div key={idx} className="bg-white p-8 rounded-2xl shadow-xl border-t-4 border-igp-yellow transform hover:-translate-y-2 transition-transform duration-300">
               <div className="text-igp-blue mb-4">{item.icon}</div>
               <h3 className="text-xl font-bold text-igp-blue mb-2">{item.title}</h3>
               <p className="text-gray-600 font-medium">{item.text}</p>
             </div>
           ))}
        </div>
      </Section>

      {/* Stats / Numbers Banner - Rounded Style */}
      <div className="w-full bg-white py-8">
        <div className="container mx-auto px-4 md:px-6">
          <div className="bg-igp-blue rounded-[2.5rem] md:rounded-[3.5rem] shadow-2xl overflow-hidden py-16 md:py-20">
            <div className="container mx-auto px-4 md:px-8">
              <div className="flex flex-wrap justify-center items-center gap-12 md:gap-24 text-center">
                  {[
                    { val: "15+", label: "Anos de Legado" },
                    { val: "360°", label: "Gestão Integrada" },
                    { val: "17", label: "ODS Alinhados" },
                    { val: "100%", label: "Compromisso Ético" }
                  ].map((stat, idx) => (
                    <div key={idx} className="flex flex-col items-center group">
                      <span className="text-4xl md:text-6xl font-extrabold text-igp-yellow mb-2 group-hover:scale-110 transition-transform">{stat.val}</span>
                      <span className="text-white font-bold uppercase tracking-wider text-sm">{stat.label}</span>
                    </div>
                  ))}
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* ODS Frentes de Atuação */}
      <Section>
        <div className="text-center max-w-3xl mx-auto mb-16">
          <span className="text-igp-green font-bold uppercase tracking-widest text-sm mb-2 block">Nossas Frentes</span>
          <h2 className="text-3xl md:text-4xl font-bold text-igp-blue mb-4">Compromisso com a Agenda 2030</h2>
          <p className="text-gray-600">
            Nossas frentes de trabalho são guiadas pelos Objetivos de Desenvolvimento Sustentável da ONU, atuando de forma sistêmica.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {/* ODS 14 */}
            <div className="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
              <div className="h-48 bg-cover bg-center bg-gray-200" style={{backgroundImage: "url('https://images.unsplash.com/photo-1468581264429-2548ef9eb732?q=80&w=2074&auto=format&fit=crop')"}} />
              <div className="p-6 flex-grow flex flex-col">
                <div className="flex items-center gap-2 text-igp-blue font-bold mb-3">
                  <Droplets className="text-igp-blue" />
                  <span>ODS 14: Vida na Água</span>
                </div>
                <p className="text-gray-600 text-sm mb-4 flex-grow">Preservação Oceânica e Combate aos Microplásticos. Soluções de engenharia e gestão para mitigação de resíduos.</p>
                <Link to="/atuacoes" className="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <ArrowRight size={16}/></Link>
              </div>
            </div>

            {/* ODS 13 */}
            <div className="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
              <div className="h-48 bg-cover bg-center bg-gray-200" style={{backgroundImage: "url('https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?q=80&w=2070&auto=format&fit=crop')"}} />
              <div className="p-6 flex-grow flex flex-col">
                <div className="flex items-center gap-2 text-red-600 font-bold mb-3">
                  <Thermometer />
                  <span>ODS 13: Ação Contra a Mudança Global do Clima</span>
                </div>
                <p className="text-gray-600 text-sm mb-4 flex-grow">Descarbonização e Resiliência Climática. Redução da pegada de carbono e estratégias de adaptação.</p>
                <Link to="/atuacoes" className="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <ArrowRight size={16}/></Link>
              </div>
            </div>

            {/* ODS 15 */}
            <div className="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
              <div className="h-48 bg-cover bg-center bg-gray-200" style={{backgroundImage: "url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=2070&auto=format&fit=crop')"}} />
              <div className="p-6 flex-grow flex flex-col">
                <div className="flex items-center gap-2 text-green-600 font-bold mb-3">
                  <TreePine />
                  <span>ODS 15: Vida Terrestre</span>
                </div>
                <p className="text-gray-600 text-sm mb-4 flex-grow">Proteção de Ecossistemas e Biodiversidade. Regeneração de solos e preservação de florestas.</p>
                <Link to="/atuacoes" className="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <ArrowRight size={16}/></Link>
              </div>
            </div>

             {/* ODS 4 */}
             <div className="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
              <div className="h-48 bg-cover bg-center bg-gray-200" style={{backgroundImage: "url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=2022&auto=format&fit=crop')"}} />
              <div className="p-6 flex-grow flex flex-col">
                <div className="flex items-center gap-2 text-red-500 font-bold mb-3">
                  <BookOpen />
                  <span>ODS 4: Educação de Qualidade</span>
                </div>
                <p className="text-gray-600 text-sm mb-4 flex-grow">O Alicerce da Transformação. Capacitação de comunidades e preparação da próxima geração.</p>
                <Link to="/atuacoes" className="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <ArrowRight size={16}/></Link>
              </div>
            </div>

            {/* ODS 3 */}
            <div className="group relative overflow-hidden rounded-xl shadow-lg bg-white h-full flex flex-col">
              <div className="h-48 bg-cover bg-center bg-gray-200" style={{backgroundImage: "url('https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?q=80&w=2070&auto=format&fit=crop')"}} />
              <div className="p-6 flex-grow flex flex-col">
                <div className="flex items-center gap-2 text-green-500 font-bold mb-3">
                  <HeartPulse />
                  <span>ODS 3: Saúde e Bem-Estar</span>
                </div>
                <p className="text-gray-600 text-sm mb-4 flex-grow">Impacto na Qualidade de Vida. Promoção da saúde coletiva e dignidade humana.</p>
                <Link to="/atuacoes" className="text-igp-green font-bold flex items-center gap-2 group-hover:translate-x-2 transition-transform">Saiba mais <ArrowRight size={16}/></Link>
              </div>
            </div>
        </div>
      </Section>

      {/* Mantra Quote - Rounded Style */}
      <div className="w-full bg-white py-8">
        <div className="container mx-auto px-4 md:px-6">
          <div className="bg-igp-green rounded-[2.5rem] md:rounded-[3.5rem] shadow-2xl overflow-hidden relative py-24 md:py-32">
            <div className="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/black-felt.png')] opacity-10"></div>
            <div className="container mx-auto px-4 relative z-10 text-center">
              <blockquote className="text-2xl md:text-4xl font-extrabold text-white leading-tight max-w-4xl mx-auto drop-shadow-sm">
                "Mais do que educar, transformamos. Construímos caminhos colaborativos para uma sociedade consciente e um futuro sustentável."
              </blockquote>
            </div>
          </div>
        </div>
      </div>

      {/* About Section - Image Left, Text Right */}
      <Section>
        <div className="flex flex-col md:flex-row items-center gap-12 md:gap-24">
          <div className="w-full md:w-1/2">
             <img 
               src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=2032&auto=format&fit=crop" 
               alt="Equipe IGP em reunião estratégica" 
               className="rounded-[2.5rem] shadow-2xl w-full h-auto object-cover aspect-[4/3] transform hover:scale-[1.02] transition-transform duration-500"
             />
          </div>
          <div className="w-full md:w-1/2">
             <h2 className="text-3xl md:text-4xl font-bold text-igp-blue mb-6">Sobre o Instituto Gas Petro (IGP)</h2>
             <h3 className="text-xl font-bold text-igp-green mb-6 leading-tight">Liderando a Convergência entre Estratégia Corporativa e Regeneração Planetária</h3>
             <p className="text-gray-600 mb-8 leading-relaxed text-lg">
               Desde 2014, o IGP atua na vanguarda do desenvolvimento sustentável no Brasil. Preenchemos a lacuna entre metas globais e execução técnica, transformando conhecimento em ferramentas práticas.
             </p>
             <ul className="flex flex-col gap-4">
               {["Oceanos e Microplásticos", "Amazônia Azul", "Biodiversidade", "Impacto Social"].map((item) => (
                 <li key={item} className="flex items-center gap-3 text-igp-blue font-bold text-lg">
                   <div className="w-3 h-3 bg-igp-yellow rounded-full shadow-sm flex-shrink-0"></div>
                   {item}
                 </li>
               ))}
             </ul>
          </div>
        </div>
      </Section>

      {/* Principles (Grid) */}
      <Section bg="gray">
        <div className="text-center mb-12">
          <h2 className="text-3xl font-bold text-igp-blue">Nossos Princípios</h2>
          <p className="text-gray-600 mt-2">A base ética e estratégica que sustenta nossa atuação.</p>
        </div>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
           {[
             { title: "Comprometimento", desc: "Foco no resultado e KPIs." },
             { title: "Propósito Maior", desc: "Sustentabilidade como cultura." },
             { title: "Ética", desc: "O bem comum acima da norma." },
             { title: "Transparência", desc: "Diálogo cristalino com stakeholders." },
             { title: "Colaboração", desc: "Inteligência coletiva." },
             { title: "Diversidade", desc: "Pluralidade de ideias." },
             { title: "Legado", desc: "Coerência entre discurso e prática." },
             { title: "Inovação", desc: "Soluções para a nova economia." }
           ].map((p, i) => (
             <div key={i} className="bg-white p-6 rounded shadow hover:shadow-lg transition-shadow border-l-4 border-igp-green">
               <h4 className="font-bold text-igp-blue mb-2">{p.title}</h4>
               <p className="text-sm text-gray-600">{p.desc}</p>
             </div>
           ))}
        </div>
      </Section>
    </>
  );
};

export default Home;
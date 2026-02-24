import React from 'react';
import Hero from '../components/UI/Hero';
import Section from '../components/UI/Section';
import { Ship, Waves, Factory, TreeDeciduous, GraduationCap } from 'lucide-react';

const Actions: React.FC = () => {
  const actions = [
    {
      title: "Oceanos e Microplásticos",
      focus: "ODS 14 (Vida na Água)",
      description: "O IGP é referência no monitoramento e mitigação da poluição por plásticos. Desenvolvemos expedições científicas e tecnologias de contenção para proteger o bioma marinho.",
      actions: "Mapeamento de resíduos poliméricos, análise de qualidade da água e programas de recuperação.",
      icon: <Waves className="w-12 h-12 text-white" />,
      color: "bg-blue-600"
    },
    {
      title: "Amazônia Azul",
      focus: "Gestão de Recursos Oceânicos",
      description: "Atuamos na valorização estratégica do patrimônio marinho brasileiro, integrando desenvolvimento econômico com conservação.",
      actions: "Projetos de economia azul, suporte à infraestrutura portuária sustentável.",
      icon: <Ship className="w-12 h-12 text-white" />,
      color: "bg-igp-blue"
    },
    {
      title: "Clima e Descarbonização",
      focus: "ODS 13 (Ação Climática)",
      description: "Ajudamos empresas a navegarem na transição para a economia de baixo carbono através de soluções práticas de mitigação.",
      actions: "Inventários de emissões, estratégias de Net Zero e projetos de resiliência climática.",
      icon: <Factory className="w-12 h-12 text-white" />,
      color: "bg-red-500"
    },
    {
      title: "Biodiversidade",
      focus: "ODS 15 (Vida Terrestre)",
      description: "Protegemos a vida em todas as suas formas através da regeneração de solos e proteção de biomas.",
      actions: "Reflorestamento estratégico, manejo de áreas protegidas e consultoria em serviços ecossistêmicos.",
      icon: <TreeDeciduous className="w-12 h-12 text-white" />,
      color: "bg-green-600"
    },
    {
      title: "Educação Ambiental",
      focus: "ODS 4 & ODS 3",
      description: "O pilar transversal do IGP. Entendemos que a educação é a única ferramenta capaz de perenizar o impacto técnico.",
      actions: "Programas de capacitação para comunidades, treinamentos de liderança ESG.",
      icon: <GraduationCap className="w-12 h-12 text-white" />,
      color: "bg-igp-yellow"
    }
  ];

  return (
    <>
      <Hero 
        headline="Engenharia de Impacto e Gestão Estratégica"
        subtext="Operamos na intersecção entre ciência, estratégia e execução in-house."
        backgroundImageUrl="https://images.unsplash.com/photo-1518173946687-a4c8892bbd9f?q=80&w=2070&auto=format&fit=crop"
      />

      <Section>
        <div className="max-w-4xl mx-auto mb-16 text-center">
          <h2 className="text-3xl font-bold text-igp-blue mb-6">Nossa Metodologia: O Ciclo de Entrega IGP</h2>
          <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mt-8">
            {['Diagnóstico & PD&I', 'Desenvolvimento In-house', 'Execução & Monitoramento', 'Relatório de Impacto'].map((step, i) => (
              <div key={i} className="bg-gray-50 p-4 rounded border-b-4 border-igp-green shadow-sm">
                <span className="text-2xl font-bold text-igp-green block mb-2">{i + 1}</span>
                <span className="font-semibold text-gray-700">{step}</span>
              </div>
            ))}
          </div>
        </div>

        <div className="space-y-16">
          {actions.map((act, index) => (
            <div key={index} className={`flex flex-col ${index % 2 === 1 ? 'md:flex-row-reverse' : 'md:flex-row'} gap-8 items-center`}>
              <div className={`w-full md:w-1/3 p-8 rounded-2xl shadow-xl flex items-center justify-center ${act.color}`}>
                 {act.icon}
              </div>
              <div className="w-full md:w-2/3">
                <span className="text-sm font-bold tracking-widest text-gray-500 uppercase mb-2 block">{act.focus}</span>
                <h3 className="text-2xl md:text-3xl font-bold text-igp-blue mb-4">{act.title}</h3>
                <p className="text-lg text-gray-700 mb-4">{act.description}</p>
                <div className="bg-gray-50 p-4 rounded-lg border-l-4 border-igp-yellow">
                   <span className="font-bold text-gray-800">Ações: </span>
                   <span className="text-gray-600">{act.actions}</span>
                </div>
              </div>
            </div>
          ))}
        </div>
      </Section>
    </>
  );
};

export default Actions;
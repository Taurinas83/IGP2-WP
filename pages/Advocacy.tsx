import React from 'react';
import Hero from '../components/UI/Hero';
import Section from '../components/UI/Section';
import { AlertTriangle, Clock, Activity, Brain } from 'lucide-react';

const Advocacy: React.FC = () => {
  return (
    <>
      <Hero 
        headline="Por que o Agora é o nosso único tempo"
        subtext="Não atuamos apenas por dever, mas por necessidade sistêmica. Entenda os dados que moldam nossas frentes de trabalho."
        backgroundImageUrl="https://images.unsplash.com/photo-1621451537084-482c73073a0f?q=80&w=1974&auto=format&fit=crop"
      />

      {/* Urgent Data Grid */}
      <Section>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
          
          {/* Microplastics */}
          <div className="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div className="bg-red-50 p-6 flex items-center gap-4 border-b border-red-100">
              <AlertTriangle className="text-red-500 w-8 h-8" />
              <h3 className="text-xl font-bold text-gray-800">Oceanos e Microplásticos</h3>
            </div>
            <div className="p-8">
              <p className="font-bold text-4xl text-igp-blue mb-2">11 Milhões</p>
              <p className="text-gray-500 mb-6">de toneladas de plástico entram nos oceanos anualmente.</p>
              <p className="text-gray-700 leading-relaxed">
                Microplásticos já foram detectados em tecidos humanos. É uma crise de saúde pública. Nossa engenharia atua para interceptar esse ciclo.
              </p>
            </div>
          </div>

          {/* Amazonia Azul */}
          <div className="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div className="bg-blue-50 p-6 flex items-center gap-4 border-b border-blue-100">
              <Activity className="text-blue-500 w-8 h-8" />
              <h3 className="text-xl font-bold text-gray-800">Amazônia Azul</h3>
            </div>
            <div className="p-8">
              <p className="font-bold text-4xl text-igp-blue mb-2">4.5 Mi km²</p>
              <p className="text-gray-500 mb-6">Metade do território terrestre brasileiro.</p>
              <p className="text-gray-700 leading-relaxed">
                Por onde passa 95% do comércio exterior. A soberania e a economia do futuro dependem do uso sustentável deste mar territorial.
              </p>
            </div>
          </div>

          {/* Biodiversity */}
          <div className="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div className="bg-green-50 p-6 flex items-center gap-4 border-b border-green-100">
              <Clock className="text-green-600 w-8 h-8" />
              <h3 className="text-xl font-bold text-gray-800">Biodiversidade</h3>
            </div>
            <div className="p-8">
              <p className="font-bold text-4xl text-igp-blue mb-2">69%</p>
              <p className="text-gray-500 mb-6">Perda de populações de vida selvagem desde 1970.</p>
              <p className="text-gray-700 leading-relaxed">
                Estamos próximos de "pontos de não retorno". Nossos projetos focam na recomposição imediata do capital natural.
              </p>
            </div>
          </div>

          {/* Education */}
          <div className="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div className="bg-yellow-50 p-6 flex items-center gap-4 border-b border-yellow-100">
              <Brain className="text-yellow-600 w-8 h-8" />
              <h3 className="text-xl font-bold text-gray-800">Crise Cognitiva</h3>
            </div>
            <div className="p-8">
              <p className="font-bold text-4xl text-igp-blue mb-2">Efeito Flynn</p>
              <p className="text-gray-500 mb-6">Reverso (Estagnação do QI).</p>
              <p className="text-gray-700 leading-relaxed">
                Sem uma base educacional sólida, a população torna-se incapaz de operar soluções de sustentabilidade.
              </p>
            </div>
          </div>
        </div>
      </Section>

      {/* Treinão Brasil Highlight */}
      <Section bg="blue" className="text-center">
        <h2 className="text-3xl font-bold text-white mb-6">Projeto Treinão Brasil 🏃‍♂️🇧🇷</h2>
        <p className="text-xl text-gray-200 max-w-3xl mx-auto mb-8">
          O Brasil ocupa o topo do ranking mundial em prevalência de ansiedade. "Mente sã, corpo são" é uma premissa técnica para a produtividade e engajamento climático.
        </p>
        <button className="bg-white text-igp-blue font-bold py-3 px-8 rounded-full hover:bg-igp-green hover:text-white transition-colors">
          Conheça o Programa
        </button>
      </Section>
    </>
  );
};

export default Advocacy;
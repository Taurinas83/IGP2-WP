import React from 'react';
import Section from '../components/UI/Section';
import { BlogPost } from '../types';

const posts: BlogPost[] = [
  {
    id: 1,
    title: "A Invasão Invisível dos Microplásticos",
    excerpt: "Como partículas menores que 5mm estão mudando a biodiversidade marinha e o que estamos fazendo para conter isso.",
    category: "Oceanos",
    date: "12 Mar 2024",
    imageUrl: "https://images.unsplash.com/photo-1618477461853-5f8dd68aa272?q=80&w=2070&auto=format&fit=crop"
  },
  {
    id: 2,
    title: "Economia Azul: O Futuro do Brasil",
    excerpt: "A Amazônia Azul representa metade do nosso território. Descubra o potencial econômico inexplorado de nossas águas.",
    category: "Economia",
    date: "05 Mar 2024",
    imageUrl: "https://images.unsplash.com/photo-1582967788606-a171f1080ca8?q=80&w=2070&auto=format&fit=crop"
  },
  {
    id: 3,
    title: "Educação como Ferramenta de Regeneração",
    excerpt: "Por que projetos técnicos falham sem o componente educacional? Uma análise sobre o ODS 4.",
    category: "Educação",
    date: "28 Fev 2024",
    imageUrl: "https://images.unsplash.com/photo-1427504746696-ea5abd7dfe4d?q=80&w=2070&auto=format&fit=crop"
  }
];

const Blog: React.FC = () => {
  return (
    <div className="pt-20">
      <Section bg="gray">
        <div className="text-center max-w-3xl mx-auto mb-16">
          <h1 className="text-4xl font-bold text-igp-blue mb-4">Conexão IGP</h1>
          <p className="text-xl text-gray-600">Onde a ciência aplicada encontra o debate estratégico sobre a Agenda 2030.</p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {posts.map((post) => (
            <div key={post.id} className="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer">
              <div className="h-48 overflow-hidden">
                 <img src={post.imageUrl} alt={post.title} className="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500" />
              </div>
              <div className="p-6">
                <div className="flex justify-between items-center mb-4">
                  <span className="text-xs font-bold text-igp-green uppercase tracking-wide bg-green-50 px-2 py-1 rounded">{post.category}</span>
                  <span className="text-xs text-gray-400">{post.date}</span>
                </div>
                <h3 className="text-xl font-bold text-gray-800 mb-3 group-hover:text-igp-blue">{post.title}</h3>
                <p className="text-gray-600 text-sm mb-4 line-clamp-3">{post.excerpt}</p>
                <span className="text-igp-blue font-semibold text-sm hover:underline">Ler artigo completo →</span>
              </div>
            </div>
          ))}
        </div>

        {/* Newsletter CTA */}
        <div className="mt-20 bg-igp-blue rounded-2xl p-8 md:p-12 text-center text-white relative overflow-hidden">
          <div className="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full transform translate-x-1/2 -translate-y-1/2"></div>
          <div className="relative z-10">
            <h2 className="text-2xl font-bold mb-4">Fique à frente do impacto</h2>
            <p className="mb-6 max-w-xl mx-auto text-gray-200">Assine nossa newsletter e receba mensalmente nossa curadoria de inteligência em sustentabilidade diretamente no seu e-mail.</p>
            <div className="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
              <input type="email" placeholder="Seu e-mail corporativo" className="flex-grow px-4 py-3 rounded text-gray-800 focus:outline-none" />
              <button className="bg-igp-yellow text-igp-blue font-bold px-6 py-3 rounded hover:bg-white transition-colors">Assinar</button>
            </div>
          </div>
        </div>
      </Section>
    </div>
  );
};

export default Blog;
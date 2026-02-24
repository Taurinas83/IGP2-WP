import React, { useState } from 'react';
import Hero from '../components/UI/Hero';
import Section from '../components/UI/Section';
import { Mail, Linkedin, Instagram, Youtube } from 'lucide-react';

const Contact: React.FC = () => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    company: '',
    interest: 'Oceanos',
    message: ''
  });

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    alert('Obrigado! Entraremos em contato em até 24 horas.');
    setFormData({ name: '', email: '', company: '', interest: 'Oceanos', message: '' });
  };

  return (
    <>
      <Hero 
        headline="Vamos Construir o Legado Juntos?"
        subtext="O ponto de partida para transformar sua visão em impacto real. Parcerias sólidas são a base para a mudança sistêmica."
        backgroundImageUrl="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=2069&auto=format&fit=crop"
      />

      <Section>
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-16">
          {/* Info Side */}
          <div>
             <h2 className="text-3xl font-bold text-igp-blue mb-6">Entre em Contato</h2>
             <p className="text-gray-600 mb-8 leading-relaxed">
               Seja você uma liderança empresarial em busca de soluções ESG, um gestor público ou uma organização interessada em apoiar nossas iniciativas, o seu lugar é aqui.
             </p>

             <div className="space-y-6">
               <div className="flex items-start gap-4">
                 <div className="bg-igp-green/10 p-3 rounded-full text-igp-green"><Mail /></div>
                 <div>
                   <h4 className="font-bold text-igp-blue">Parcerias Estratégicas</h4>
                   <p className="text-gray-600">contato@institutogaspetro.org</p>
                 </div>
               </div>
               <div className="flex items-start gap-4">
                 <div className="bg-igp-green/10 p-3 rounded-full text-igp-green"><Mail /></div>
                 <div>
                   <h4 className="font-bold text-igp-blue">Imprensa e Comunicação</h4>
                   <p className="text-gray-600">comunicacao@institutogaspetro.org</p>
                 </div>
               </div>
             </div>

             <div className="mt-12">
               <h4 className="font-bold text-igp-blue mb-4">Conecte-se ao Impacto</h4>
               <div className="flex gap-4">
                 <a href="#" className="bg-igp-blue text-white p-3 rounded hover:bg-igp-yellow hover:text-igp-blue transition-colors"><Linkedin /></a>
                 <a href="#" className="bg-igp-blue text-white p-3 rounded hover:bg-igp-yellow hover:text-igp-blue transition-colors"><Instagram /></a>
                 <a href="#" className="bg-igp-blue text-white p-3 rounded hover:bg-igp-yellow hover:text-igp-blue transition-colors"><Youtube /></a>
               </div>
             </div>
          </div>

          {/* Form Side */}
          <div className="bg-gray-50 p-8 rounded-2xl shadow-lg border border-gray-100">
            <h3 className="text-2xl font-bold text-igp-blue mb-6">Solicitar Consultoria Técnica</h3>
            <form onSubmit={handleSubmit} className="space-y-4">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label className="block text-sm font-bold text-gray-700 mb-1">Nome Completo</label>
                  <input 
                    required 
                    name="name" 
                    value={formData.name} 
                    onChange={handleChange} 
                    className="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" 
                  />
                </div>
                <div>
                  <label className="block text-sm font-bold text-gray-700 mb-1">Cargo</label>
                  <input 
                    className="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" 
                  />
                </div>
              </div>
              
              <div>
                <label className="block text-sm font-bold text-gray-700 mb-1">E-mail Corporativo</label>
                <input 
                  required 
                  type="email" 
                  name="email" 
                  value={formData.email} 
                  onChange={handleChange} 
                  className="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" 
                />
              </div>

              <div>
                <label className="block text-sm font-bold text-gray-700 mb-1">Empresa / Instituição</label>
                <input 
                  required 
                  name="company" 
                  value={formData.company} 
                  onChange={handleChange} 
                  className="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none" 
                />
              </div>

              <div>
                <label className="block text-sm font-bold text-gray-700 mb-1">Pilar de Interesse</label>
                <select 
                  name="interest" 
                  value={formData.interest} 
                  onChange={handleChange} 
                  className="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none"
                >
                  <option>Oceanos e Microplásticos</option>
                  <option>Biodiversidade</option>
                  <option>Educação e Saúde</option>
                  <option>ESG / Consultoria Empresarial</option>
                </select>
              </div>

              <div>
                <label className="block text-sm font-bold text-gray-700 mb-1">Mensagem</label>
                <textarea 
                  required 
                  name="message" 
                  value={formData.message} 
                  onChange={handleChange} 
                  rows={4} 
                  className="w-full p-3 rounded border border-gray-300 bg-white text-gray-900 focus:border-igp-blue focus:outline-none"
                ></textarea>
              </div>

              <button type="submit" className="w-full bg-igp-yellow text-igp-blue font-bold py-4 rounded hover:bg-igp-blue hover:text-white transition-colors uppercase tracking-wider shadow-md">
                Enviar Solicitação
              </button>
            </form>
          </div>
        </div>
      </Section>
    </>
  );
};

export default Contact;
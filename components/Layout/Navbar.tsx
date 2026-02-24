import React, { useState, useEffect } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { Menu, X, ChevronRight } from 'lucide-react';
import { NavItem } from '../../types';

const navItems: NavItem[] = [
  { label: 'Home', path: '/' },
  { label: 'Atuações', path: '/atuacoes' },
  { label: 'Serviços (GIE)', path: '/servicos' },
  { label: 'Advocacy', path: '/advocacy' },
  { label: 'Contato', path: '/contato' },
];

const Navbar: React.FC = () => {
  const [isOpen, setIsOpen] = useState(false);
  const [isScrolled, setIsScrolled] = useState(false);
  const location = useLocation();

  useEffect(() => {
    const handleScroll = () => {
      setIsScrolled(window.scrollY > 50);
    };
    window.addEventListener('scroll', handleScroll);
    return () => window.removeEventListener('scroll', handleScroll);
  }, []);

  // Close mobile menu on route change
  useEffect(() => {
    setIsOpen(false);
  }, [location]);

  return (
    <nav 
      className={`fixed w-full z-50 transition-all duration-300 ${
        isScrolled ? 'bg-white shadow-lg py-2' : 'bg-white/95 backdrop-blur-sm py-4 border-b border-gray-100'
      }`}
    >
      <div className="container mx-auto px-4 md:px-8 flex justify-between items-center">
        {/* Logo Area */}
        <Link to="/" className="flex items-center">
           <img 
             src="https://i.imgur.com/W9sdyEd.png" 
             alt="IGP - Negócios de Impacto" 
             className="h-10 md:h-14 w-auto object-contain"
             onError={(e) => {
               // Fallback if image is missing
               e.currentTarget.style.display = 'none';
               e.currentTarget.parentElement!.innerText = 'IGP Negócios de Impacto';
               e.currentTarget.parentElement!.className = 'text-2xl font-bold text-igp-blue';
             }}
           />
        </Link>

        {/* Desktop Navigation */}
        <div className="hidden lg:flex items-center gap-8">
          {navItems.map((item) => (
            <Link 
              key={item.path} 
              to={item.path}
              className={`text-sm font-bold uppercase tracking-wide transition-colors duration-200 hover:text-igp-green ${
                location.pathname === item.path ? 'text-igp-blue border-b-2 border-igp-yellow' : 'text-gray-600'
              }`}
            >
              {item.label}
            </Link>
          ))}
        </div>

        {/* CTA Button */}
        <div className="hidden lg:block">
           <Link to="/contato" className="bg-igp-yellow text-igp-blue font-bold py-2 px-6 rounded-full hover:bg-igp-blue hover:text-white transition-all duration-300 shadow-md">
             Fale Conosco
           </Link>
        </div>

        {/* Mobile Menu Button */}
        <button 
          className="lg:hidden text-igp-blue focus:outline-none"
          onClick={() => setIsOpen(!isOpen)}
        >
          {isOpen ? <X size={32} /> : <Menu size={32} />}
        </button>
      </div>

      {/* Mobile Menu Overlay */}
      {isOpen && (
        <div className="lg:hidden absolute top-full left-0 w-full bg-white shadow-xl border-t border-gray-100 animate-fade-in-down">
          <div className="flex flex-col p-4 space-y-4">
            {navItems.map((item) => (
              <Link 
                key={item.path} 
                to={item.path}
                className="flex items-center justify-between text-lg font-bold text-igp-blue border-b border-gray-100 pb-2"
              >
                {item.label}
                <ChevronRight size={20} className="text-igp-yellow" />
              </Link>
            ))}
            <Link to="/contato" className="bg-igp-yellow text-igp-blue font-bold py-3 text-center rounded-full mt-4">
              Fale Conosco
            </Link>
          </div>
        </div>
      )}
    </nav>
  );
};

export default Navbar;
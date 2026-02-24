import React from 'react';

interface SectionProps {
  children: React.ReactNode;
  className?: string;
  bg?: 'white' | 'gray' | 'blue' | 'pattern';
  id?: string;
}

const Section: React.FC<SectionProps> = ({ children, className = '', bg = 'white', id }) => {
  let bgClass = 'bg-white';
  
  switch(bg) {
    case 'gray': bgClass = 'bg-gray-50'; break;
    case 'blue': bgClass = 'bg-igp-blue text-white'; break;
    case 'pattern': bgClass = 'bg-igp-blue bg-ocean-pattern text-white'; break;
    default: bgClass = 'bg-white';
  }

  return (
    <section id={id} className={`py-16 md:py-24 ${bgClass} ${className}`}>
      <div className="container mx-auto px-4 md:px-8">
        {children}
      </div>
    </section>
  );
};

export default Section;
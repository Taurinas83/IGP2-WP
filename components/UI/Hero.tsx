import React from 'react';
import { Link } from 'react-router-dom';

interface HeroProps {
  headline: string;
  subtext: string;
  ctaText?: string;
  ctaLink?: string;
  backgroundImageUrl: string;
  overlayOpacity?: number;
}

const Hero: React.FC<HeroProps> = ({ 
  headline, 
  subtext, 
  ctaText, 
  ctaLink, 
  backgroundImageUrl,
  overlayOpacity = 0.4
}) => {
  return (
    <div className="w-full bg-white">
      {/* Container wrapper for margins and top spacing for fixed navbar */}
      <div className="container mx-auto px-4 md:px-6 pt-24 md:pt-32 pb-8">
        <div className="relative h-[75vh] min-h-[500px] w-full flex items-center justify-center overflow-hidden rounded-[2.5rem] md:rounded-[3.5rem] shadow-2xl">
          {/* Background */}
          <div 
            className="absolute inset-0 bg-cover bg-center bg-no-repeat transform scale-105 transition-transform duration-[20s] hover:scale-100"
            style={{ backgroundImage: `url(${backgroundImageUrl})` }}
          />
          
          {/* Overlay */}
          <div 
            className="absolute inset-0 bg-igp-blue mix-blend-multiply"
            style={{ opacity: overlayOpacity }}
          />
          
          {/* Content */}
          <div className="relative z-10 container mx-auto px-4 md:px-8 text-center text-white max-w-5xl">
            <h1 className="text-4xl md:text-5xl lg:text-7xl font-extrabold mb-8 leading-tight drop-shadow-lg tracking-tight">
              {headline}
            </h1>
            <p className="text-lg md:text-xl lg:text-2xl font-medium mb-10 max-w-3xl mx-auto drop-shadow-md text-gray-50 leading-relaxed">
              {subtext}
            </p>
            
            {ctaText && ctaLink && (
              <Link 
                to={ctaLink}
                className="inline-block bg-igp-yellow text-igp-blue font-bold text-lg py-4 px-12 rounded-full hover:bg-white hover:text-igp-green transition-all duration-300 shadow-xl transform hover:-translate-y-1 hover:shadow-2xl"
              >
                {ctaText}
              </Link>
            )}
          </div>
        </div>
      </div>
    </div>
  );
};

export default Hero;
<?php

function igp_enqueue_scripts() {
    // Tailwind CSS (CDN)
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', array(), '3.4.1', false);
    
    // Lucide Icons
    wp_enqueue_script('lucide-icons', 'https://unpkg.com/lucide@latest', array(), 'latest', true);
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap', array(), null);

    // Theme Custom Script for Tailwind Config & Lucide Init
    wp_add_inline_script('tailwindcss', "
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        igp: {
                            blue: '#003366',
                            green: '#00A064',
                            yellow: '#FFC300',
                            white: '#FFFFFF',
                        }
                    },
                    fontFamily: {
                        sans: ['Montserrat', 'sans-serif'],
                    },
                    backgroundImage: {
                        'ocean-pattern': \"url('https://www.transparenttextures.com/patterns/cubes.png')\",
                    }
                }
            }
        }
    ");

    wp_add_inline_script('lucide-icons', "
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    ");
}
add_action('wp_enqueue_scripts', 'igp_enqueue_scripts');

function igp_register_menus() {
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'igp-theme'),
    ));
}
add_action('init', 'igp_register_menus');

add_theme_support('title-tag');
add_theme_support('post-thumbnails');

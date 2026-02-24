
# Instituto Gas Petro - WordPress Theme

This folder contains a generated WordPress theme based on the React application.

## Installation Instructions

1.  **Download:** Download this entire `wordpress-theme` folder.
2.  **Zip:** Compress the folder into a `.zip` file (e.g., `igp-theme.zip`).
3.  **Upload:** Go to your WordPress Admin Panel -> Appearance -> Themes -> Add New -> Upload Theme.
4.  **Activate:** Activate the theme.

## Page Setup

To make the theme work like the React app, you need to create pages in WordPress and assign templates:

1.  **Home Page:**
    *   Create a page named "Home".
    *   In Page Attributes -> Template, select "Home Page".
    *   Go to Settings -> Reading -> Your homepage displays -> A static page -> Select "Home".

2.  **Other Pages:**
    *   Create a page named "Atuações" and select Template: "Atuações".
    *   Create a page named "Serviços" and select Template: "Servicos".
    *   Create a page named "Advocacy" and select Template: "Advocacy".
    *   Create a page named "Contato" and select Template: "Contato".

## Notes

*   **Tailwind CSS:** This theme uses the Tailwind CSS CDN for simplicity, matching the prototype. For a production site, it is highly recommended to set up a proper build step to compile Tailwind CSS.
*   **Icons:** Lucide Icons are loaded via script.
*   **Images:** Images are currently linked to external URLs (Unsplash/Imgur). You may want to replace them with local media library images.

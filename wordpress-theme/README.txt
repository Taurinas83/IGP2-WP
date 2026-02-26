
# Instituto Gas Petro - WordPress Theme (Elementor Ready)

Este tema foi atualizado para suportar melhor o Elementor e menus dinâmicos.

## Correções Realizadas

1.  **Menus Dinâmicos:** O cabeçalho (`header.php`) agora usa a função nativa de menus do WordPress (`wp_nav_menu`).
    *   **Ação Necessária:** No painel do WordPress, vá em **Aparência > Menus**. Crie um novo menu, adicione suas páginas e marque a posição "Primary Menu" (Menu Principal). Isso resolverá o problema de links quebrados ou não atrelados.

2.  **Suporte ao Elementor:**
    *   Foi criado um novo modelo de página chamado **"Elementor Full Width"**.
    *   **Como usar:** Ao criar uma página que você deseja editar com Elementor (ex: Home, Atuações), vá nas configurações da página (barra lateral direita) -> Atributos da Página -> Modelo e selecione **"Elementor Full Width"**.
    *   Isso remove as margens e containers padrão do tema, permitindo que o Elementor controle 100% da largura e layout.

3.  **Templates Estáticos (Legado):**
    *   Os arquivos como `front-page.php`, `page-atuacoes.php` ainda existem e contêm o design "hardcoded" (fixo no código).
    *   Se você selecionar o modelo "Home Page (Static)" ou "Atuações (Static)", verá o design original, mas **não conseguirá editar o texto/imagens pelo Elementor**.
    *   **Recomendação:** Use o modelo "Elementor Full Width" e recrie as seções usando os widgets do Elementor para ter total controle.

## Instalação

1.  Baixe a pasta `wordpress-theme`.
2.  Compacte em `.zip`.
3.  Instale via Aparência > Temas > Adicionar Novo.
4.  Configure o Menu em Aparência > Menus.

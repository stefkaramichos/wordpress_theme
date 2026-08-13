# Tema WordPress - Psicóloga Moderno

Um tema WordPress elegante e moderno especialmente projetado para consultórios de psicologia, com design responsivo e animações suaves.

## 📋 Requisitos

- WordPress 5.0 ou superior
- PHP 7.2 ou superior
- MySQL 5.6 ou superior

## 🚀 Instalação

### 1. Preparação do Tema

1. Faça upload de todos os arquivos para a pasta: `/wp-content/themes/psychologist/`
2. Vá para WordPress Admin → Temas
3. Procure por "Psicóloga Moderno" e ative o tema

### 2. Configuração Inicial

1. **Definir página inicial:**
   - Vá para Configurações → Leitura
   - Selecione "Uma página estática" como página inicial
   - Escolha a página de "Home" como página inicial

2. **Criar as páginas necessárias:**

```
Página: Início (Home Page)
- Template: Front Page
- Slug: /

Página: Serviços
- Template: Services Page
- Slug: /servicos

Página: Biográfico
- Template: Biography Page
- Slug: /biografico

Página: Escritório
- Template: Office Page
- Slug: /escritorio

Página: Contato
- Template: Contact Page
- Slug: /contato
```

3. **Configurar menu de navegação:**
   - Vá para Aparência → Menus
   - Crie um novo menu com as 5 páginas
   - Atribua o menu à posição "Primary Menu"

## 📁 Estrutura de Arquivos

```
psychologist-theme/
├── style.css           # Estilos principais e informações do tema
├── functions.php       # Funções e configurações do WordPress
├── header.php          # Cabeçalho e navegação
├── footer.php          # Rodapé
├── index.php           # Modelo padrão
├── front-page.php      # Página inicial
├── page-servicos.php   # Página de serviços
├── page-biografico.php # Página biográfica
├── page-escritorio.php # Página do escritório
├── page-contato.php    # Página de contato
├── js/
│   └── main.js         # Scripts JavaScript
└── README.md           # Este arquivo
```

## 🎨 Paleta de Cores

O tema utiliza as cores da imagem do logotipo:

```css
--primary-beige: #E8E8E0;        /* Bege principal */
--light-cream: #F5F3F0;          /* Creme claro */
--accent-brown: #A89080;         /* Marrom accent */
--dark-brown: #5C5C5C;           /* Marrom escuro */
--text-dark: #3A3A3A;            /* Texto escuro */
--gold-accent: #C4A57B;          /* Ouro/dourado */
```

## ✨ Funcionalidades

### Design Responsivo
- Completamente otimizado para mobile, tablet e desktop
- Menu adaptativo para telas pequenas
- Imagens e conteúdo fluidos

### Animações
- Fade-in suave no carregamento de páginas
- Animações de scroll para cartões e itens
- Efeitos de hover em botões e links
- Transições suaves em todas as interações

### Componentes Inclusos

1. **Hero Sections**: Banners de impacto em cada página
2. **Cards**: Componentes reutilizáveis para serviços e informações
3. **Galeria**: Galeria de imagens com overlay interativo
4. **Formulário de Contato**: Formulário funcional com validação
5. **FAQ**: Seção de perguntas frequentes expansível
6. **Mapas**: Integração com Google Maps

## 📝 Personalizando o Conteúdo

### Alterar Informações de Contato

Edite o arquivo `footer.php` e `page-contato.php`:

```php
// Altere em footer.php
<p>📱 Telefone: (11) 99999-9999</p>  // Seu telefone
<p>✉️ Email: contato@psicologia.com.br</p>  // Seu email

// Altere em page-contato.php
Rua Centro, 123 - Sala 456  // Seu endereço
```

### Alterar Logo/Nome

1. Vá para Aparência → Customizar
2. Altere o título do site em "Informações do Site"
3. Ou edite em `header.php`

### Personalizar Cores

Edite as variáveis CSS no topo de `style.css`:

```css
:root {
  --primary-beige: #E8E8E0;     /* Altere aqui */
  --accent-brown: #A89080;      /* Altere aqui */
  /* ... outros valores */
}
```

### Adicionar Suas Imagens

Substitua as URLs de placeholder de imagens:

```php
// Procure por isto em cada página:
https://via.placeholder.com/400x300/E8E8E0/A89080?text=...

// E substitua pela URL real da sua imagem
```

## 🔧 Customizações Avançadas

### Adicionar Novo Campo Personalizado

1. Edite `functions.php`
2. Use a biblioteca ACF (Advanced Custom Fields) - recomendado

### Modificar Templates

Cada página tem seu template específico:
- `front-page.php` - Página inicial
- `page-servicos.php` - Serviços
- `page-biografico.php` - Biografia
- `page-escritorio.php` - Escritório
- `page-contato.php` - Contato

### Adicionar Plugins Recomendados

- **Contact Form 7**: Formulários de contato
- **Yoast SEO**: Otimização para buscas
- **WP Rocket**: Cache e performance
- **Elementor**: Editor visual (opcional)

## 📱 Dicas de Responsividade

O tema já é responsivo, mas você pode ajustar o `breakpoint` em `style.css`:

```css
@media (max-width: 768px) {
  /* Estilos para celular */
}

@media (max-width: 480px) {
  /* Estilos para celular pequeno */
}
```

## 🐛 Troubleshooting

### Páginas não aparecem no menu
- Certifique-se de que as páginas estão publicadas
- Verifique os slugs (URLs) das páginas
- Regenere o menu de navegação

### Imagens não aparecem
- Adicione permissões adequadas à pasta `/uploads/`
- Use URLs absolutas para imagens externas
- Verifique o Console do navegador (F12) para erros

### Estilos não carregam
- Limpe o cache do navegador (Ctrl+Shift+Del)
- Regenere o cache do WordPress
- Verifique o caminho de `style.css`

### Formulário não funciona
- Ative os nonces no `functions.php`
- Verifique se o servidor permite POST
- Teste com um formulário simples primeiro

## 📞 Suporte

Para dúvidas sobre o tema:
1. Revise a documentação acima
2. Consulte a documentação oficial do WordPress
3. Verifique os comentários no código

## 📄 Licença

Este tema é fornecido como está para uso em projetos de psicologia.

## 🎯 Próximos Passos

1. ✅ Instale o tema
2. ✅ Crie as 5 páginas principais
3. ✅ Configure o menu de navegação
4. ✅ Adicione suas informações de contato
5. ✅ Faça upload de suas fotos
6. ✅ Customize as cores (opcional)
7. ✅ Teste em diferentes dispositivos
8. ✅ Ative plugins de SEO
9. ✅ Configure o backup automático
10. ✅ Publique seu site!

---

**Versão**: 1.0
**Última atualização**: 2026
**Compatibilidade**: WordPress 5.0+

# 🚀 Guia de Instalação - Tema Psicóloga Moderno

## ⚡ Início Rápido (5 minutos)

### 1. Preparar os Arquivos

Todos os arquivos devem estar em:
```
/wordpress/
├── style.css
├── functions.php
├── header.php
├── footer.php
├── front-page.php
├── page-servicos.php
├── page-biografico.php
├── page-escritorio.php
├── page-contato.php
├── js/main.js
└── README.md
```

### 2. Carregar no WordPress

Se você está usando WordPress localmente ou em um servidor:

**Opção A: Upload via FTP**
1. Conecte-se via FTP ao seu servidor
2. Vá para `/wp-content/themes/`
3. Crie uma pasta chamada `psychologist`
4. Faça upload de todos os arquivos para dentro desta pasta

**Opção B: Upload via Painel WordPress**
1. Vá para Aparência → Temas
2. Clique em "Adicionar Novo"
3. Clique em "Fazer Upload de Tema"
4. Selecione os arquivos
5. Clique em "Instalar Agora"

### 3. Ativar o Tema

1. Vá para WordPress Admin
2. Aparência → Temas
3. Procure por "Psicóloga Moderno"
4. Clique em "Ativar"

## 📋 Configuração Completa (15 minutos)

### Passo 1: Configurar Página Inicial

1. Vá para **Configurações → Leitura**
2. Selecione "Uma página estática" 
3. Defina a página inicial (você criará essa página no próximo passo)
4. Clique em "Salvar Alterações"

### Passo 2: Criar as Páginas

Você precisa criar 5 páginas. Para cada uma:

#### Página 1: Início (Home)
1. Vá para **Páginas → Adicionar Nova**
2. **Título**: `Início` ou `Home`
3. **Slug**: deixe em branco (será `/`)
4. **Template**: Selecione "Home Page"
5. Clique em **Publicar**

#### Página 2: Serviços
1. Vá para **Páginas → Adicionar Nova**
2. **Título**: `Serviços`
3. **Slug**: `servicos`
4. **Template**: Selecione "Services Page"
5. Clique em **Publicar**

#### Página 3: Biográfico
1. Vá para **Páginas → Adicionar Nova**
2. **Título**: `Biográfico` ou `Sobre Mim`
3. **Slug**: `biografico`
4. **Template**: Selecione "Biography Page"
5. Clique em **Publicar**

#### Página 4: Escritório
1. Vá para **Páginas → Adicionar Nova**
2. **Título**: `Escritório` ou `Nosso Espaço`
3. **Slug**: `escritorio`
4. **Template**: Selecione "Office Page"
5. Clique em **Publicar**

#### Página 5: Contato
1. Vá para **Páginas → Adicionar Nova**
2. **Título**: `Contato`
3. **Slug**: `contato`
4. **Template**: Selecione "Contact Page"
5. Clique em **Publicar**

### Passo 3: Configurar Menu de Navegação

1. Vá para **Aparência → Menus**
2. Clique em "Criar um Novo Menu"
3. **Nome do Menu**: `Menu Principal`
4. Clique em "Criar Menu"
5. Adicione as 5 páginas ao menu:
   - Clique em "Adicionar Itens"
   - Selecione cada página criada
   - Clique em "Adicionar ao Menu"
6. Ordene as páginas (você pode arrastar):
   - Início
   - Serviços
   - Biográfico
   - Escritório
   - Contato
7. Em "Localização do Menu de Exibição", marque "Primary Menu"
8. Clique em "Salvar Menu"

### Passo 4: Definir Página Inicial

1. Volte para **Configurações → Leitura**
2. Em "Página inicial", selecione a página "Início"
3. Clique em "Salvar Alterações"

## 📝 Editar Conteúdo

### Adicionar/Editar Informações de Contato

Edite diretamente no WordPress a página de "Contato" ou edite os arquivos:

**Em `footer.php`:**
- Telefone
- Email
- Horários

**Em `page-contato.php`:**
- Endereço completo
- Coordenadas do mapa
- Redes sociais

### Adicionar Suas Fotos

1. Vá para **Mídia → Adicionar Novo**
2. Faça upload de suas fotos
3. Copie o link da imagem
4. Cole nos seguintes locais:

- **Foto de perfil** (página Biográfico):
  - Edite `page-biografico.php`
  - Procure por `https://via.placeholder.com/400x500/...`
  - Substitua pelo link da sua foto

- **Fotos do escritório** (página Escritório):
  - Edite `page-escritorio.php`
  - Procure por `https://via.placeholder.com/400x300/...`
  - Substitua pelos links de suas fotos

### Personalizar Texto

Todos os textos "Lorem ipsum" podem ser editados:

1. Nas páginas criadas (via editor WordPress)
2. Diretamente nos arquivos PHP se preferir

Procure por:
```
Lorem ipsum dolor sit amet, consectetur adipiscing elit...
```

E substitua pelo seu conteúdo.

## 🎨 Customizar Cores

Se quiser alterar as cores do tema:

1. Edite `style.css`
2. Procure por:
```css
:root {
  --primary-beige: #E8E8E0;      /* Cor primária */
  --light-cream: #F5F3F0;        /* Fundo claro */
  --accent-brown: #A89080;       /* Cor de destaque */
  --dark-brown: #5C5C5C;         /* Texto escuro */
  --text-dark: #3A3A3A;          /* Texto padrão */
  --gold-accent: #C4A57B;        /* Cor gold */
}
```

3. Altere os valores hex (#XXXXXX) para as cores desejadas
4. Salve o arquivo
5. Atualize seu site no navegador (Ctrl+F5)

## ✅ Checklist de Verificação

Após a instalação, verifique:

- [ ] Tema ativado em Aparência → Temas
- [ ] 5 páginas criadas
- [ ] Menu criado com as 5 páginas
- [ ] Página inicial configurada
- [ ] Links de navegação funcionando
- [ ] Informações de contato atualizadas
- [ ] Fotos do perfil adicionadas
- [ ] Galeria de escritório com suas imagens
- [ ] Telefone e email corretos
- [ ] Site responsivo (teste em celular)
- [ ] Formulário de contato funcional
- [ ] FAQ expandindo/contraindo corretamente

## 🔧 Troubleshooting

### Problema: As páginas não aparecem no menu
**Solução:**
1. Verifique se as páginas estão marcadas como "Publicada"
2. Regenere o menu
3. Limpe o cache do navegador (Ctrl+Shift+Del)

### Problema: Imagens não carregam
**Solução:**
1. Verifique se a URL da imagem está correta
2. Certifique-se de que a imagem foi carregada na Mídia
3. Use URLs absolutas (incluindo https://)

### Problema: Estilos não aparecem
**Solução:**
1. Limpe cache (Ctrl+Shift+Del)
2. Verifique permissões do servidor
3. Verifique o console do navegador (F12) para erros

### Problema: Menu não aparece no topo
**Solução:**
1. Verifique se o menu foi criado
2. Verifique se foi atribuído ao "Primary Menu"
3. Verifique se há pelo menos uma página publicada

## 🎯 Próximas Otimizações

Após a instalação básica, considere:

1. **Instalar Plugins Recomendados:**
   - Yoast SEO (otimização)
   - Contact Form 7 (formulários avançados)
   - WP Rocket (cache)
   - Wordfence (segurança)

2. **Adicionar Google Analytics**

3. **Configurar SSL/HTTPS**

4. **Otimizar imagens**

5. **Ativar cache**

6. **Configurar backups automáticos**

## 📞 Suporte

Se encontrar problemas:

1. Verifique o arquivo README.md
2. Consulte a documentação oficial do WordPress
3. Verifique o console do navegador (F12)
4. Verifique os logs do servidor

## ✨ Parabéns!

Seu site WordPress para consultório de psicologia está pronto! 

Agora você pode:
- ✅ Publicar mais conteúdo
- ✅ Adicionar mais páginas conforme necessário
- ✅ Instalar plugins para melhorar funcionalidades
- ✅ Implementar SEO
- ✅ Ativar análise de tráfego

---

**Versão**: 1.0
**Data**: 2026
**Compatibilidade**: WordPress 5.0+

# Poti Mosaic Gallery

Plugin WordPress para criar galerias de imagens dinâmicas com layout em mosaico responsivo.

![Versão](https://img.shields.io/badge/vers%C3%A3o-1.0.0-blue.svg)
![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)
![Licença](https://img.shields.io/badge/licen%C3%A7a-GPL%20v2%2B-green.svg)

## 📋 Descrição

O **Poti Mosaic Gallery** é um plugin WordPress moderno e responsivo que permite criar galerias de imagens elegantes com layout em mosaico. Inclui recursos como lightbox integrado, animações suaves, lazy loading e é totalmente customizável.

## ✨ Recursos

- 🎨 **Layout em Mosaico Responsivo** - Design moderno que se adapta a qualquer dispositivo
- 🖼️ **Lightbox Integrado** - Visualização de imagens em tela cheia com navegação
- ⚡ **Lazy Loading** - Carregamento otimizado de imagens para melhor performance
- 🎭 **Animações** - Efeitos de fade, slide e zoom ao carregar as imagens
- 📱 **100% Responsivo** - Funciona perfeitamente em desktop, tablet e mobile
- ⚙️ **Totalmente Customizável** - Configure colunas, espaçamento, animações e muito mais
- 🔌 **Shortcode Simples** - Fácil de usar em qualquer página ou post
- 🎯 **Performance Otimizada** - Código limpo e otimizado para velocidade
- ♿ **Acessível** - Navegação por teclado e suporte a leitores de tela

## 🚀 Instalação

### Método 1: Upload Manual

1. Baixe o plugin
2. Faça upload da pasta `poti-mosaic-gallery` para `/wp-content/plugins/`
3. Ative o plugin através do menu 'Plugins' no WordPress

### Método 2: Via Git

```bash
cd wp-content/plugins/
git clone https://github.com/mrmsoares/poti-mosaic-gallery.git
```

### Método 3: Via Composer (em breve)

```bash
composer require mrmsoares/poti-mosaic-gallery
```

## 📖 Como Usar

### Uso Básico

Use o shortcode `[poti_gallery]` em qualquer página ou post:

```
[poti_gallery ids="1,2,3,4,5"]
```

### Parâmetros Disponíveis

| Parâmetro | Descrição | Padrão | Valores |
|-----------|-----------|--------|---------|
| `ids` | IDs das imagens separados por vírgula | - | Ex: "1,2,3,4" |
| `columns` | Número de colunas | 3 | 1-6 |
| `gap` | Espaçamento entre imagens (px) | 15 | 0-50 |
| `size` | Tamanho da imagem | medium | thumbnail, medium, large, full |
| `orderby` | Ordenar por | post__in | post__in, rand, title, date |
| `order` | Ordem | ASC | ASC, DESC |
| `lightbox` | Ativar lightbox | true | true, false |
| `animation` | Tipo de animação | fade | none, fade, slide, zoom |

### Exemplos de Uso

**Galeria com 4 colunas:**
```
[poti_gallery ids="1,2,3,4,5,6,7,8" columns="4"]
```

**Galeria sem lightbox:**
```
[poti_gallery ids="1,2,3,4" lightbox="false"]
```

**Galeria com animação de zoom:**
```
[poti_gallery ids="1,2,3,4" animation="zoom"]
```

**Galeria totalmente customizada:**
```
[poti_gallery ids="1,2,3,4,5,6" columns="3" gap="20" size="large" lightbox="true" animation="slide"]
```

## ⚙️ Configurações

Acesse **Configurações > Poti Gallery** no painel do WordPress para configurar as opções padrão:

- **Colunas Padrão** - Número de colunas (1-6)
- **Espaçamento** - Espaçamento entre imagens em pixels (0-50)
- **Lightbox** - Ativar/desativar lightbox por padrão
- **Lazy Load** - Ativar/desativar carregamento sob demanda
- **Animação** - Escolher tipo de animação padrão

## 🎨 Customização

### CSS Personalizado

Você pode adicionar CSS personalizado para sobrescrever os estilos padrão:

```css
/* Customizar bordas das imagens */
.poti-gallery-item {
    border-radius: 15px;
    overflow: hidden;
}

/* Customizar cor do overlay */
.poti-gallery-overlay {
    background: rgba(0, 120, 255, 0.8);
}

/* Customizar lightbox */
.poti-lightbox-overlay {
    background: rgba(0, 0, 0, 0.98);
}
```

### Filtros e Ações (para desenvolvedores)

```php
// Modificar configurações padrão
add_filter('poti_gallery_default_settings', function($settings) {
    $settings['columns'] = 4;
    $settings['gap'] = 20;
    return $settings;
});

// Adicionar classes customizadas
add_filter('poti_gallery_item_classes', function($classes, $image_id) {
    $classes[] = 'custom-class';
    return $classes;
}, 10, 2);
```

## 🌐 Navegação do Lightbox

### Mouse
- Clique na imagem para abrir o lightbox
- Clique nas setas para navegar
- Clique no X ou fora da imagem para fechar

### Teclado
- `←` (Esquerda) - Imagem anterior
- `→` (Direita) - Próxima imagem
- `ESC` - Fechar lightbox

## 📱 Responsividade

O plugin ajusta automaticamente o número de colunas baseado no tamanho da tela:

- **Desktop (> 1024px)** - Número de colunas configurado
- **Tablet (768px - 1024px)** - Máximo 3 colunas
- **Mobile (< 768px)** - Máximo 2 colunas
- **Mobile pequeno (< 480px)** - 1 coluna

## 🔧 Requisitos

- WordPress 5.0 ou superior
- PHP 7.4 ou superior
- Navegador moderno com suporte a CSS Grid

## 🤝 Contribuindo

Contribuições são bem-vindas! Para contribuir:

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/NovaFeature`)
3. Commit suas mudanças (`git commit -m 'Adiciona nova feature'`)
4. Push para a branch (`git push origin feature/NovaFeature`)
5. Abra um Pull Request

## 📝 Changelog

### Versão 1.0.0 (2025-11-18)
- 🎉 Lançamento inicial
- ✅ Layout em mosaico responsivo
- ✅ Lightbox integrado
- ✅ Suporte a lazy loading
- ✅ Animações (fade, slide, zoom)
- ✅ Painel de configurações
- ✅ Shortcode completo
- ✅ Navegação por teclado

## 📄 Licença

Este plugin é licenciado sob GPL v2 ou posterior.

## 👤 Autor

**MRM Soares**
- GitHub: [@mrmsoares](https://github.com/mrmsoares)

## 🐛 Reportar Bugs

Encontrou um bug? [Abra uma issue](https://github.com/mrmsoares/poti-mosaic-gallery/issues)

## 💡 Suporte

Para suporte, documentação adicional ou perguntas:
- [Issues do GitHub](https://github.com/mrmsoares/poti-mosaic-gallery/issues)
- [Documentação](https://github.com/mrmsoares/poti-mosaic-gallery/wiki)

---

⭐ Se você gostou deste plugin, considere dar uma estrela no GitHub!
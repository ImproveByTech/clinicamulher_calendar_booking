module.exports = {
  plugins: [
    require('postcss-prefix-selector')({
      prefix: '#ibt_master_section',
      transform: (prefix, selector, prefixedSelector) => {
        // Não prefixe keyframes, html/body, etc.
        if (
          selector.startsWith('html') ||
          selector.startsWith('body') ||
          selector.startsWith('@') ||
          selector.includes(':-ms-') // legado
        ) return selector;
        return prefixedSelector;
      }
    })
  ]
};
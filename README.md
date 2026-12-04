# React Bits for Bricks

Un plugin [Bloomin](https://bloomin.agency).

Plugin WordPress qui transforme **les 223 composants [React Bits](https://reactbits.dev)** **les 17 composants [CrafterUI](https://www.crafterui.com/components)** et **les 75 effets gratuits du [Hyperiux Vault](https://vault.hyperiux.com/effects?tier=free)** en éléments, plus des éléments Bloomin maison, **Bricks Builder** natifs : glisser-déposer depuis le panneau d'éléments, réglages dans le panneau Bricks, tableau de bord pour activer chaque élément avec un aperçu en direct, mises à jour automatiques depuis GitHub.

| Catégorie Bricks | Éléments | Exemples |
| --- | --- | --- |
| React Bits · Text | 33 | Split Text, Blur Text, Shiny Text, Gradient Text, Text Type, Scroll Reveal… |
| React Bits · Animations | 39 | Magnet, Click Spark, Star Border, Splash Cursor, Logo Loop, Pixel Transition… |
| React Bits · Components | 48 | Dock, Carousel, Masonry, Magic Bento, Stack, Card Swap, Circular Gallery… |
| React Bits · Backgrounds | 68 | Aurora, Silk, Galaxy, Hyperspeed, Particles, Liquid Ether, Beams… |
| React Bits · Micro | 35 | Hold Button, Squish Switch, Jelly Radio, Peek Rating, Swipe Toast… |
| CrafterUI | 17 | Corridor Carousel, Hero Carousel, Works Wheel, Mercury Menu, Dynamic Island, Theme Toggle… |
| Bloomin | 19 | Navigation Bar, Pill Navbar, Split Nav, Dropdown Nav, Drawer Menu, Circle Menu, Curtain Menu, Image Menu, Tab Bar, FAQ Accordion, Testimonials, Before After, Tabs, Highlight Text, Image Reveal, Parallax Image, Scroll Progress, Back To Top, Sticker Click |
| Bloomin · WooCommerce | 20 | Side Cart, Cart Button, Add To Cart Button, Checkout, Login Register, Account Dashboard, Account Menu, Order Timeline, Quick View, Wishlist… |
| Hyperiux | 75 | Arc Light, Opal Flow, Shiny Button, Ellipse Carousel, Flickering Text, Block Transition, Fractal Glass… |

## Ce que fait le plugin

- **Aucune installation externe.** React 19, GSAP, Motion, three.js, OGL… sont compilés dans le plugin. Rien à installer sur le site, pas de CDN.
- **Rapide.** Une page sans élément React Bits ne charge rien. Sinon :
  - un chargeur de 2 Ko charge React et **uniquement** le code des composants présents, au moment où ils approchent de l'écran (distance réglable) ; three.js (700 Ko) n'est téléchargé que sur les pages qui utilisent un composant 3D ;
  - le CSS (2 Ko) est intégré à la page avec le premier élément : aucune requête bloquante, aucun décalage de mise en page ;
  - le chargeur et React sont préchargés en parallèle (`modulepreload`), ainsi que le code des éléments qui démarrent tout de suite (curseurs, calques) ;
  - **hors de l'écran, les animations WebGL arrêtent de dessiner** : le GPU et la batterie se reposent, l'animation reprend en revenant ;
  - les polices de React Bits, CrafterUI et Hyperiux (Roboto Flex, Figtree, Caveat, Instrument Serif) sont livrées avec le plugin : aucune requête vers Google Fonts (RGPD, bloqueurs de pub) ;
  - CrafterUI est écrit en Tailwind : ses classes sont compilées une fois dans une feuille partagée (9 Ko gzip), entièrement préfixée par `.rbb-cui`, chargée seulement avec un élément CrafterUI. Elle ne touche ni au thème, ni à Bricks, ni au reste de la page ;
  - Hyperiux aussi est en Tailwind, préfixé par `.rbb-hx` : une petite base partagée, puis une feuille par effet, chargée seulement avec cet effet ;
  - côté PHP, seul un index léger (64 Ko) est lu à chaque requête ; les réglages d'un élément ne sont chargés que s'il est utilisé ; les éléments désactivés ne sont pas enregistrés du tout.
- **Tableau de bord** (menu *React Bits*). Les 354 éléments avec leur miniature, recherche, filtres par catégorie, interrupteur par élément et actions groupées. Un clic ouvre l'aperçu en direct (fond clair ou sombre). Le plugin repère où chaque élément est utilisé (pages, templates, éléments globaux) et demande confirmation avant d'en désactiver un qui sert. Désactiver ce qui ne sert pas allège le panneau de Bricks.
- **Tous les props dans le panneau Bricks.** Chaque prop documenté de React Bits devient un contrôle Bricks (texte, nombre, couleur, sélecteur, case à cocher, image, galerie, lien, icône, répéteur), rangé dans les groupes *Contenu*, *Apparence*, *Animation*, *Interaction* et *Réglages*, avec la description officielle du prop. Les valeurs par défaut sont celles des démos de reactbits.dev.
- **L'onglet Style de Bricks fonctionne** (dimensions, marges, typographie, fond, bordures, responsive…) : les styles du plugin ont une spécificité nulle, donc vos réglages passent toujours devant.
- **Le texte des composants se règle dans l'onglet Contenu.** La *Typographie* native de Bricks s'applique à la boîte de l'élément, que les styles internes du composant recouvrent. Chaque élément qui affiche du texte HTML a donc, dans l'onglet Contenu comme les éléments natifs de Bricks, un groupe *Style du texte* (police, taille, graisse, couleur, interlignage…) qui atteint tout son texte, par-dessus ses propres styles. Les textes dessinés dans un canvas ou en WebGL se règlent avec les réglages du composant (*Font family*, *Font size*, *Color*…), dans l'onglet Contenu.
- **Couleurs globales Bricks** (`var(--…)`), `hsl()`, `oklch()`… sont converties pour les composants WebGL qui n'acceptent que l'hexadécimal.
- **Données dynamiques Bricks** (`{post_title}`, ACF, Meta Box…) dans les textes, images et liens.
- **Éléments imbriquables.** Les fonds (Aurora, Silk…) acceptent des éléments Bricks par-dessus. Les wrappers (Magnet, Star Border, Fade Content, Spotlight Card…) enveloppent n'importe quel élément Bricks. Stack, Scroll Stack, Flip Card et Pixel Transition prennent leurs cartes et faces dans les enfants Bricks.
- **SEO.** Le texte des animations de texte est rendu côté serveur (balise HTML au choix), puis remplacé par l'animation. Le contenu imbriqué reste le HTML de Bricks.
- **Accessibilité.** Une option respecte « réduire les animations » (contenu statique pour ces visiteurs).
- **CrafterUI, réglable pièce par pièce.** Dans l'onglet Contenu, *Couleurs du composant* règle sa palette (clair ou sombre, puis arrière-plan, texte, texte secondaire, surfaces, bordures : seulement celles que le composant utilise). Chaque partie visible a ensuite son propre groupe *Style : …* (titre, légende, compteur, bouton de fermeture…) avec typographie et, pour les boutons et surfaces, couleur d'arrière-plan, bordure, marge intérieure et taille.
- **CrafterUI, clair ou sombre.** L'élément Theme Toggle bascule toute la page : il pose la classe `dark` sur `<html>`, que les éléments CrafterUI suivent, garde le choix du visiteur et le rétablit avant l'affichage.
- **Hyperiux, taille réglable.** Les effets Hyperiux sont dessinés pour remplir l'écran. Ceux qui en dépendent ont un réglage *Hauteur* (onglet Contenu, groupe *Taille*) : n'importe quelle hauteur CSS (`600px`, `80vh`, `auto`…) remplace la hauteur de l'écran, et la largeur suit celle de l'élément. Les effets qui se dessinent par-dessus toute la fenêtre restent dans leur élément. Les réglages reprennent les groupes du « remixer » de Hyperiux (couleurs, mouvement, bordure…), avec leurs bornes et leurs options.
- **Transitions de page Hyperiux.** Block Transition et Chess Grid Transition se placent une fois, dans le template d'en-tête ou de pied de page : elles couvrent la page au clic sur un lien interne, puis révèlent la suivante. Un lien avec `data-no-transition` ou la classe `rbb-no-transition` y échappe.
- **Éléments Bloomin.** Écrits pour ce plugin, sans code tiers :
  - *Navigation Bar* : logo, liens (un menu WordPress ou un répéteur) et bouton d'action, en barre pleine largeur ou flottante aux coins arrondis. Fixée en haut, elle s'efface quand on descend et revient dès qu'on remonte. Sous le point de bascule (900 px par défaut), les liens passent dans un menu plein écran qui se déroule (ou une carte sous la barre), liens qui montent un par un, Échap pour fermer. La page courante est soulignée. Dans le builder, elle reste dans le flux de la page pour être éditable ;
  - *Huit autres menus*, qui partagent les mêmes réglages (menu WordPress ou répéteur, bouton d'action, couleurs, hauteur, barre fixe qui s'efface au défilement ou posée par-dessus la page, point de bascule, Échap pour fermer, focus géré) :
    - *Pill Navbar* : les liens dans une pilule, une pastille glisse sous le lien survolé ;
    - *Split Nav* : logo au centre, liens répartis de chaque côté, lettres qui roulent au survol ;
    - *Dropdown Nav* : sous-menus en cartes au survol ou au clic (sous-éléments du menu WordPress, ou lignes « Libellé | URL »), accordéon sur mobile ;
    - *Drawer Menu* : panneau latéral (gauche ou droite) avec liens numérotés et un pied de panneau (adresse, contact) ;
    - *Circle Menu* : un bouton rond, le menu s'ouvre en cercle depuis le bouton ;
    - *Curtain Menu* : des rideaux de couleur tombent l'un après l'autre, liens numérotés et filets ;
    - *Image Menu* : menu plein écran coupé en deux, chaque lien survolé affiche son image ;
    - *Tab Bar* : barre d'onglets en bas de l'écran comme une app, icônes au choix, sur mobile seulement ou partout ;
  - *Sticker Click* : chaque clic dans la zone (ou sur toute la page) colle un autocollant à l'endroit du clic, légèrement tourné, avec un bord découpé et une ombre. Huit autocollants sont fournis, ou prenez vos propres PNG, WebP ou SVG transparents. Le nombre maximum, la durée de vie, la taille et la rotation se règlent. L'élément enveloppe les éléments Bricks que vous y déposez ;
  - *FAQ Accordion* : questions qui s'ouvrent en douceur (une ou plusieurs à la fois), réponses en texte riche, données structurées FAQPage pour Google ;
  - *Testimonials* : un témoignage à la fois, en fondu ou en glissé, avec photo, nom et rôle, lecture automatique qui s'arrête au survol, flèches, points de progression et glisser au doigt ;
  - *Before After* : deux images superposées et une poignée à glisser (souris, doigt, clavier), à l'horizontale ou à la verticale ;
  - *Tabs* : onglets avec un indicateur qui glisse (pastille ou soulignement) ; chaque panneau est un élément Bricks déposé à l'intérieur ;
  - *Highlight Text* : les mots entre `== ==` reçoivent un coup de surligneur dessiné à l'arrivée dans l'écran ;
  - *Image Reveal* : une image découverte par un rideau de couleur puis un balayage, avec un léger dézoom ;
  - *Parallax Image* : une image qui glisse plus lentement que la page dans son cadre ;
  - *Scroll Progress* et *Back To Top* : barre de progression de lecture, et bouton de retour en haut avec un anneau de progression. À placer une fois, dans un template.
- **WooCommerce.** Vingt éléments Bloomin dans la catégorie *Bloomin · WooCommerce*, visibles seulement quand WooCommerce est actif. Chacun a ses couleurs, son arrondi et des groupes de style par partie (panneau, titre, bouton, cartes…) dans l'onglet Style de Bricks. Le panier passe par l'API Store de WooCommerce, sans rechargement, et reste synchronisé avec les fragments et événements de WooCommerce (mini-panier du thème, autres extensions). Dans le builder, chaque élément affiche des données d'exemple pour être stylé.
  - *Le compte et la commande*, construits sur les formulaires de WooCommerce : moyens de paiement, champs, nonces et extensions continuent de fonctionner.
    - *Checkout* : à placer sur la page de commande. Le formulaire de WooCommerce en deux colonnes, récapitulatif sur le côté (collant, repliable sur mobile), découpé en étapes Coordonnées, Livraison, Paiement. Chaque étape vérifie ses champs obligatoires avant de passer à la suivante ; une erreur au moment de commander ramène à la bonne étape. Ou en une seule page ;
    - *Account Dashboard* : à placer sur la page Mon compte. Menu du compte (barre latérale ou onglets) avec icônes, carte du client, vue d'ensemble (commandes, adresse, e-mail, commandes récentes avec leur statut), puis les pages de WooCommerce (commandes, adresses, détails, téléchargements, extensions). Déconnecté, il affiche la connexion et le mot de passe oublié ;
    - *Login Register* : connexion et création de compte en onglets, afficher le mot de passe, redirection au choix ; suit les réglages de WooCommerce (identifiant et mot de passe générés) ;
    - *Account Menu* : avatar et prénom dans l'en-tête, menu déroulant vers les pages du compte, lien de connexion quand le visiteur est déconnecté ;
    - *Order Timeline* : les étapes d'une commande (passée, payée, en préparation, terminée), sur la page de remerciement, sur une commande dans Mon compte, ou la dernière commande du client.
  - *Le panier et la boutique* :
    - *Side Cart* : panneau latéral qui s'ouvre à chaque ajout et sur les liens vers le panier ; quantités, suppression, code promo, barre de livraison offerte, total et bouton de commande. À placer une fois, dans un template ;
    - *Cart Button* : icône du panier avec pastille (qui rebondit à l'ajout, et l'image du produit vole jusqu'à elle), total au choix, ouvre le Side Cart ;
    - *Add To Cart Button* : ajout sans rechargement, avec chargement puis coche ; les produits variables renvoient à leur page ;
    - *Sticky Add To Cart* : barre qui apparaît quand le bouton d'ajout du produit sort de l'écran, et suit la variation choisie ;
    - *Quick View* : fenêtre produit avec galerie, choix des variations, quantité et ajout ;
    - *Variation Swatches* et *Quantity Stepper* : remplacent les listes de variations (pastilles de couleur ou boutons, options indisponibles barrées) et les champs de quantité de WooCommerce (boutons − et +, mise à jour automatique du panier). À placer une fois ;
    - *Free Shipping Bar*, *Sale Countdown*, *Stock Bar*, *Rating Summary* : seuil de livraison offerte (lu dans les zones de livraison), fin de la promotion, stock restant, note moyenne et répartition des avis ;
    - *Wishlist Button*, *Wishlist*, *Recently Viewed* : liste d'envies et produits vus, gardés dans le navigateur du visiteur, sans compte ;
    - *Woo Toasts* : les messages de WooCommerce (ajouté au panier, erreurs) en notifications qui s'effacent seules.
- **Tout se personnalise.** Chaque élément expose son contenu dans Bricks : textes, libellés, liens, boutons, éléments de menu et sous-menus, onglets, cartes, diapositives, images, icônes et nombre d'éléments (répéteurs). Les valeurs de démo restent les valeurs par défaut : un élément déjà placé ne change pas.
  - *Menus.* Les menus React Bits, CrafterUI et Hyperiux (Card Nav, Staggered Menu, Pill Nav, Bubble Menu, Gooey Nav, Flowing Menu, Line Sidebar, Mercury Menu, Elevate Navbar, Animated Menubar, Animated Sidebar, Directional Menu, Immersive Nav…) acceptent un menu WordPress, ou leurs propres éléments avec sous-menus (lignes « Libellé | URL »), bouton d'action, logo, liens sociaux, ouverture dans un nouvel onglet.
  - *Style par partie.* Onglet Contenu, groupes « Style : … » (barre, liens, lien actif, sous-menu, bouton, carte, titre, légende, flèches, points…) : typographie, couleur au survol, fond et fond au survol, dégradé, bordure, ombre, marges, opacité, transformation, largeur et hauteur. Un réglage vide ne touche à rien ; rempli, il passe devant le style du composant.
  - *Masquer.* Les effets Hyperiux ont un réglage *Masquer* pour retirer les morceaux de démo (titre de page, note, astuce…), puisqu'un texte vidé reprend sa valeur par défaut.
  - Les fenêtres et menus déroulants Hyperiux s'ouvrent désormais dans l'élément, pour que leurs parties se stylent aussi.
  - *Titre.* Les composants, effets plein cadre et fonds ont un groupe *Titre* : un titre (h1 à h6) et un texte, posés sur l'élément (en haut, au milieu, en bas) ou au-dessus et en dessous, avec alignement, typographie, largeur, espacement et fond. Posé sur l'élément, il laisse passer les clics vers le composant.
  - *Centrage du texte.* Les éléments Bloomin centrent leurs libellés sur la hauteur des majuscules, même avec une police qui tombe trop bas ou trop haut (navigateurs qui gèrent `text-box`). Ailleurs, chaque groupe « Style : … » propose *Centrage du texte : sur les majuscules*.
  - *Logo.* Les barres de navigation Bloomin ont *Logo height* juste sous le logo, et un groupe *Style : Logo image* pour régler sa taille par point de rupture.
- **Boutons d'action.** Hold Button, Slide Commit, Fuse Button, etc. ont un réglage *Lien* ouvert quand l'interaction est terminée.

## Installation

1. Ouvrez **Releases** sur GitHub et téléchargez `bricks-react-bits.zip`. Prenez bien ce fichier : c'est lui qui contient la clé de mise à jour (un « Download ZIP » du code fonctionne, mais ne se mettra pas à jour tout seul).
2. WordPress → Extensions → Ajouter → Téléverser.
3. Dans Bricks, cherchez « React Bits » dans le panneau des éléments.

Rien à configurer sur les sites : la clé de lecture GitHub est intégrée à chaque zip de release (voir ci-dessous).

### Mise en place unique : la clé de mise à jour

Le dépôt est privé (la licence React Bits interdit de redistribuer les composants), donc les sites ont besoin d'une clé en lecture seule pour voir les releases. Vous la créez **une seule fois** ; la GitHub Action l'intègre ensuite automatiquement dans chaque zip.

1. GitHub → Settings → Developer settings → **Fine-grained tokens** → *Generate new token* :
   - *Expiration* : **No expiration** ;
   - *Repository access* : *Only select repositories* → `damienjustin/bricks-react` ;
   - *Permissions* → *Repository permissions* → **Contents : Read-only** (rien d'autre).
2. Dans le dépôt : **Settings → Secrets and variables → Actions → New repository secret**, nom `RBB_UPDATE_TOKEN`, valeur : le token.
3. **Actions → Release → Run workflow** pour publier la première release.

Sans ce secret, l'Action ne publie rien (pour ne jamais diffuser un zip incapable de se mettre à jour). Une clé saisie dans *Réglages → React Bits* ou `define( 'RBB_GITHUB_TOKEN', '…' )` dans `wp-config.php` reste possible et passe devant la clé intégrée.

## Mises à jour sur tous les sites

**Chaque mise à jour a son propre numéro de version.** On le monte avant de pousser, dans tous les fichiers à la fois (en-tête du plugin, `RBB_VERSION`, `readme.txt`, `package.json`) :

```bash
npm run release -- patch
```

`patch` pour une correction (`1.1.0` → `1.1.1`), `minor` pour une nouveauté (`1.1.0` → `1.2.0`), `major` pour un changement qui casse quelque chose (`2.0.0`).

**Chaque push sur `main` publie cette version** : la GitHub Action recompile le plugin et publie le zip. Si le numéro n'a pas été monté, elle le fait elle-même (dernière release + 1 patch) et réenregistre le numéro publié sur `main`, pour que le dépôt affiche toujours la version en ligne. Elle refuse de republier un numéro déjà sorti.

Les sites voient la nouvelle version dans *Tableau de bord → Mises à jour* (vérification deux fois par jour, ou bouton *Vérifier maintenant* dans Réglages → React Bits) et, avec **Installer automatiquement** (activé par défaut), l'installent tout seuls.

Les push qui ne touchent que la documentation (`*.md`), les tests ou le workflow ne publient rien.

## Développement

Prérequis : Node 20+ et PHP 7.4+.

```bash
npm install
```

```bash
npm run build
```

| Commande | Rôle |
| --- | --- |
| `npm run build` | Génère le manifeste et les classes, puis compile `assets/dist/` |
| `npm run dev` | Compilation en continu |
| `npm run zip` | Crée `build/bricks-react-bits.zip` |
| `npm run previews` | Refait les miniatures du tableau de bord (`assets/previews/`) dans Chromium |
| `npm run i18n` | Extrait les textes (`languages/*.pot`) et compile les traductions `.po` en `.mo` |
| `npm run release -- minor` | Fixe la prochaine version (minor, major ou x.y.z) et recompile |
| `php tests/render-pages.php && node tests/check-pages.mjs` | Rend les 240 éléments et les vérifie dans Chromium (captures dans `tests/shots/`) |
| `node tests/check-styles.mjs` | Vérifie que *Style du texte* et les parties CrafterUI atteignent bien chaque texte (après `render-pages.php`). Avec `--save`, met à jour `manifest/textless.json` |

### Architecture

```
bricks-react-bits.php         Point d'entrée du plugin
includes/
  class-plugin.php            Enregistre les éléments et catégories Bricks
  class-element.php           Classe de base commune à tous les éléments (contrôles, rendu)
  class-props.php             Réglages Bricks → props React (couleurs, images, répéteurs, données dynamiques…)
  class-assets.php            Chargeur JS (module ES), CSS intégré, préchargements
  class-markup.php            HTML d'un élément (partagé par Bricks et l'aperçu)
  class-woo.php               WooCommerce : données des éléments, formulaires (commande, compte, connexion)
  class-admin.php             Menu React Bits : tableau de bord des éléments
  class-preview.php           Page d'aperçu en direct d'un élément
  class-usage.php             Où chaque élément est utilisé dans Bricks
  class-updater.php           Mises à jour depuis les releases GitHub (clé intégrée au zip)
  class-settings.php          Réglages → React Bits
  generated/                  Index, réglages par élément et classes générés (ne pas éditer)
assets/admin/                 Tableau de bord (CSS et JS sans dépendance)
assets/previews/              Miniatures des éléments (WebP)
languages/                    Traductions (français inclus)
src/
  runtime.ts                  Chargeur : détecte les éléments, lazy loading, builder
  core.tsx                    Monte React, slots Bricks, couleurs, liens
  adapters/                   Adaptateurs des composants qui en ont besoin (Dock, Stepper, Arrow Tooltip…)
  crafterui/                  Tailwind de CrafterUI (thème, variantes) et remplacement de next-themes
  bloomin/                    Éléments Bloomin (nav/ pour les menus, woo/ pour WooCommerce)
  hyperiux/                   Tailwind de Hyperiux et remplacements de next/font, next-transition-router, lenis/react
manifest/
  components.json             Props extraits de React Bits (nom, type, défaut, description)
  crafterui.json              Props extraits de CrafterUI (JSDoc des interfaces)
  bloomin.mjs                 Réglages des éléments Bloomin (déclarés à la main)
  woo.mjs                     Réglages des éléments WooCommerce
  hyperiux.json               Props extraits de Hyperiux (registry.json de chaque effet, types TypeScript)
  hyperiux-overrides.mjs      Ajustements des effets Hyperiux (hauteur, listes d'images, props masqués)
  textless.json               Éléments sans texte HTML (mesuré par tests/check-styles.mjs --save)
  overrides.mjs               Ajustements manuels (répéteurs, imbrication, mise en page)
  extra/                      Contenu éditable et parties stylables, par bibliothèque (fusionnés par-dessus)
vendor/react-bits/            Sources TypeScript de React Bits
vendor/crafterui/             Sources de CrafterUI (registry/crafterui, lib/utils)
vendor/hyperiux/              Sources des effets gratuits de Hyperiux (modifiées par Bloomin pour exposer leur contenu, voir NOTICE), licence MPL 2.0
tools/                        Extraction, génération, packaging, version
```

### Mettre à jour React Bits

```bash
git clone --depth 1 https://github.com/DavidHDev/react-bits.git /tmp/react-bits
```

```bash
rm -rf vendor/react-bits/src && cp -r /tmp/react-bits/src/ts-default vendor/react-bits/src
```

```bash
npm run extract -- /tmp/react-bits && npm run build
```

Les nouveaux composants et props apparaissent automatiquement. Les cas particuliers (répéteurs, imbrication) se règlent dans `manifest/overrides.mjs`.

### Mettre à jour CrafterUI

```bash
git clone --depth 1 https://github.com/SriSomanaath/crafterui.git /tmp/crafterui
```

```bash
rm -rf vendor/crafterui/registry/crafterui && mkdir -p vendor/crafterui/registry && cp -r /tmp/crafterui/registry/crafterui vendor/crafterui/registry/
```

```bash
git -C /tmp/crafterui rev-parse HEAD > vendor/crafterui/REVISION && npm run extract:crafterui && npm run build
```

Les listes d'images et de titres des carrousels, et les parties réglables (`parts`), se règlent dans `manifest/overrides.mjs`. Une partie est repérée par un morceau unique de ses classes dans la source : si une mise à jour de CrafterUI le change, le build s'arrête et indique la partie à corriger. Un nouveau composant qui charge une police Google doit l'avoir dans `src/lib/fonts.ts`, sinon le build s'arrête.

### Mettre à jour Hyperiux

```bash
git clone --depth 1 https://github.com/Hyperiux-Immersion-Labs/hyperiux-components.git /tmp/hyperiux
```

```bash
rm -rf vendor/hyperiux/effects && cp -r /tmp/hyperiux/registry/effects vendor/hyperiux/effects && find vendor/hyperiux/effects -name package.json -delete
```

```bash
git -C /tmp/hyperiux rev-parse HEAD > vendor/hyperiux/REVISION && npm run extract:hyperiux && npm run build
```

Seuls les effets `"tier": "free"` sont extraits. Mettez aussi à jour la révision dans `vendor/hyperiux/NOTICE.txt`. Les props sans réglage utile (classes Tailwind, callbacks), les listes d'images et la hauteur par défaut se règlent dans `manifest/hyperiux-overrides.mjs`.

### Limites des effets Hyperiux

Plusieurs effets des catégories Components et Navigation sont des démos dont le contenu est écrit en dur (Dialog, Drawer, Menubar, Sidebar, FAQ, Border Beam, Elevate Navbar…) : leurs couleurs et leur animation se règlent, pas leurs textes, tant que Hyperiux ne les expose pas en props. Le défilement doux Lenis de certaines démos est désactivé (il prendrait le contrôle de toute la page). Les images de démo par défaut viennent de picsum.photos et du CDN de Hyperiux : remplacez-les par les vôtres dans les réglages.

## Licence

Les composants appartiennent à React Bits (David Haz), sous licence **MIT + Commons Clause** (`vendor/react-bits/LICENSE.md`) : vous pouvez les utiliser dans des sites et produits, y compris commerciaux, mais **pas vendre ni redistribuer les composants eux-mêmes**, même regroupés ou portés sous une autre forme. Gardez donc ce dépôt et le zip privés, réservés à vos propres sites et à ceux de vos clients, sans vendre le plugin.

Les composants CrafterUI sont sous licence **MIT** (`vendor/crafterui/LICENSE`, copiée dans le zip).

Les effets Hyperiux sont sous licence **Mozilla Public License 2.0** (`vendor/hyperiux/LICENSE_EFFECTS`). Leurs fichiers ne sont pas modifiés ; le zip contient la licence, un NOTICE et leurs sources exactes (`licenses/hyperiux-source.zip`), comme la MPL le demande pour une distribution compilée. Les liens Google Fonts sont remplacés au build par les polices livrées, ce que le NOTICE décrit.

Les polices Roboto Flex, Figtree, Caveat et Instrument Serif sont sous licence SIL Open Font License (`assets/licenses`).

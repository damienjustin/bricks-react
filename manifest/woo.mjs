/**
 * Bloomin · WooCommerce elements (src/bloomin/woo), declared like the other
 * Bloomin elements (see manifest/bloomin.mjs). Registered only when
 * WooCommerce is active. Text left empty falls back to the label translated
 * in the site's language (includes/class-woo.php, Woo::strings()).
 *
 * Overrides: `data` adds props computed in PHP (product, account, order),
 * `server` renders the element's HTML in PHP (WooCommerce forms), `parts`
 * gives each tagged piece Bricks' own typography, background, border and
 * padding controls.
 */
const C = 'rbbContent';
const A = 'rbbAppearance';
const I = 'rbbInteraction';

const prop = (name, group, spec, description) => ({ name, group, spec: { ...spec, ...(description ? { description } : {}) } });
const num = (def, min, max, step, label) => ({ kind: 'number', default: def, min, max, step, ...(label ? { label } : {}) });
const text = (label, placeholder) => ({ kind: 'text', label, placeholder });
const EMPTY = 'Empty: WooCommerce wording, in the language of the site.';

/** Colors and corners every element paints with. */
function look({ accent = '#111111', accentText = '#ffffff', background = '#ffffff', color = '#111111', radius = 12, surface = true } = {}) {
  return [
    prop('accent', A, { kind: 'color', default: accent, label: 'Accent (buttons)' }),
    prop('accentText', A, { kind: 'color', default: accentText, label: 'Text on accent' }),
    ...(surface
      ? [prop('background', A, { kind: 'color', default: background, label: 'Background' }), prop('color', A, { kind: 'color', default: color, label: 'Text color' })]
      : []),
    prop('border', A, { kind: 'color', label: 'Border color' }, 'Empty: a light tint of the text color.'),
    prop('radius', A, num(radius, 0, 40, 1, 'Corner radius (px)'))
  ];
}

const product = prop('product', C, num(0, 0, 9999999, 1, 'Product ID'), '0: the product of the page, or of the query loop the element sits in.');

const el = (name, label, keywords, props) => ({ name, label, category: 'Woo', library: 'bloomin', keywords: ['woocommerce', 'shop', ...keywords], props });

export const components = [
  el('SideCart', 'Side Cart', ['cart', 'drawer', 'mini cart', 'panier', 'offcanvas'], [
    prop('title', C, text('Title', 'Your cart'), EMPTY),
    prop('emptyText', C, text('Empty cart text', 'Your cart is empty.')),
    prop('continueLabel', C, text('Empty cart button', 'Continue shopping')),
    prop('continueLink', C, { kind: 'link', label: 'Empty cart button link' }, 'Empty: the shop page.'),
    prop('checkoutLabel', C, text('Checkout button', 'Checkout')),
    prop('showViewCart', C, { kind: 'bool', default: true, label: 'Link to the cart page' }),
    prop('viewCartLabel', C, text('Cart page link', 'View cart')),
    prop('coupon', C, { kind: 'bool', default: true, label: 'Coupon field' }),
    prop('note', C, { kind: 'bool', default: true, label: 'Shipping note' }),
    prop('noteText', C, text('Shipping note text', 'Shipping and taxes calculated at checkout.')),
    prop('freeShipping', C, { kind: 'bool', default: true, label: 'Free shipping progress' }),
    prop('threshold', C, num(0, 0, 100000, 1, 'Free shipping from'), '0: the minimum amount of the WooCommerce "Free shipping" method.'),
    prop('freeLeft', C, text('Progress text', 'Add {amount} more for free shipping')),
    prop('freeDone', C, text('Reached text', 'Free shipping unlocked')),
    prop('openOnAdd', I, { kind: 'bool', default: true, label: 'Open when a product is added' }),
    prop('side', I, { kind: 'select', default: 'right', options: ['right', 'left'], label: 'Side' }),
    prop('width', A, num(420, 280, 800, 1, 'Width (px)')),
    prop('overlayColor', A, { kind: 'color', default: 'rgba(0, 0, 0, 0.35)', label: 'Page overlay' }),
    ...look()
  ]),
  el('CartButton', 'Cart Button', ['cart', 'icon', 'count', 'badge', 'header'], [
    prop('icon', C, { kind: 'select', default: 'bag', options: ['bag', 'cart', 'basket'], labels: { bag: 'Bag', cart: 'Cart', basket: 'Basket' }, label: 'Icon' }),
    prop('label', C, text('Label'), 'Shown next to the icon. Empty: icon only.'),
    prop('showCount', C, { kind: 'bool', default: true, label: 'Number of items' }),
    prop('hideZero', C, { kind: 'bool', default: false, label: 'Hide the number when the cart is empty' }),
    prop('showTotal', C, { kind: 'bool', default: false, label: 'Cart total' }),
    prop('action', I, { kind: 'select', default: 'auto', options: ['auto', 'page'], labels: { auto: 'Side Cart when on the page', page: 'Cart page' }, label: 'Click opens' }),
    prop('fly', I, { kind: 'bool', default: true, label: 'Added products fly into it' }),
    prop('size', A, num(22, 12, 60, 1, 'Icon size (px)')),
    prop('badgeColor', A, { kind: 'color', label: 'Badge color' }, 'Empty: the accent.'),
    prop('badgeText', A, { kind: 'color', label: 'Badge text color' }),
    ...look({ surface: false })
  ]),
  el('AddToCartButton', 'Add To Cart Button', ['add to cart', 'buy', 'button', 'ajax'], [
    product,
    prop('quantity', C, num(1, 1, 999, 1, 'Quantity')),
    prop('showQuantity', C, { kind: 'bool', default: false, label: 'Quantity stepper' }),
    prop('label', C, text('Label', 'Add to cart'), EMPTY),
    prop('addedLabel', C, text('Added label', 'Added')),
    prop('optionsLabel', C, text('Variable products label', 'Choose options'), 'Variable products link to their page.'),
    prop('icon', A, { kind: 'bool', default: true, label: 'Icon' }),
    prop('fullWidth', A, { kind: 'bool', default: false, label: 'Full width' }),
    ...look({ surface: false })
  ]),
  el('FreeShippingBar', 'Free Shipping Bar', ['free shipping', 'progress', 'livraison', 'threshold'], [
    prop('threshold', C, num(0, 0, 100000, 1, 'Free shipping from'), '0: the minimum amount of the WooCommerce "Free shipping" method.'),
    prop('freeLeft', C, text('Progress text', 'Add {amount} more for free shipping'), '{amount} is replaced by what is left to spend.'),
    prop('freeDone', C, text('Reached text', 'Free shipping unlocked')),
    prop('icon', C, { kind: 'bool', default: true, label: 'Icon' }),
    prop('hideEmpty', C, { kind: 'bool', default: false, label: 'Hide when the cart is empty' }),
    prop('barColor', A, { kind: 'color', label: 'Bar color' }, 'Empty: the accent.'),
    prop('trackColor', A, { kind: 'color', label: 'Track color' }),
    prop('height', A, num(6, 2, 30, 1, 'Bar height (px)')),
    ...look({ surface: false })
  ]),
  el('QuantityStepper', 'Quantity Stepper', ['quantity', 'stepper', 'plus minus', 'cart'], [
    prop('autoUpdate', I, { kind: 'bool', default: true, label: 'Update the cart page by itself' }, 'On the cart page, the cart updates a moment after a quantity changes.'),
    prop('shape', A, { kind: 'select', default: 'pill', options: ['pill', 'square'], label: 'Shape' }),
    prop('height', A, num(44, 28, 80, 1, 'Height (px)')),
    ...look()
  ]),
  el('VariationSwatches', 'Variation Swatches', ['variations', 'swatches', 'color', 'size', 'attributes'], [
    prop('type', C, { kind: 'select', default: 'auto', options: ['auto', 'buttons', 'colors'], labels: { auto: 'Colors when the options are colors', buttons: 'Buttons', colors: 'Colors' }, label: 'Display' }),
    prop('colors', C, { kind: 'strings', label: 'Colors', default: [] }, 'One line per option: Name | #hex (e.g. Sage | #9caf88). Common color names are recognised on their own.'),
    prop('showSelected', C, { kind: 'bool', default: true, label: 'Show the chosen option next to the label' }),
    prop('shape', A, { kind: 'select', default: 'round', options: ['round', 'square'], label: 'Color shape' }),
    prop('size', A, num(36, 20, 80, 1, 'Size (px)')),
    ...look({ radius: 10 })
  ]),
  el('StickyAddToCart', 'Sticky Add To Cart', ['sticky', 'add to cart', 'bar', 'product'], [
    product,
    prop('label', C, text('Button label', 'Add to cart'), EMPTY),
    prop('optionsLabel', C, text('Label before options are chosen', 'Choose options')),
    prop('showImage', C, { kind: 'bool', default: true, label: 'Picture' }),
    prop('showPrice', C, { kind: 'bool', default: true, label: 'Price' }),
    prop('position', I, { kind: 'select', default: 'bottom', options: ['bottom', 'top'], label: 'Position' }),
    prop('hideOnDesktop', I, { kind: 'bool', default: false, label: 'Phones and tablets only' }),
    ...look()
  ]),
  el('QuickView', 'Quick View', ['quick view', 'modal', 'popup', 'product'], [
    product,
    prop('label', C, text('Button label', 'Quick view'), EMPTY),
    prop('style', C, { kind: 'select', default: 'button', options: ['button', 'icon'], labels: { button: 'Button', icon: 'Icon' }, label: 'Button style' }),
    prop('addLabel', C, text('Add to cart label', 'Add to cart')),
    prop('detailsLabel', C, text('Product page link', 'View details')),
    prop('overlayColor', A, { kind: 'color', default: 'rgba(0, 0, 0, 0.45)', label: 'Page overlay' }),
    ...look()
  ]),
  el('WishlistButton', 'Wishlist Button', ['wishlist', 'favorite', 'heart', 'save'], [
    product,
    prop('showLabel', C, { kind: 'bool', default: false, label: 'Show the label' }),
    prop('label', C, text('Label', 'Add to wishlist'), EMPTY),
    prop('savedLabel', C, text('Saved label', 'Remove from wishlist')),
    prop('size', A, num(22, 12, 60, 1, 'Icon size (px)')),
    prop('activeColor', A, { kind: 'color', default: '#e5484d', label: 'Saved color' })
  ]),
  el('Wishlist', 'Wishlist', ['wishlist', 'favorites', 'saved', 'grid'], [
    prop('showTitle', C, { kind: 'bool', default: true, label: 'Title' }),
    prop('title', C, text('Title', 'Wishlist'), EMPTY),
    prop('emptyText', C, text('Empty text', 'Your wishlist is empty.')),
    prop('shopLabel', C, text('Shop link', 'Continue shopping')),
    prop('addLabel', C, text('Add to cart label', 'Add to cart')),
    prop('columns', A, num(4, 1, 6, 1, 'Columns')),
    prop('gap', A, num(24, 0, 80, 1, 'Gap (px)')),
    prop('ratio', A, num(1, 0.5, 2, 0.05, 'Picture ratio (width / height)')),
    ...look()
  ]),
  el('RecentlyViewed', 'Recently Viewed', ['recently viewed', 'history', 'products', 'grid'], [
    prop('showTitle', C, { kind: 'bool', default: true, label: 'Title' }),
    prop('title', C, text('Title', 'Recently viewed'), EMPTY),
    prop('max', C, num(4, 1, 12, 1, 'Products')),
    prop('showButton', C, { kind: 'bool', default: false, label: 'Add to cart buttons' }),
    prop('columns', A, num(4, 1, 6, 1, 'Columns')),
    prop('gap', A, num(24, 0, 80, 1, 'Gap (px)')),
    prop('ratio', A, num(1, 0.5, 2, 0.05, 'Picture ratio (width / height)')),
    ...look()
  ]),
  el('SaleCountdown', 'Sale Countdown', ['countdown', 'sale', 'timer', 'promo', 'urgency'], [
    product,
    prop('date', C, text('End date', '2026-12-31 23:59'), 'Empty: the end of the product\'s scheduled sale price.'),
    prop('label', C, text('Label', 'Offer ends in'), EMPTY),
    prop('variant', A, { kind: 'select', default: 'boxes', options: ['boxes', 'inline'], label: 'Style' }),
    prop('showDays', C, { kind: 'bool', default: true, label: 'Days' }),
    prop('showSeconds', C, { kind: 'bool', default: true, label: 'Seconds' }),
    prop('boxColor', A, { kind: 'color', label: 'Box color' }),
    ...look({ surface: false })
  ]),
  el('RatingSummary', 'Rating Summary', ['rating', 'reviews', 'stars', 'average'], [
    product,
    prop('showBars', C, { kind: 'bool', default: true, label: 'Bars per star' }),
    prop('linkReviews', C, { kind: 'bool', default: true, label: 'Link to the reviews' }),
    prop('hideEmpty', C, { kind: 'bool', default: true, label: 'Hide without reviews' }),
    prop('starColor', A, { kind: 'color', default: '#f5a524', label: 'Star color' }),
    prop('barColor', A, { kind: 'color', label: 'Bar color' }, 'Empty: the star color.'),
    ...look({ surface: false })
  ]),
  el('StockBar', 'Stock Bar', ['stock', 'scarcity', 'low stock', 'inventory'], [
    product,
    prop('text', C, text('Text', 'Only {count} left in stock'), '{count} is replaced by the stock.'),
    prop('threshold', C, num(10, 1, 1000, 1, 'Show from (items left)')),
    prop('max', C, num(20, 1, 1000, 1, 'Full bar (items)')),
    prop('pulse', C, { kind: 'bool', default: true, label: 'Pulsing dot' }),
    prop('barColor', A, { kind: 'color', default: '#e5484d', label: 'Bar color' })
  ]),
  el('WooToasts', 'Woo Toasts', ['notices', 'toast', 'notification', 'messages', 'alerts'], [
    prop('position', I, { kind: 'select', default: 'bottom-right', options: ['top-right', 'top-center', 'bottom-right', 'bottom-center', 'bottom-left'], label: 'Position' }),
    prop('duration', I, num(5, 1.5, 20, 0.5, 'Duration (s)'), 'Errors stay until closed.'),
    prop('pageNotices', C, { kind: 'bool', default: true, label: 'WooCommerce notices' }),
    prop('addedNotice', C, { kind: 'bool', default: true, label: 'Notice when a product is added' }),
    prop('addedText', C, text('Added text', '{name} has been added to your cart.')),
    prop('successColor', A, { kind: 'color', default: '#2f9e5b', label: 'Success color' }),
    prop('errorColor', A, { kind: 'color', default: '#d93025', label: 'Error color' }),
    ...look()
  ]),
  el('Checkout', 'Checkout', ['checkout', 'steps', 'multi-step', 'payment', 'commande'], [
    prop('mode', C, { kind: 'select', default: 'steps', options: ['steps', 'onepage'], labels: { steps: 'Steps', onepage: 'One page' }, label: 'Layout' }),
    prop('stepDetails', C, text('Step 1', 'Details'), EMPTY),
    prop('stepShipping', C, text('Step 2', 'Shipping'), 'Skipped when the cart needs no shipping.'),
    prop('stepPayment', C, text('Step 3', 'Payment')),
    prop('nextLabel', C, text('Next button', 'Continue')),
    prop('backLabel', C, text('Back button', 'Back')),
    prop('summaryTitle', C, text('Summary title', 'Order summary')),
    prop('stickySummary', I, { kind: 'bool', default: true, label: 'Summary follows the scroll' }),
    prop('fieldBackground', A, { kind: 'color', default: '#ffffff', label: 'Field background' }),
    prop('summaryBackground', A, { kind: 'color', default: '#f5f5f4', label: 'Summary background' }),
    prop('fieldHeight', A, num(50, 36, 80, 1, 'Field height (px)')),
    ...look({ surface: false })
  ]),
  el('LoginRegister', 'Login Register', ['login', 'register', 'sign in', 'account', 'connexion'], [
    prop('loginTitle', C, text('Login title', 'Log in'), EMPTY),
    prop('registerTitle', C, text('Register title', 'Create an account')),
    prop('loginButton', C, text('Login button', 'Log in')),
    prop('registerButton', C, text('Register button', 'Create my account')),
    prop('register', C, { kind: 'bool', default: true, label: 'Registration' }, 'Also needs "Allow customers to create an account on the My account page" in WooCommerce › Settings › Accounts.'),
    prop('start', C, { kind: 'select', default: 'login', options: ['login', 'register'], labels: { login: 'Login', register: 'Registration' }, label: 'Open on' }),
    prop('redirect', C, { kind: 'link', label: 'After login, go to' }, 'Empty: the page the visitor was on, or My account.'),
    prop('fieldBackground', A, { kind: 'color', default: '#ffffff', label: 'Field background' }),
    prop('cardBackground', A, { kind: 'color', default: '#ffffff', label: 'Card background' }),
    ...look({ surface: false })
  ]),
  el('AccountDashboard', 'Account Dashboard', ['my account', 'account', 'dashboard', 'orders', 'customer', 'compte'], [
    prop('navStyle', C, { kind: 'select', default: 'sidebar', options: ['sidebar', 'tabs', 'cards'], labels: { sidebar: 'Sidebar', tabs: 'Tabs', cards: 'Cards' }, label: 'Menu' }),
    prop('icons', C, { kind: 'bool', default: true, label: 'Menu icons' }),
    prop('profile', C, { kind: 'bool', default: true, label: 'Name and picture' }),
    prop('overview', C, { kind: 'bool', default: true, label: 'Overview on the dashboard page' }, 'Greeting, shortcuts and recent orders instead of WooCommerce\'s welcome text.'),
    prop('greeting', C, text('Greeting', 'Hello {name}'), '{name} is replaced by the first name.'),
    prop('intro', C, text('Introduction', 'Follow your orders, manage your addresses and update your details.')),
    prop('recentOrders', C, num(3, 0, 10, 1, 'Recent orders')),
    prop('loginTitle', C, text('Login title (signed out)', 'Log in')),
    prop('registerTitle', C, text('Register title (signed out)', 'Create an account')),
    prop('navBackground', A, { kind: 'color', label: 'Menu background' }),
    prop('cardBackground', A, { kind: 'color', default: '#ffffff', label: 'Card background' }),
    prop('fieldBackground', A, { kind: 'color', default: '#ffffff', label: 'Field background' }),
    ...look({ surface: false })
  ]),
  el('AccountMenu', 'Account Menu', ['account', 'user', 'login', 'header', 'avatar'], [
    prop('loginLabel', C, text('Signed out label', 'Log in'), EMPTY),
    prop('greeting', C, text('Greeting', 'Hello {name}')),
    prop('showAvatar', C, { kind: 'bool', default: true, label: 'Picture' }),
    prop('showName', C, { kind: 'bool', default: true, label: 'First name' }),
    prop('openOn', I, { kind: 'select', default: 'click', options: ['click', 'hover'], label: 'Open on' }),
    prop('align', I, { kind: 'select', default: 'right', options: ['right', 'left'], label: 'Menu aligned' }),
    ...look()
  ]),
  el('OrderTimeline', 'Order Timeline', ['order', 'tracking', 'status', 'timeline', 'thank you'], [
    prop('latest', C, { kind: 'bool', default: false, label: 'Elsewhere: the visitor\'s latest order' }, 'On the order received page and on an order in My account, that order is shown.'),
    prop('title', C, text('Title', 'Order #{number}'), EMPTY),
    prop('showHeader', C, { kind: 'bool', default: true, label: 'Title, status and total' }),
    prop('placedLabel', C, text('Step 1', 'Order placed')),
    prop('paidLabel', C, text('Step 2', 'Payment received')),
    prop('preparingLabel', C, text('Step 3', 'Preparing')),
    prop('completedLabel', C, text('Step 4', 'Completed')),
    prop('layout', A, { kind: 'select', default: 'horizontal', options: ['horizontal', 'vertical'], label: 'Layout' }),
    prop('doneColor', A, { kind: 'color', label: 'Done color' }, 'Empty: the accent.'),
    ...look({ surface: false })
  ])
];

const part = (key, label, type) => ({ key, label, ...(type ? { type } : {}) });
const W = { requires: 'woocommerce', data: true, layout: 'block', theme: 'light' };

export const overrides = {
  SideCart: { ...W, layout: 'cursor', eager: true, module: 'woo/SideCart', parts: [part('panel', 'Panel', 'surface'), part('title', 'Title'), part('item', 'Item', 'surface'), part('name', 'Product name'), part('price', 'Price'), part('total', 'Total'), part('button', 'Checkout button', 'box')] },
  CartButton: { ...W, layout: 'inline', eager: true, module: 'woo/CartButton', parts: [part('icon', 'Icon', 'box'), part('badge', 'Badge', 'box')] },
  AddToCartButton: { ...W, layout: 'inline', module: 'woo/AddToCartButton', parts: [part('button', 'Button', 'box')] },
  FreeShippingBar: { ...W, module: 'woo/FreeShippingBar', parts: [part('text', 'Text'), part('bar', 'Bar', 'surface')] },
  QuantityStepper: { ...W, layout: 'cursor', eager: true, module: 'woo/QuantityStepper', theme: 'light' },
  VariationSwatches: { ...W, layout: 'cursor', eager: true, module: 'woo/VariationSwatches', theme: 'light' },
  StickyAddToCart: { ...W, eager: true, module: 'woo/StickyAddToCart', parts: [part('bar', 'Bar', 'surface'), part('name', 'Product name'), part('price', 'Price'), part('button', 'Button', 'box')] },
  QuickView: { ...W, layout: 'inline', module: 'woo/QuickView', parts: [part('button', 'Button', 'box'), part('dialog', 'Window', 'surface'), part('name', 'Product name'), part('price', 'Price')] },
  WishlistButton: { ...W, layout: 'inline', module: 'woo/WishlistButton', parts: [part('button', 'Button', 'box')] },
  Wishlist: { ...W, module: 'woo/Wishlist', parts: [part('title', 'Title'), part('card', 'Card', 'surface'), part('name', 'Product name'), part('price', 'Price'), part('button', 'Button', 'box')] },
  RecentlyViewed: { ...W, module: 'woo/RecentlyViewed', parts: [part('title', 'Title'), part('card', 'Card', 'surface'), part('name', 'Product name'), part('price', 'Price')] },
  SaleCountdown: { ...W, module: 'woo/SaleCountdown', parts: [part('label', 'Label'), part('box', 'Boxes', 'surface')] },
  RatingSummary: { ...W, module: 'woo/RatingSummary', parts: [part('average', 'Average'), part('bar', 'Bars', 'surface')] },
  StockBar: { ...W, module: 'woo/StockBar', parts: [part('text', 'Text'), part('bar', 'Bar', 'surface')] },
  WooToasts: { ...W, layout: 'cursor', eager: true, module: 'woo/WooToasts', theme: 'light', parts: [part('toast', 'Notice', 'surface')] },
  Checkout: { ...W, server: true, eager: true, module: 'woo/Checkout', theme: 'light', parts: [part('steps', 'Steps'), part('summary', 'Summary', 'surface'), part('button', 'Continue buttons', 'box')] },
  LoginRegister: { ...W, server: true, eager: true, module: 'woo/LoginRegister', theme: 'light', parts: [part('card', 'Card', 'surface'), part('tabs', 'Tabs', 'surface'), part('title', 'Title'), part('field', 'Fields', 'box'), part('button', 'Button', 'box')] },
  AccountDashboard: { ...W, server: true, eager: true, module: 'woo/AccountDashboard', theme: 'light', parts: [part('nav', 'Menu', 'surface'), part('navLink', 'Menu links', 'box'), part('content', 'Content', 'surface'), part('title', 'Greeting'), part('card', 'Cards', 'surface')] },
  AccountMenu: { ...W, layout: 'inline', eager: true, module: 'woo/AccountMenu', parts: [part('button', 'Button', 'box'), part('panel', 'Menu', 'surface')] },
  OrderTimeline: { ...W, module: 'woo/OrderTimeline', parts: [part('title', 'Title'), part('dot', 'Dots', 'box')] }
};

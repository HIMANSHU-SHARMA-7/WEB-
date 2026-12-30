"use strict";

const CATEGORIES = ["Electronics", "Clothing", "Accessories"];

const PRODUCTS = [
  {
    id: 1,
    name: "Wireless Earbuds",
    price: 1999,
    category: "Electronics",
    description: "Bluetooth 5.3 earbuds with 24-hour battery life.",
  },
  {
    id: 2,
    name: "Smart Watch",
    price: 3499,
    category: "Electronics",
    description: "Tracks steps, sleep and heart rate.",
  },
  {
    id: 3,
    name: "Bluetooth Speaker",
    price: 1499,
    category: "Electronics",
    description: "Portable, water-resistant speaker with deep bass.",
  },
  {
    id: 4,
    name: "Power Bank 10000mAh",
    price: 899,
    category: "Electronics",
    description: "Slim power bank with fast charging.",
  },
  {
    id: 5,
    name: "Cotton T-Shirt",
    price: 499,
    category: "Clothing",
    description: "Soft, breathable cotton for everyday wear.",
  },
  {
    id: 6,
    name: "Denim Jacket",
    price: 1799,
    category: "Clothing",
    description: "Classic fit jacket in washed blue denim.",
  },
  {
    id: 7,
    name: "Running Shoes",
    price: 2299,
    category: "Clothing",
    description: "Lightweight shoes with cushioned soles.",
  },
  {
    id: 8,
    name: "Canvas Backpack",
    price: 1199,
    category: "Accessories",
    description: "Roomy backpack with a padded laptop pocket.",
  },
  {
    id: 9,
    name: "Sunglasses",
    price: 699,
    category: "Accessories",
    description: "UV-protected lenses with a lightweight frame.",
  },
  {
    id: 10,
    name: "Leather Wallet",
    price: 599,
    category: "Accessories",
    description: "Slim wallet with six card slots.",
  },
];

const FEATURED_COUNT = 4;
const MAX_QUANTITY = 10;
const SHIPPING_FEE = 99;
const FREE_SHIPPING_OVER = 2000;

const SPECIFICATIONS = {
  Electronics: [
    ["Warranty", "1 year"],
    ["Connectivity", "Bluetooth 5.3"],
    ["Charging", "USB-C"],
    ["In the box", "Device, cable, manual"],
  ],
  Clothing: [
    ["Material", "Cotton blend"],
    ["Fit", "Regular"],
    ["Care", "Machine wash cold"],
    ["Sizes", "S, M, L, XL"],
  ],
  Accessories: [
    ["Material", "Canvas or leather"],
    ["Size", "Standard"],
    ["Care", "Wipe clean"],
    ["Warranty", "6 months"],
  ],
};

const PRODUCT_VIEWS = [
  { label: "Front", transform: "none" },
  { label: "Side", transform: "scaleX(-1)" },
  { label: "In use", transform: "rotate(-14deg) scale(0.85)" },
  { label: "Packaging", transform: "scale(0.55)" },
];

const SAMPLE_REVIEWS = [
  {
    authorName: "Rohan S.",
    rating: 5,
    text: "Great value for the price. Arrived quickly and works as described.",
    createdAt: "2026-09-12",
  },
  {
    authorName: "Meera K.",
    rating: 4,
    text: "Good quality overall. Packaging could be better, but I would buy again.",
    createdAt: "2026-09-28",
  },
];

const KEYS = {
  cart: "shopease:cart",
  theme: "shopease:theme",
  mode: "shopease:mode",
  users: "shopease:users",
  session: "shopease:session",
  reviews: "shopease:reviews",
  orders: "shopease:orders",
  wishlist: "shopease:wishlist",
};

const PROMO_BANNERS = [
  {
    eyebrow: "Sound and power",
    title: "Music that goes where you go",
    text: "Earbuds, speakers and power banks for the daily commute.",
    cta: "Shop electronics",
    href: "products.html?category=Electronics",
    art: [1, 3, 4],
    tint: 1,
  },
  {
    eyebrow: "New season",
    title: "Layer up, step out",
    text: "Soft tees, a good denim jacket and shoes that keep up.",
    cta: "Shop clothing",
    href: "products.html?category=Clothing",
    art: [5, 6, 7],
    tint: 2,
  },
  {
    eyebrow: "Free delivery over ₹2,000",
    title: "Carry-alls and little extras",
    text: "Bags, shades and a wallet that fits your pocket.",
    cta: "Shop accessories",
    href: "products.html?category=Accessories",
    art: [8, 9, 10],
    tint: 3,
  },
];

const MODES = [
  { id: "normal", label: "Normal" },
  { id: "bubblegum", label: "Bubblegum" },
  { id: "notebook", label: "Notebook" },
  { id: "cafe", label: "Café" },
  { id: "seaside", label: "Seaside" },
];
const DEFAULT_MODE = "normal";

const ART = {
  1: `<path class="c1" d="M25 16c-8 0-13 7-13 16v16c0 8 5 13 12 13s12-5 12-13V32c0-9-4-16-11-16z"/><path class="c1" d="M75 16c8 0 13 7 13 16v16c0 8-5 13-12 13s-12-5-12-13V32c0-9 4-16 11-16z"/><path class="thin" d="M25 25v20M75 25v20"/><path class="c2" d="M25 52c-5 0-8-4-8-9v-9c0-6 3-10 8-10s8 4 8 10v9c0 5-3 9-8 9zM75 52c5 0 8-4 8-9v-9c0-6-3-10-8-10s-8 4-8 10v9c0 5 3 9 8 9z"/><path d="M33 65q17 16 34 0" stroke-dasharray="3 4"/>`,
  2: `<path class="c2" d="M38 5h24l4 25H34zM34 70h32l-4 25H38z"/><rect class="c1" x="24" y="25" width="52" height="50" rx="13"/><rect class="lt" x="31" y="32" width="38" height="36" rx="8"/><circle class="c3" cx="50" cy="50" r="13"/><path d="M50 39v12l8 5"/><path class="thin" d="M42 17h16M42 83h16"/>`,
  3: `<rect class="c3" x="12" y="25" width="76" height="54" rx="17"/><rect class="c1" x="20" y="33" width="60" height="38" rx="12"/><circle class="lt" cx="61" cy="52" r="13"/><circle class="c2" cx="61" cy="52" r="6"/><g class="ink nostroke"><circle cx="31" cy="42" r="2"/><circle cx="39" cy="42" r="2"/><circle cx="31" cy="51" r="2"/><circle cx="39" cy="51" r="2"/><circle cx="31" cy="60" r="2"/><circle cx="39" cy="60" r="2"/></g><path d="M34 25q16-16 32 0" fill="none"/>`,
  4: `<rect class="c3" x="28" y="9" width="44" height="82" rx="10"/><rect class="lt" x="34" y="17" width="32" height="57" rx="5"/><rect class="c1" x="42" y="79" width="16" height="5" rx="2"/><path class="c2" d="M54 25 41 49h9l-4 18 16-27h-10z"/>`,
  5: `<path class="c1" d="m34 13-22 14 10 19 12-6v47h32V40l12 6 10-19-22-14c-3 8-9 12-16 12s-13-4-16-12z"/><path class="thin" d="M34 13c3 8 9 12 16 12s13-4 16-12M50 25v62"/><path class="c2 thin" d="M54 49h10v12H54z"/>`,
  6: `<path class="c3" d="m34 13-23 15 6 49 14-2 3-31v43h32V44l3 31 14 2 6-49-23-15-16 13z"/><path d="M50 26v61M34 13l16 13 16-13"/><path class="c1 thin" d="M37 49h10v12H37zM53 49h10v12H53z"/><path class="c2 thin" d="M50 39v5M50 64v5"/>`,
  7: `<path class="c3" d="M30 27 43 38l8 14 20 7c10 3 17 7 19 15l2 8H9l-1-8c0-8 6-13 14-17z"/><path class="c1" d="m30 27 13 11 8 14 20 7c10 3 17 7 19 15H22c-7 0-12-5-12-11l4-14z"/><path class="lt" d="M9 74h83v8H9z"/><path class="thin" d="m39 43 12 9m-17-3 12 9m-17-2 12 8"/>`,
  8: `<path class="c3" d="M34 28c0-18 32-18 32 0"/><rect class="c1" x="20" y="25" width="60" height="65" rx="15"/><path class="thin" d="M34 28c0-18 32-18 32 0M20 48h60"/><rect class="c2" x="30" y="53" width="40" height="27" rx="7"/><path class="thin" d="M43 63h14M50 53v27"/><path d="M20 40q-10 12 0 27M80 40q10 12 0 27" fill="none"/>`,
  9: `<path class="ink" d="M7 38q18-9 38 0v23Q25 73 7 59zM55 38q20-9 38 0v21Q75 73 55 61z"/><path d="M45 44q5-8 10 0M7 42 1 36M93 42l6-6" fill="none"/><path class="c2 thin" d="M13 43q13-6 26 0v13q-13 6-26 0zM61 43q13-6 26 0v13q-13 6-26 0z"/>`,
  10: `<rect class="c3" x="12" y="22" width="76" height="60" rx="8"/><path class="c1" d="M12 34h76v9H12z"/><path class="thin" d="M22 22v60M78 22v60"/><rect class="c2" x="57" y="49" width="31" height="18" rx="4"/><circle class="lt" cx="66" cy="58" r="2.5"/><path class="thin" d="M29 54h18M29 62h18"/>`,
};

const productArt = (product) =>
  `<svg class="art" viewBox="0 0 100 100" aria-hidden="true" focusable="false">${ART[product.id] ?? ""}</svg>`;

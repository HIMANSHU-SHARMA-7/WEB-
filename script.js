/* ShopEase front-end mini project — plain JavaScript, no framework. */
const PRODUCTS = [
  { id: 1, name: "Casual Sneakers", category: "Footwear", price: 1299, oldPrice: 1999, rating: 4.5, reviews: 120, image: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=85", description: "Comfortable everyday sneakers with a clean, versatile look." },
  { id: 2, name: "Smart Watch", category: "Electronics", price: 2999, oldPrice: 3499, rating: 4.4, reviews: 86, image: "https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=85", description: "A stylish smartwatch for keeping your day on track." },
  { id: 3, name: "Stylish Handbag", category: "Accessories", price: 1899, oldPrice: 2499, rating: 4.6, reviews: 98, image: "https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=700&q=85", description: "A timeless everyday bag with room for your essentials." },
  { id: 4, name: "Wireless Headphones", category: "Electronics", price: 2499, oldPrice: 3299, rating: 4.5, reviews: 210, image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=700&q=85", description: "Lightweight headphones for music, calls and commutes." },
  { id: 5, name: "Sunglasses", category: "Accessories", price: 799, oldPrice: 1199, rating: 4.2, reviews: 73, image: "https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=700&q=85", description: "Classic frames that bring a finishing touch to your look." },
  { id: 6, name: "Men's Hoodie", category: "Clothing", price: 1499, oldPrice: 1999, rating: 4.3, reviews: 64, image: "https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=700&q=85", description: "A soft, relaxed-fit hoodie for comfortable everyday wear." },
  { id: 7, name: "Digital Camera", category: "Electronics", price: 4999, oldPrice: 5999, rating: 4.4, reviews: 51, image: "https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=700&q=85", description: "Capture special moments with this compact camera pick." },
  { id: 8, name: "Perfume", category: "Beauty", price: 1299, oldPrice: 1799, rating: 4.1, reviews: 42, image: "https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=700&q=85", description: "A fresh, elegant fragrance for everyday occasions." },
  { id: 9, name: "Laptop", category: "Electronics", price: 4599, oldPrice: 5299, rating: 4.6, reviews: 88, image: "https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=700&q=85", description: "A versatile laptop for study, work and browsing." },
  { id: 10, name: "Classic T-Shirt", category: "Clothing", price: 599, oldPrice: 899, rating: 4.0, reviews: 39, image: "https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=700&q=85", description: "An easy-to-style staple made for daily comfort." },
  { id: 11, name: "Running Shoes", category: "Footwear", price: 1799, oldPrice: 2399, rating: 4.5, reviews: 105, image: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=85", description: "Supportive, lightweight shoes for active days." },
  { id: 12, name: "Skincare Set", category: "Beauty", price: 999, oldPrice: 1399, rating: 4.3, reviews: 57, image: "https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=700&q=85", description: "A simple self-care set for your daily routine." }
];
const CART_KEY = "shopease_cart_v1", THEME_KEY = "shopease_theme";
const money = value => new Intl.NumberFormat("en-IN", { style: "currency", currency: "INR", maximumFractionDigits: 0 }).format(value);
const safeRead = (key, fallback) => { try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; } };
let cart = safeRead(CART_KEY, []);
let selectedCategory = "All";
let searchTerm = "";
let maxPrice = 5000;
let minRating = 0;
let toastTimer;
function saveCart() { localStorage.setItem(CART_KEY, JSON.stringify(cart)); updateCartCount(); renderCart(); }
function updateCartCount() { const count = cart.reduce((sum, item) => sum + item.qty, 0); document.querySelectorAll(".cart-count").forEach(el => el.textContent = count); }
function showToast(message) { const toast = document.getElementById("toast"); if (!toast) return; toast.textContent = message; toast.classList.add("show"); clearTimeout(toastTimer); toastTimer = setTimeout(() => toast.classList.remove("show"), 2400); }
function productCard(product) {
  return `<article class="product-card">
  <div class="product-image-wrap"><img src="${product.image}" alt="${product.name}" loading="lazy" onerror="this.src='https://placehold.co/500x400/f4f4f4/555?text=ShopEase'"><button class="wishlist-btn" type="button" aria-label="Add ${product.name} to wishlist" data-wishlist="${product.id}">♡</button></div>
  <h3>${product.name}</h3><p class="product-description">${product.category}</p>
  <div class="price-row"><span class="price">${money(product.price)}</span><span class="old-price">${money(product.oldPrice)}</span></div>
  <div><span class="stars">★★★★★</span> <span class="rating-count">${product.rating} (${product.reviews})</span></div>
  <button class="btn" type="button" data-add="${product.id}">Add to Cart</button>
  <button class="text-link" type="button" data-details="${product.id}">View Details</button>
</article>`;
}
function renderFeatured() { const root = document.querySelector("[data-featured-products]"); if (root) root.innerHTML = PRODUCTS.slice(0, 4).map(productCard).join(""); }
function renderProducts() {
  const grid = document.getElementById("productGrid"); if (!grid) return;
  let list = PRODUCTS.filter(p => (selectedCategory === "All" || p.category === selectedCategory) && p.name.toLowerCase().includes(searchTerm) && p.price <= maxPrice && p.rating >= minRating);
  const sort = document.getElementById("sortProducts")?.value || "popular";
  if (sort === "price-low") list.sort((a, b) => a.price - b.price); if (sort === "price-high") list.sort((a, b) => b.price - a.price); if (sort === "name") list.sort((a, b) => a.name.localeCompare(b.name));
  grid.innerHTML = list.map(productCard).join("");
  document.getElementById("resultCount").textContent = `Showing ${list.length} product${list.length === 1 ? "" : "s"}`;
  document.getElementById("emptyState").hidden = list.length > 0;
  document.querySelectorAll("[data-category]").forEach(btn => btn.classList.toggle("active", btn.dataset.category === selectedCategory));
}
function addToCart(id) { const product = PRODUCTS.find(p => p.id === Number(id)); if (!product) return; const existing = cart.find(item => item.id === product.id); if (existing) existing.qty++; else cart.push({ id: product.id, qty: 1 }); saveCart(); showToast(`${product.name} added to cart`); }
function changeQty(id, delta) { const item = cart.find(row => row.id === Number(id)); if (!item) return; item.qty += delta; if (item.qty <= 0) cart = cart.filter(row => row.id !== Number(id)); saveCart(); }
function removeFromCart(id) { cart = cart.filter(row => row.id !== Number(id)); saveCart(); showToast("Item removed from cart"); }
function renderCart() {
  const root = document.getElementById("cartItems"); if (!root) return;
  if (!cart.length) { root.innerHTML = '<p class="muted">Your cart is empty. Add something you love!</p>'; }
  else root.innerHTML = cart.map(item => { const p = PRODUCTS.find(product => product.id === item.id); if (!p) return ""; return `<div class="cart-row"><img src="${p.image}" alt="${p.name}"><div><strong>${p.name}</strong><small>${p.category}</small></div><span class="price price-unit">${money(p.price)}</span><div class="quantity-control"><button type="button" data-qty="${p.id}" data-delta="-1" aria-label="Decrease quantity">−</button><span>${item.qty}</span><button type="button" data-qty="${p.id}" data-delta="1" aria-label="Increase quantity">+</button></div><button class="remove-item" type="button" data-remove="${p.id}" aria-label="Remove ${p.name}">×</button></div>`; }).join("");
  const subtotal = cart.reduce((sum, item) => { const p = PRODUCTS.find(product => product.id === item.id); return sum + (p ? p.price * item.qty : 0); }, 0);
  const shipping = subtotal === 0 || subtotal >= 999 ? 0 : 99;
  document.getElementById("cartSubtotal").textContent = money(subtotal); document.getElementById("cartShipping").textContent = money(shipping); document.getElementById("cartTotal").textContent = money(subtotal + shipping);
}
function openDetails(id) { const p = PRODUCTS.find(product => product.id === Number(id)); const modal = document.getElementById("productModal"); if (!p || !modal) return; document.getElementById("modalContent").innerHTML = `<div class="modal-product"><img src="${p.image}" alt="${p.name}"><div><span class="eyebrow">${p.category}</span><h2>${p.name}</h2><div class="stars">★★★★★ <span class="rating-count">${p.rating} (${p.reviews} reviews)</span></div><p class="price">${money(p.price)} <span class="old-price">${money(p.oldPrice)}</span></p><p>${p.description}</p><p>✓ Easy returns &nbsp; ✓ Secure checkout</p><button class="btn" type="button" data-add="${p.id}">Add to Cart</button></div></div>`; modal.showModal(); }
function applyTheme(theme) { document.body.classList.toggle("dark", theme === "dark"); document.querySelectorAll(".theme-toggle").forEach(button => button.textContent = theme === "dark" ? "☀" : "◐"); }
function initFooter() { const root = document.querySelector("[data-site-footer]"); if (!root) return; root.innerHTML = `<footer class="site-footer"><div class="container"><div class="footer-grid"><div><a class="brand footer-brand" href="index.html"><span class="brand-mark">S</span> ShopEase</a><p class="footer-about">Your one-stop shop for everyday essentials, fresh finds and products you'll love.</p><div class="social-links"><a href="#" aria-label="Facebook">f</a><a href="#" aria-label="Instagram">◎</a><a href="#" aria-label="YouTube">▶</a><a href="#" aria-label="Twitter">𝕏</a></div></div><div class="footer-col"><h3>Quick Links</h3><a href="index.html">Home</a><a href="products.html">Products</a><a href="products.html#categories">Categories</a><a href="about.html">About Us</a><a href="contact.html">Contact Us</a></div><div class="footer-col"><h3>Customer Service</h3><a href="contact.html">FAQs</a><a href="contact.html">Shipping Policy</a><a href="contact.html">Return Policy</a><a href="contact.html">Track Order</a><a href="contact.html">Help & Support</a></div><div class="footer-col"><h3>Newsletter</h3><p>Subscribe to get updates and special offers.</p><form class="newsletter" id="newsletterForm"><input type="email" required placeholder="Enter your email" aria-label="Newsletter email"><button type="submit" aria-label="Subscribe">→</button></form><small id="newsletterMessage"></small></div></div><div class="footer-bottom"><span>© 2026 ShopEase. All rights reserved. Student mini project.</span><span><a href="#">Terms & Conditions</a> &nbsp; | &nbsp; <a href="#">Privacy Policy</a></span></div></div></footer>`; }
document.addEventListener("click", event => {
  const add = event.target.closest("[data-add]"); if (add) { addToCart(add.dataset.add); return; }
  const details = event.target.closest("[data-details]"); if (details) { openDetails(details.dataset.details); return; }
  const qty = event.target.closest("[data-qty]"); if (qty) { changeQty(qty.dataset.qty, Number(qty.dataset.delta)); return; }
  const remove = event.target.closest("[data-remove]"); if (remove) { removeFromCart(remove.dataset.remove); return; }
  const wishlist = event.target.closest("[data-wishlist]"); if (wishlist) { wishlist.classList.toggle("active"); wishlist.textContent = wishlist.classList.contains("active") ? "♥" : "♡"; showToast(wishlist.classList.contains("active") ? "Added to wishlist" : "Removed from wishlist"); return; }
  if (event.target.closest(".modal-close")) document.getElementById("productModal")?.close();
});
document.addEventListener("DOMContentLoaded", () => {
  initFooter(); renderFeatured(); renderProducts(); updateCartCount(); renderCart();
  applyTheme(safeRead(THEME_KEY, "light"));
  document.querySelectorAll(".theme-toggle").forEach(button => button.addEventListener("click", () => { const next = document.body.classList.contains("dark") ? "light" : "dark"; localStorage.setItem(THEME_KEY, JSON.stringify(next)); applyTheme(next); }));
  document.querySelectorAll(".menu-toggle").forEach(button => button.addEventListener("click", () => document.querySelector(".main-nav")?.classList.toggle("open")));
  document.querySelectorAll("#globalSearch").forEach(input => input.addEventListener("keydown", event => { if (event.key === "Enter") { event.preventDefault(); location.href = `products.html?search=${encodeURIComponent(input.value.trim())}`; } }));
  document.querySelectorAll("[data-category]").forEach(button => button.addEventListener("click", () => { selectedCategory = button.dataset.category; renderProducts(); }));
  document.getElementById("priceRange")?.addEventListener("input", event => { maxPrice = Number(event.target.value); document.getElementById("priceValue").textContent = money(maxPrice); renderProducts(); });
  document.querySelectorAll('input[name="rating"]').forEach(input => input.addEventListener("change", () => { minRating = Number(document.querySelector('input[name="rating"]:checked').value); renderProducts(); }));
  document.getElementById("sortProducts")?.addEventListener("change", renderProducts);
  document.getElementById("clearFilters")?.addEventListener("click", () => { selectedCategory = "All"; searchTerm = ""; maxPrice = 5000; minRating = 0; document.getElementById("priceRange").value = 5000; document.getElementById("priceValue").textContent = money(5000); document.querySelector('input[name="rating"][value="0"]').checked = true; const sort = document.getElementById("sortProducts"); if (sort) sort.value = "popular"; renderProducts(); });
  document.getElementById("clearCart")?.addEventListener("click", () => { cart = []; saveCart(); showToast("Cart cleared"); });
  document.getElementById("checkoutBtn")?.addEventListener("click", () => showToast(cart.length ? "Demo checkout: no payment will be processed." : "Your cart is empty."));
  document.querySelector(".modal-close")?.addEventListener("click", () => document.getElementById("productModal")?.close());
  document.getElementById("productModal")?.addEventListener("click", event => { if (event.target.id === "productModal") event.target.close(); });
  const params = new URLSearchParams(location.search); if (params.has("search")) { searchTerm = params.get("search").toLowerCase(); const input = document.getElementById("globalSearch"); if (input) input.value = params.get("search"); renderProducts(); }
  if (params.has("category")) { selectedCategory = params.get("category"); renderProducts(); }
  document.getElementById("contactForm")?.addEventListener("submit", event => { event.preventDefault(); const form = event.currentTarget; const message = document.getElementById("formMessage"); if (!form.checkValidity()) { message.textContent = "Please complete all required fields using valid information."; message.className = "form-message error"; form.reportValidity(); return; } message.textContent = "Thanks! Your message has been validated. This demo form does not send data to a server."; message.className = "form-message success"; form.reset(); });
  document.getElementById("contactForm")?.addEventListener("reset", () => { const message = document.getElementById("formMessage"); if (message) { message.textContent = ""; message.className = "form-message"; } });
  document.getElementById("newsletterForm")?.addEventListener("submit", event => { event.preventDefault(); document.getElementById("newsletterMessage").textContent = "Thanks for subscribing (demo)!"; event.currentTarget.reset(); });
});

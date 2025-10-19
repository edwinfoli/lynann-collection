/* global document, window, fetch */
(function(){
  // Helpers
  function el(q){return document.querySelector(q)}
  function elAll(q){return document.querySelectorAll(q)}

  // Year in footer
  const siteYear = el('#siteYear');
  if(siteYear) siteYear.textContent = new Date().getFullYear();

  // Mobile nav toggle
  const navToggle = el('#navToggle');
  const siteNav = el('#siteNav');
  if(navToggle && siteNav){
    navToggle.addEventListener('click', () => {
      const open = siteNav.classList.toggle('open');
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // HERO SLIDER: small rotating background images
  const heroSlide = el('#heroSlide');
  const heroImages = [
    'https://images.unsplash.com/photo-1531997198027-5f7a1d2d4b7b?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=1200&q=80',
    'https://images.unsplash.com/photo-1520975910080-9f04a5b27fcb?auto=format&fit=crop&w=1200&q=80'
  ];
  let heroIndex = 0;
  function renderHero(){
    if(!heroSlide) return;
    heroSlide.style.backgroundImage = `url("${heroImages[heroIndex]}")`;
    heroSlide.style.backgroundSize = 'cover';
    heroSlide.style.backgroundPosition = 'center';
    heroIndex = (heroIndex + 1) % heroImages.length;
  }
  renderHero();
  setInterval(renderHero, 4500);

  // PRODUCTS: try fetch('/product.json') then fallback to embedded sample
  async function loadProducts(){
    const fallback = [
      {
        "name":"Grace Gold Bracelet",
        "description":"Handcrafted 14k gold bracelet with delicate charm details.",
        "price":"120 GHS",
        "image":"https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=600&q=80",
        "whatsapp":"https://wa.me/233531944060?text=I'm%20interested%20in%20the%20Grace%20Gold%20Bracelet",
        "category":"bracelet",
        "featured": true
      },
      {
        "name":"Luxury Hair Clip",
        "description":"Gold-plated hair clip with crystal details.",
        "price":"85 GHS",
        "image":"https://images.unsplash.com/photo-1559622214-e2d52bdcc42d?auto=format&fit=crop&w=600&q=80",
        "whatsapp":"https://wa.me/233531944060?text=I'm%20interested%20in%20the%20Luxury%20Hair%20Clip",
        "category":"hair",
        "featured": true
      },
      {
        "name":"Elegant Silver Bracelet",
        "description":"Beautiful silver bracelet with intricate design.",
        "price":"110 GHS",
        "image":"https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=600&q=80",
        "whatsapp":"https://wa.me/233531944060?text=I'm%20interested%20in%20the%20Elegant%20Silver%20Bracelet",
        "category":"bracelet",
        "featured": false
      }
    ];

    try {
      const res = await fetch('/product.json', {cache: "no-store"});
      if(!res.ok) throw new Error('Product fetch failed');
      const json = await res.json();
      return Array.isArray(json) ? json : fallback;
    } catch(e){
      console.warn('Failed to load product.json — using fallback sample.', e);
      return fallback;
    }
  }

  function createProductCard(product){
    const wrapper = document.createElement('div');
    wrapper.className = 'product-card';
    wrapper.innerHTML = `
      <img src="${product.image}" alt="${escapeHtml(product.name)}">
      <h3>${escapeHtml(product.name)}</h3>
      <div class="price">${escapeHtml(product.price)}</div>
      <p>${escapeHtml(product.description)}</p>
      <a class="btn-buy" href="${product.whatsapp}" target="_blank" rel="noopener">Buy on WhatsApp</a>
    `;
    return wrapper;
  }

  function escapeHtml(s){
    return (s || '').toString()
      .replaceAll('&','&amp;')
      .replaceAll('<','&lt;')
      .replaceAll('>','&gt;')
      .replaceAll('"','&quot;')
      .replaceAll("'",'&#39;');
  }

  async function initFeatured(){
    const products = await loadProducts();
    const featured = products.filter(p => p.featured);
    const grid = el('#featuredGrid');
    if(!grid) return;
    grid.innerHTML = '';
    if(!featured.length){
      grid.innerHTML = `<p class="muted">No featured products at the moment.</p>`;
      return;
    }
    featured.forEach(p => grid.appendChild(createProductCard(p)));
  }

  // Kick off
  document.addEventListener('DOMContentLoaded', initFeatured);
})();
// ========== PRODUCT CATALOGUE LOADER ==========
document.addEventListener("DOMContentLoaded", () => {
  const grid = document.getElementById("catalogueGrid");
  if (grid) {
    fetch("product.json")
      .then(res => res.json())
      .then(products => {
        grid.innerHTML = products
          .map(
            p => `
            <div class="product-card">
              <img src="${p.image}" alt="${p.name}">
              <h3>${p.name}</h3>
              <p class="price">${p.price}</p>
              <p class="desc">${p.description}</p>
              <button class="btn">Add to Cart</button>
            </div>`
          )
          .join("");
      })
      .catch(err => {
        console.error("Error loading products:", err);
        grid.innerHTML = "<p>Unable to load catalogue at the moment.</p>";
      });
  }
});

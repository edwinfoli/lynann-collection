// js/php-backend.js - Fixed PHP backend integration

class PHPBackend {
    constructor() {
        this.apiBase = 'api/products.php';
        this.products = [];
    }

    async fetchProducts(featured = false) {
        try {
            const url = featured ? `${this.apiBase}?featured=true` : this.apiBase;
            console.log('📦 Fetching products from:', url);
            
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const products = await response.json();
            console.log('✅ Products fetched successfully:', products);
            this.products = products;
            return products;
        } catch (error) {
            console.error('❌ Error fetching products:', error);
            // Return fallback products for testing
            return this.getFallbackProducts(featured);
        }
    }

    async createProduct(productData) {
        try {
            const response = await fetch(this.apiBase, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'create',
                    ...productData
                })
            });
            return await response.json();
        } catch (error) {
            console.error('Error creating product:', error);
            return { error: 'Failed to create product' };
        }
    }

    async updateProduct(id, productData) {
        try {
            const response = await fetch(this.apiBase, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update',
                    id: id,
                    ...productData
                })
            });
            return await response.json();
        } catch (error) {
            console.error('Error updating product:', error);
            return { error: 'Failed to update product' };
        }
    }

    async deleteProduct(id) {
        try {
            const response = await fetch(this.apiBase, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'delete',
                    id: id
                })
            });
            return await response.json();
        } catch (error) {
            console.error('Error deleting product:', error);
            return { error: 'Failed to delete product' };
        }
    }

    getFallbackProducts(featured = false) {
        console.log('🔄 Using fallback products');
        const products = [
            {
                "id": 1,
                "name": "Gold Embrace Necklace",
                "description": "A timeless gold-plated necklace that adds grace to any outfit.",
                "price": "GH₵ 250",
                "image": "https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                "category": "necklace",
                "featured": true,
                "whatsapp_link": "https://wa.me/233531944060?text=I'm interested in the Gold Embrace Necklace",
                "created_at": "2024-01-01 00:00:00",
                "updated_at": "2024-01-01 00:00:00"
            },
            {
                "id": 2,
                "name": "Pearl Radiance Earrings",
                "description": "Elegant pearl earrings for a confident, feminine look.",
                "price": "GH₵ 180", 
                "image": "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                "category": "earrings",
                "featured": true,
                "whatsapp_link": "https://wa.me/233531944060?text=I'm interested in the Pearl Radiance Earrings",
                "created_at": "2024-01-01 00:00:00",
                "updated_at": "2024-01-01 00:00:00"
            },
            {
                "id": 3,
                "name": "Blush Charm Bracelet",
                "description": "Delicate bracelet handcrafted with blush stones and golden charm.",
                "price": "GH₵ 200",
                "image": "https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                "category": "bracelet",
                "featured": false,
                "whatsapp_link": "https://wa.me/233531944060?text=I'm interested in the Blush Charm Bracelet",
                "created_at": "2024-01-01 00:00:00",
                "updated_at": "2024-01-01 00:00:00"
            },
            {
                "id": 4,
                "name": "Signature Hairpiece",
                "description": "Our signature hair accessory — perfect for formal occasions.",
                "price": "GH₵ 150",
                "image": "https://images.unsplash.com/photo-1559622214-e2d52bdcc42d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                "category": "hair",
                "featured": true,
                "whatsapp_link": "https://wa.me/233531944060?text=I'm interested in the Signature Hairpiece",
                "created_at": "2024-01-01 00:00:00",
                "updated_at": "2024-01-01 00:00:00"
            }
        ];
        
        return featured ? products.filter(p => p.featured) : products;
    }
}

// Product display functions
function createProductCard(product) {
    const card = document.createElement('div');
    card.className = 'product-card';
    card.innerHTML = `
        <img src="${product.image}" alt="${product.name}" 
             onerror="this.src='https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'">
        <h3>${product.name}</h3>
        <div class="price">${product.price}</div>
        <p>${product.description}</p>
        <a class="btn-buy" href="${product.whatsapp_link}" target="_blank" rel="noopener">
            Buy on WhatsApp
        </a>
    `;
    return card;
}

function displayProducts(products, containerId) {
    const container = document.getElementById(containerId);
    if (!container) {
        console.error('❌ Container not found:', containerId);
        return;
    }

    console.log('🖼️ Displaying', products.length, 'products in', containerId);

    if (!products || products.length === 0) {
        container.innerHTML = `
            <div class="no-products" style="text-align: center; padding: 3rem; color: #666;">
                <h3>No products found</h3>
                <p>Check back later for new arrivals</p>
            </div>
        `;
        return;
    }

    container.innerHTML = '';
    products.forEach(product => {
        container.appendChild(createProductCard(product));
    });
}

// Initialize frontend
async function initializeFrontend() {
    console.log('🚀 Initializing Lyn_Ann Collection with PHP backend...');
    const backend = new PHPBackend();

    // Initialize featured products on homepage
    if (document.getElementById('featuredGrid')) {
        console.log('🌟 Loading featured products for homepage...');
        const featuredProducts = await backend.fetchProducts(true);
        displayProducts(featuredProducts, 'featuredGrid');
    }

    // Initialize catalogue page
    if (document.getElementById('catalogueGrid')) {
        console.log('📚 Loading all products for catalogue...');
        const allProducts = await backend.fetchProducts();
        displayProducts(allProducts, 'catalogueGrid');
    }
}

// Initialize when DOM loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('📄 DOM loaded, initializing frontend...');
    initializeFrontend();
});

// Make backend available globally
window.phpBackend = new PHPBackend();
window.displayProducts = displayProducts;
window.createProductCard = createProductCard;
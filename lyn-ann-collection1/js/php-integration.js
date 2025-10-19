// Just add this to your existing script.js file or include separately

class PHPBackend {
    async fetchProducts(featured = false) {
        try {
            const url = featured ? 'api/products.php?featured=true' : 'api/products.php';
            const response = await fetch(url);
            return await response.json();
        } catch (error) {
            console.log('Using fallback products');
            return this.getFallbackProducts(featured);
        }
    }

    getFallbackProducts(featured = false) {
        const products = [
            {
                "id": 1,
                "name": "Gold Embrace Necklace",
                "price": "GH₵ 250",
                "image": "images/uploads/product1.jpg",
                "description": "A timeless gold-plated necklace that adds grace to any outfit.",
                "whatsapp_link": "https://wa.me/233531944060?text=I'm interested in the Gold Embrace Necklace",
                "category": "necklace",
                "featured": 1
            },
            {
                "id": 2,
                "name": "Pearl Radiance Earrings", 
                "price": "GH₵ 180",
                "image": "images/uploads/product2.jpg",
                "description": "Elegant pearl earrings for a confident, feminine look.",
                "whatsapp_link": "https://wa.me/233531944060?text=I'm interested in the Pearl Radiance Earrings",
                "category": "earrings",
                "featured": 1
            }
        ];
        return featured ? products.filter(p => p.featured) : products;
    }
}

// Auto-initialize when page loads
document.addEventListener('DOMContentLoaded', async function() {
    const backend = new PHPBackend();
    
    // Load featured products on homepage
    if (document.getElementById('featuredGrid')) {
        const products = await backend.fetchProducts(true);
        // Your existing product display code here
    }
    
    // Load all products on catalogue page  
    if (document.getElementById('catalogueGrid')) {
        const products = await backend.fetchProducts();
        // Your existing product display code here
    }
});
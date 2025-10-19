// js/admin-php.js - Admin functionality for PHP backend with image upload

document.addEventListener('DOMContentLoaded', function() {
    // Check if user is logged in
    if (localStorage.getItem('adminLoggedIn') !== 'true') {
        window.location.href = 'admin-login.html';
        return;
    }

    const backend = new PHPBackend();
    let products = [];
    let currentEditingId = null;

    // Load products
    async function loadProducts() {
        try {
            products = await backend.fetchProducts();
            renderProductsTable();
            updateStats();
            console.log('✅ Admin: Loaded', products.length, 'products');
        } catch (error) {
            console.error('Admin: Error loading products', error);
        }
    }

    // Render products table
    function renderProductsTable() {
        const tbody = document.getElementById('productsTableBody');
        if (!tbody) return;

        if (products.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">No products found</td></tr>';
            return;
        }

        tbody.innerHTML = products.map(product => `
            <tr>
                <td>
                    <img src="${product.image}" alt="${product.name}" 
                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"
                         onerror="this.src='https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80'">
                </td>
                <td><strong>${product.name}</strong></td>
                <td><span class="category-tag">${product.category}</span></td>
                <td><strong>${product.price}</strong></td>
                <td>
                    <span class="featured-badge ${product.featured ? 'active' : ''}">
                        ${product.featured ? '★ Featured' : '☆ Standard'}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-action btn-edit" onclick="editProduct(${product.id})">Edit</button>
                        <button class="btn-action btn-featured" onclick="toggleFeatured(${product.id})">
                            ${product.featured ? 'Unfeature' : 'Feature'}
                        </button>
                        <button class="btn-action btn-delete" onclick="deleteProduct(${product.id})">Delete</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    // Update statistics
    function updateStats() {
        const totalEl = document.getElementById('totalProducts');
        const featuredEl = document.getElementById('featuredProducts');
        const categoriesEl = document.getElementById('totalCategories');
        
        if (totalEl) totalEl.textContent = products.length;
        if (featuredEl) featuredEl.textContent = products.filter(p => p.featured).length;
        if (categoriesEl) {
            const categories = [...new Set(products.map(p => p.category))];
            categoriesEl.textContent = categories.length;
        }
    }

    // Image upload function
    async function uploadImage(file) {
        const formData = new FormData();
        formData.append('image', file);

        try {
            const response = await fetch('api/upload-image.php', {
                method: 'POST',
                body: formData
            });
            return await response.json();
        } catch (error) {
            console.error('Image upload error:', error);
            return { success: false, message: 'Upload failed' };
        }
    }

    // Open product modal
    function openProductModal(product = null) {
        const modal = document.getElementById('productModal');
        const title = document.getElementById('modalTitle');
        
        if (product) {
            title.textContent = 'Edit Product';
            currentEditingId = product.id;
            fillForm(product);
        } else {
            title.textContent = 'Add New Product';
            currentEditingId = null;
            clearForm();
        }
        
        modal.style.display = 'block';
    }

    // Fill form with product data
    function fillForm(product) {
        document.getElementById('productName').value = product.name;
        document.getElementById('productDescription').value = product.description;
        document.getElementById('productPrice').value = product.price;
        document.getElementById('productCategory').value = product.category;
        document.getElementById('productFeatured').checked = product.featured;
        
        // Store current image for updates
        const imageInput = document.getElementById('productImage');
        imageInput.dataset.currentImage = product.image;
        imageInput.required = false; // Not required when editing
        
        // Show current image preview
        if (product.image) {
            document.getElementById('previewImg').src = product.image;
            document.getElementById('imagePreview').style.display = 'block';
        }
    }

    // Clear form
    function clearForm() {
        document.getElementById('productForm').reset();
        document.getElementById('imagePreview').style.display = 'none';
        document.getElementById('productImage').required = true;
        delete document.getElementById('productImage').dataset.currentImage;
    }

    // Close modal
    function closeModal() {
        document.getElementById('productModal').style.display = 'none';
        currentEditingId = null;
    }

    // Save product
    async function saveProduct(event) {
        event.preventDefault();
        
        const name = document.getElementById('productName').value.trim();
        const description = document.getElementById('productDescription').value.trim();
        const price = document.getElementById('productPrice').value.trim();
        const category = document.getElementById('productCategory').value;
        const featured = document.getElementById('productFeatured').checked;
        const imageFile = document.getElementById('productImage').files[0];
        const currentImage = document.getElementById('productImage').dataset.currentImage;

        // Validation
        if (!name || !description || !price) {
            alert('Please fill in all required fields');
            return;
        }

        let imagePath = currentImage || '';

        // If there's a new image file, upload it
        if (imageFile) {
            const uploadResult = await uploadImage(imageFile);
            if (!uploadResult.success) {
                alert('Error uploading image: ' + uploadResult.message);
                return;
            }
            imagePath = uploadResult.filePath;
        } else if (!currentImage) {
            // If no image and no current image, require image
            alert('Please select an image for the product');
            return;
        }

        const productData = {
            name: name,
            description: description,
            price: price,
            image: imagePath,
            category: category,
            featured: featured,
            whatsapp_link: `https://wa.me/233531944060?text=I'm interested in the ${encodeURIComponent(name)}`
        };

        try {
            if (currentEditingId) {
                // Update existing product
                const result = await backend.updateProduct(currentEditingId, productData);
                if (result.success) {
                    alert('Product updated successfully!');
                } else {
                    alert('Error updating product: ' + (result.error || 'Unknown error'));
                }
            } else {
                // Add new product
                const result = await backend.createProduct(productData);
                if (result.success) {
                    alert('Product created successfully!');
                } else {
                    alert('Error creating product: ' + (result.error || 'Unknown error'));
                }
            }
            
            await loadProducts();
            closeModal();
        } catch (error) {
            alert('Error saving product: ' + error.message);
        }
    }

    // Global functions for onclick handlers
    window.editProduct = function(id) {
        const product = products.find(p => p.id === id);
        if (product) {
            openProductModal(product);
        }
    };

    window.deleteProduct = async function(id) {
        if (confirm('Are you sure you want to delete this product?')) {
            try {
                const result = await backend.deleteProduct(id);
                if (result.success) {
                    alert('Product deleted successfully!');
                    await loadProducts();
                } else {
                    alert('Error deleting product: ' + (result.error || 'Unknown error'));
                }
            } catch (error) {
                alert('Error deleting product: ' + error.message);
            }
        }
    };

    window.toggleFeatured = async function(id) {
        const product = products.find(p => p.id === id);
        if (product) {
            try {
                const result = await backend.updateProduct(id, {
                    ...product,
                    featured: !product.featured
                });
                if (result.success) {
                    await loadProducts();
                } else {
                    alert('Error updating product: ' + (result.error || 'Unknown error'));
                }
            } catch (error) {
                alert('Error updating product: ' + error.message);
            }
        }
    };

    // Event listeners
    document.getElementById('addProductBtn').addEventListener('click', () => openProductModal());
    document.getElementById('productForm').addEventListener('submit', saveProduct);
    document.querySelector('.modal-close').addEventListener('click', closeModal);
    document.querySelector('.modal-cancel').addEventListener('click', closeModal);
    document.querySelector('.btn-logout').addEventListener('click', () => {
        if (confirm('Are you sure you want to logout?')) {
            localStorage.removeItem('adminLoggedIn');
            window.location.href = 'admin-login.html';
        }
    });

    // Image preview functionality
    document.getElementById('productImage').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            // If no file selected but we have a current image, keep showing it
            const currentImage = this.dataset.currentImage;
            if (!currentImage) {
                preview.style.display = 'none';
            }
        }
    });

    // Close modal on outside click
    document.getElementById('productModal').addEventListener('click', (e) => {
        if (e.target.id === 'productModal') closeModal();
    });

    // Initialize
    loadProducts();
});
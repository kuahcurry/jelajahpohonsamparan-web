// Main JavaScript file for Samparan Village Digital Map
// This file handles page initialization and general functionality

document.addEventListener('DOMContentLoaded', function() {
    // Initialize the application
    initApplication();
});

// Initialize the entire application
function initApplication() {
    // Load village information
    loadVillageInfo();
    
    // Initialize maps
    setTimeout(() => {
        initMap();
        initMiniMap();
    }, 100);
    
    // Load dynamic content
    loadFacilities();
    loadGallery();
    
    // Initialize scroll animations
    initScrollAnimations();
    
    // Initialize search functionality
    initSearch();
    
    // Initialize smooth scrolling for navigation
    initSmoothScrolling();
}

// Load village information into the page
function loadVillageInfo() {
    // Update basic information
    document.getElementById('population').textContent = villageInfo.population;
    document.getElementById('households').textContent = villageInfo.households;
    document.getElementById('area').textContent = villageInfo.area;
    
    // Update contact information
    document.getElementById('headName').textContent = villageInfo.headName;
    document.getElementById('phoneNumber').textContent = villageInfo.phoneNumber;
    document.getElementById('emailAddress').textContent = villageInfo.email;
}

// Load facilities into the facilities section
function loadFacilities() {
    const facilitiesGrid = document.getElementById('facilitiesGrid');
    
    facilities.forEach(facility => {
        const facilityCard = createFacilityCard(facility);
        facilitiesGrid.appendChild(facilityCard);
    });
}

// Create facility card element
function createFacilityCard(facility) {
    const col = document.createElement('div');
    col.className = 'col-lg-4 col-md-6 mb-4';
    
    col.innerHTML = `
        <div class="facility-card animate-on-scroll">
            <div class="facility-icon">
                <i class="${facility.icon}" style="color: ${facility.color}"></i>
            </div>
            <h5 class="mb-3">${facility.title}</h5>
            <p class="text-muted">${facility.description}</p>
        </div>
    `;
    
    return col;
}

// Load gallery into the gallery section
function loadGallery() {
    const galleryGrid = document.getElementById('galleryGrid');
    
    gallery.forEach(item => {
        const galleryItem = createGalleryItem(item);
        galleryGrid.appendChild(galleryItem);
    });
}

// Create gallery item element
function createGalleryItem(item) {
    const col = document.createElement('div');
    col.className = 'col-lg-4 col-md-6 mb-4';
    
    col.innerHTML = `
        <div class="gallery-item animate-on-scroll" onclick="openGalleryModal(${item.id})">
            <img src="${item.image}" alt="${item.title}" 
                 onerror="this.src='https://via.placeholder.com/400x300?text=${encodeURIComponent(item.title)}'">
            <div class="gallery-overlay">
                <div class="gallery-content p-3">
                    <h6 class="text-white mb-1">${item.title}</h6>
                    <p class="text-white-50 mb-0 small">${item.description}</p>
                </div>
            </div>
        </div>
    `;
    
    return col;
}

// Open gallery modal
function openGalleryModal(itemId) {
    const item = gallery.find(g => g.id === itemId);
    if (!item) return;
    
    const modalHTML = `
        <div class="modal fade" id="galleryModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${item.title}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="${item.image}" class="img-fluid rounded mb-3" alt="${item.title}"
                             onerror="this.src='https://via.placeholder.com/800x600?text=${encodeURIComponent(item.title)}'">
                        <p class="text-muted">${item.description}</p>
                        <span class="badge bg-primary">${item.category}</span>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing modal if any
    const existingModal = document.getElementById('galleryModal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Add modal to body
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
    modal.show();
}

// Initialize scroll animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    
    // Observe all elements with animate-on-scroll class
    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
}

// Initialize search functionality
function initSearch() {
    // Add search bar to navigation
    const searchHTML = `
        <div class="d-flex ms-3">
            <input type="text" id="searchInput" class="form-control form-control-sm me-2" 
                   placeholder="Cari lokasi..." style="width: 200px;">
            <button class="btn btn-outline-light btn-sm" onclick="performSearch()">
                <i class="fas fa-search"></i>
            </button>
        </div>
    `;
    
    const navbar = document.querySelector('.navbar-nav');
    if (navbar) {
        navbar.insertAdjacentHTML('afterend', searchHTML);
    }
    
    // Add enter key listener
    document.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && e.target.id === 'searchInput') {
            performSearch();
        }
    });
}

// Perform search
function performSearch() {
    const query = document.getElementById('searchInput').value;
    if (query.trim()) {
        const results = searchLocation(query);
        showSearchResults(results);
        
        // Scroll to map section
        document.getElementById('map').scrollIntoView({ behavior: 'smooth' });
    }
}

// Show search results
function showSearchResults(results) {
    if (results.length === 0) {
        alert('Lokasi tidak ditemukan');
        return;
    }
    
    // Create results popup
    const resultsHTML = results.map(poi => `
        <div class="d-flex align-items-center p-2 border-bottom">
            <i class="fas fa-${mapLayers[poi.type].icon} me-2 text-primary"></i>
            <div>
                <strong>${poi.name}</strong><br>
                <small class="text-muted">${poi.description}</small>
            </div>
        </div>
    `).join('');
    
    // Show results in a toast or modal
    showToast(`Ditemukan ${results.length} lokasi`, resultsHTML);
}

// Show toast notification
function showToast(title, message) {
    const toastHTML = `
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div class="toast" id="searchToast" role="alert">
                <div class="toast-header">
                    <i class="fas fa-search text-primary me-2"></i>
                    <strong class="me-auto">${title}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        </div>
    `;
    
    // Remove existing toast
    const existingToast = document.getElementById('searchToast');
    if (existingToast) {
        existingToast.closest('.toast-container').remove();
    }
    
    // Add toast to body
    document.body.insertAdjacentHTML('beforeend', toastHTML);
    
    // Show toast
    const toast = new bootstrap.Toast(document.getElementById('searchToast'));
    toast.show();
}

// Initialize smooth scrolling
function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Update active navigation link based on scroll position
function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    
    let current = '';
    
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (window.pageYOffset >= sectionTop - 100) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) {
            link.classList.add('active');
        }
    });
}

// Add scroll listener for navigation
window.addEventListener('scroll', updateActiveNavLink);

// Loading animation for data
function showLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = '<div class="loading"></div>';
    }
}

// Hide loading animation
function hideLoading(elementId, content) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = content;
    }
}

// Error handling for images
document.addEventListener('error', function(e) {
    if (e.target.tagName === 'IMG') {
        e.target.src = 'https://via.placeholder.com/400x300?text=Gambar+Tidak+Tersedia';
    }
}, true);

// Export functions for global use
window.openGalleryModal = openGalleryModal;
window.performSearch = performSearch;

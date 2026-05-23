import axios from 'axios';

const API = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

const searchInput = document.getElementById('searchInput');
const searchBtn = document.getElementById('searchBtn');
const treesGrid = document.getElementById('treesGrid');
const pagination = document.getElementById('pagination');
const loadingState = document.getElementById('loadingState');
const emptyState = document.getElementById('emptyState');
const resultsInfo = document.getElementById('resultsInfo');
const totalTreesElement = document.getElementById('totalTrees');

let page = 1;
let q = '';
let totalTrees = 0;

function showLoading() {
  loadingState.classList.remove('hidden');
  treesGrid.classList.add('hidden');
  emptyState.classList.add('hidden');
}

function hideLoading() {
  loadingState.classList.add('hidden');
}

function showEmptyState() {
  emptyState.classList.remove('hidden');
  treesGrid.classList.add('hidden');
}

function showTrees() {
  treesGrid.classList.remove('hidden');
  emptyState.classList.add('hidden');
}

function truncateText(text, maxLength = 100) {
  if (!text) return '';
  return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
}

function getFamilyIcon(famili) {
  const family = famili?.toLowerCase() || '';
  if (family.includes('anacard')) return '🥭'; // Mangga family
  if (family.includes('morac')) return '🌳'; // Nangka family  
  if (family.includes('areca')) return '🥥'; // Kelapa family
  if (family.includes('caric')) return '🍈'; // Pepaya family
  return '🌿'; // Default
}

function renderTrees(items) {
  if (items.length === 0) {
    showEmptyState();
    return;
  }

  showTrees();
  treesGrid.innerHTML = items.map(t => `
    <a href="/tree/${t.slug}" class="group block bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-xl hover:border-green-200 transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
      <!-- Tree Card Header -->
      <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-4 border-b border-gray-100">
        <div class="flex items-center justify-between">
          <div class="text-2xl">${getFamilyIcon(t.famili)}</div>
          <div class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-medium">
            ${t.famili || 'Unknown Family'}
          </div>
        </div>
      </div>
      
      <!-- Tree Card Content -->
      <div class="p-6">
        <h3 class="font-bold text-lg text-gray-900 mb-2 group-hover:text-green-600 transition-colors">
          ${t.nama_lokal}
        </h3>
        
        <p class="text-sm text-gray-600 mb-3 italic font-medium">
          ${t.nama_ilmiah || 'Nama ilmiah tidak tersedia'}
        </p>
        
        <p class="text-sm text-gray-500 mb-4 leading-relaxed">
          ${truncateText(t.deskripsi)}
        </p>
        
        <!-- Tree Card Footer -->
        <div class="flex items-center justify-between">
          <div class="flex items-center text-green-600 text-sm font-medium">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Lihat Detail
          </div>
          
          ${t.qr_code ? `
            <div class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-medium">
              <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM12 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
              </svg>
              QR
            </div>
          ` : ''}
        </div>
      </div>
    </a>
  `).join('');
}

function renderPager(meta) {
  const { currentPage, totalPages, totalItems } = meta;
  
  // Update results info
  const startItem = ((currentPage - 1) * 10) + 1;
  const endItem = Math.min(currentPage * 10, totalItems);
  resultsInfo.textContent = `Menampilkan ${startItem}-${endItem} dari ${totalItems} pohon`;
  
  if (totalPages <= 1) {
    pagination.innerHTML = '';
    return;
  }

  const makeBtn = (label, p, disabled = false, isActive = false) => {
    const baseClasses = "px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200";
    const disabledClasses = "bg-gray-100 text-gray-400 cursor-not-allowed";
    const activeClasses = "bg-green-600 text-white";
    const normalClasses = "bg-white text-gray-700 border border-gray-300 hover:bg-green-50 hover:text-green-600";
    
    const classes = disabled ? disabledClasses : 
                   isActive ? activeClasses : normalClasses;
    
    return `<button data-p="${p}" class="${baseClasses} ${classes}" ${disabled ? 'disabled' : ''}>${label}</button>`;
  };

  let paginationHTML = '';
  
  // Previous button
  paginationHTML += makeBtn(
    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>', 
    currentPage - 1, 
    currentPage <= 1
  );
  
  // First page
  if (currentPage > 3) {
    paginationHTML += makeBtn('1', 1);
    if (currentPage > 4) {
      paginationHTML += '<span class="px-2 py-2 text-gray-500">...</span>';
    }
  }
  
  // Pages around current page
  for (let i = Math.max(1, currentPage - 2); i <= Math.min(totalPages, currentPage + 2); i++) {
    paginationHTML += makeBtn(i.toString(), i, false, i === currentPage);
  }
  
  // Last page
  if (currentPage < totalPages - 2) {
    if (currentPage < totalPages - 3) {
      paginationHTML += '<span class="px-2 py-2 text-gray-500">...</span>';
    }
    paginationHTML += makeBtn(totalPages.toString(), totalPages);
  }
  
  // Next button
  paginationHTML += makeBtn(
    '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>', 
    currentPage + 1, 
    currentPage >= totalPages
  );

  pagination.innerHTML = `<div class="flex items-center gap-2">${paginationHTML}</div>`;
  
  // Add event listeners
  pagination.querySelectorAll('button[data-p]').forEach(btn => {
    btn.addEventListener('click', () => {
      const p = Number(btn.dataset.p);
      if (p >= 1 && p <= totalPages) {
        page = p;
        load();
        // Smooth scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    });
  });
}

async function load() {
  try {
    showLoading();
    const res = await axios.get(`${API}/trees`, { 
      params: { page, search: q, limit: 12 } 
    });
    
    const { data, pagination: meta } = res.data;
    totalTrees = meta.totalItems;
    
    // Update total trees in stats
    if (totalTreesElement) {
      totalTreesElement.textContent = totalTrees.toLocaleString();
    }
    
    hideLoading();
    renderTrees(data);
    renderPager(meta);
    
  } catch (error) {
    hideLoading();
    console.error('Error loading trees:', error);
    
    // Show error state
    treesGrid.innerHTML = `
      <div class="col-span-full text-center py-12">
        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
          <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Terjadi kesalahan</h3>
        <p class="text-gray-500 mb-4">Gagal memuat data pohon. Silakan coba lagi.</p>
        <button onclick="load()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
          Coba Lagi
        </button>
      </div>
    `;
    showTrees();
  }
}

// Enhanced search functionality
function performSearch() {
  q = searchInput.value.trim();
  page = 1;
  load();
}

// Event listeners
searchBtn.addEventListener('click', performSearch);
searchInput.addEventListener('keydown', (e) => {
  if (e.key === 'Enter') {
    e.preventDefault();
    performSearch();
  }
});

// Enhanced search input with debouncing
let searchTimeout;
searchInput.addEventListener('input', () => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    if (searchInput.value.length >= 3 || searchInput.value.length === 0) {
      performSearch();
    }
  }, 500);
});

// Initial load
load();

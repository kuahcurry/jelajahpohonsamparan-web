import axios from 'axios';
const API = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

// Global state
let currentTrees = [];
let selectedTrees = new Set();
let isLoading = false;

// Check authentication on page load
const token = localStorage.getItem('token');
if (!token) {
  window.location.href = '/admin';
}

// Axios interceptor for authentication
axios.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) config.headers['Authorization'] = `Bearer ${token}`;
  return config;
});

// Handle authentication errors
axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('token');
      window.location.href = '/admin';
    }
    return Promise.reject(error);
  }
);

// DOM Elements
const adminTrees = document.getElementById('adminTrees');
const treesLoading = document.getElementById('treesLoading');
const totalTreesCount = document.getElementById('totalTreesCount');
const adminName = document.getElementById('adminName');
const logoutButton = document.getElementById('logoutButton');
const addTreeButton = document.getElementById('addTreeButton');
const importForm = document.getElementById('importForm');
const importFile = document.getElementById('importFile');
const importResult = document.getElementById('importResult');
const btnGenerateQR = document.getElementById('btnGenerateQR');
const btnDownloadQR = document.getElementById('btnDownloadQR');
const btnFindDuplicates = document.getElementById('btnFindDuplicates');
const btnViewLogs = document.getElementById('btnViewLogs');
const refreshTrees = document.getElementById('refreshTrees');
const searchTrees = document.getElementById('searchTrees');
const fileInfo = document.getElementById('fileInfo');
const fileName = document.getElementById('fileName');
const importButton = document.getElementById('importButton');
const importButtonText = document.getElementById('importButtonText');

// Initialize admin data
function initializeAdminData() {
  const adminData = JSON.parse(localStorage.getItem('adminData') || '{}');
  if (adminData.full_name || adminData.username) {
    adminName.textContent = adminData.full_name || adminData.username;
  }
}

// Logout functionality
logoutButton.addEventListener('click', () => {
  if (confirm('Apakah Anda yakin ingin logout?')) {
    localStorage.removeItem('token');
    localStorage.removeItem('adminData');
    showNotification('Logout berhasil', 'success');
    setTimeout(() => {
      window.location.href = '/admin';
    }, 1000);
  }
});

// Utility Functions
function showLoading() {
  isLoading = true;
  treesLoading.classList.remove('hidden');
  adminTrees.classList.add('hidden');
}

function hideLoading() {
  isLoading = false;
  treesLoading.classList.add('hidden');
  adminTrees.classList.remove('hidden');
}

function showNotification(message, type = 'success') {
  const notification = document.createElement('div');
  notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 transition-all duration-300 ${
    type === 'success' ? 'bg-green-600 text-white' : 
    type === 'error' ? 'bg-red-600 text-white' : 
    'bg-blue-600 text-white'
  }`;
  notification.innerHTML = `
    <div class="flex items-center">
      <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
        ${type === 'success' ? 
          '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>' :
          '<path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>'
        }
      </svg>
      <span>${message}</span>
    </div>
  `;
  document.body.appendChild(notification);
  
  setTimeout(() => {
    notification.remove();
  }, 5000);
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString('id-ID', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

// Load Trees Function
async function loadTrees() {
  if (isLoading) return;
  
  try {
    showLoading();
    const response = await axios.get(`${API}/trees`, { 
      params: { page: 1, limit: 100 } 
    });
    
    const { data } = response.data;
    currentTrees = data;
    totalTreesCount.textContent = data.length;
    
    renderTrees(data);
    
  } catch (error) {
    console.error('Error loading trees:', error);
    showNotification('Gagal memuat data pohon', 'error');
    adminTrees.innerHTML = `
      <div class="col-span-full text-center py-12">
        <div class="text-red-600 text-lg font-medium">Gagal memuat data pohon</div>
        <button onclick="loadTrees()" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
          Coba Lagi
        </button>
      </div>
    `;
  } finally {
    hideLoading();
  }
}

// Render Trees Function
function renderTrees(trees) {
  if (trees.length === 0) {
    adminTrees.innerHTML = `
      <div class="col-span-full text-center py-12">
        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada data pohon</h3>
        <p class="text-gray-600">Upload file untuk menambah data pohon</p>
      </div>
    `;
    return;
  }

  adminTrees.innerHTML = trees.map(tree => `
    <div class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-shadow duration-200 ${selectedTrees.has(tree.id) ? 'ring-2 ring-green-500 bg-green-50' : ''}">
      <div class="flex items-start justify-between mb-4">
        <div class="flex items-start space-x-3">
          <input 
            type="checkbox" 
            id="tree-${tree.id}"
            ${selectedTrees.has(tree.id) ? 'checked' : ''}
            onchange="toggleTreeSelection(${tree.id})"
            class="mt-1 h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
          />
          <div class="flex-1 min-w-0">
            <h3 class="text-lg font-semibold text-gray-900 truncate">${tree.nama_lokal}</h3>
            <p class="text-sm text-gray-600 italic truncate">${tree.nama_ilmiah || 'Nama ilmiah tidak tersedia'}</p>
          </div>
        </div>
        
        <div class="flex items-center space-x-2 ml-4">
          ${tree.qr_code ? `
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
              <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM12 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
              </svg>
              QR
            </span>
          ` : `
            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
              No QR
            </span>
          `}
        </div>
      </div>
      
      <div class="space-y-2 mb-4">
        ${tree.famili ? `
          <div class="flex items-center text-sm text-gray-600">
            <svg class="w-4 h-4 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
              <path d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
            </svg>
            Famili: ${tree.famili}
          </div>
        ` : ''}
        
        ${tree.asal ? `
          <div class="flex items-center text-sm text-gray-600">
            <svg class="w-4 h-4 mr-2 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
            </svg>
            Asal: ${tree.asal}
          </div>
        ` : ''}
      </div>
      
      <div class="flex items-center justify-between pt-4 border-t border-gray-100">
        <div class="flex space-x-2">
          <button 
            onclick="viewTreeDetail(${tree.id})" 
            class="text-blue-600 hover:text-blue-800 text-sm font-medium transition-colors"
          >
            Lihat Detail
          </button>
          <button 
            onclick="editTree(${tree.id})" 
            class="text-green-600 hover:text-green-800 text-sm font-medium transition-colors"
          >
            Edit
          </button>
        </div>
        
        <button 
          onclick="deleteTree(${tree.id})" 
          class="text-red-600 hover:text-red-800 text-sm font-medium transition-colors"
        >
          Hapus
        </button>
      </div>
    </div>
  `).join('');
}

// Tree Selection Functions
window.toggleTreeSelection = function(treeId) {
  if (selectedTrees.has(treeId)) {
    selectedTrees.delete(treeId);
  } else {
    selectedTrees.add(treeId);
  }
  updateSelectionUI();
};

window.selectAllTrees = function() {
  currentTrees.forEach(tree => selectedTrees.add(tree.id));
  renderTrees(currentTrees);
  updateSelectionUI();
};

window.deselectAllTrees = function() {
  selectedTrees.clear();
  renderTrees(currentTrees);
  updateSelectionUI();
};

function updateSelectionUI() {
  const selectedCount = selectedTrees.size;
  const selectedInfo = document.getElementById('selectedInfo');
  if (selectedCount > 0) {
    selectedInfo.textContent = `${selectedCount} pohon dipilih`;
    selectedInfo.classList.remove('hidden');
  } else {
    selectedInfo.classList.add('hidden');
  }
}

// Tree Management Functions
window.viewTree = function(id) {
  window.open(`/trees/${id}`, '_blank');
};

window.viewTreeDetail = async function(id) {
  try {
    const response = await axios.get(`${API}/trees/${id}`);
    const tree = response.data.data;
    
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4';
    modal.innerHTML = `
      <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
          <h3 class="text-xl font-semibold text-gray-900">Detail Pohon: ${tree.nama_lokal}</h3>
          <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[70vh]">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Basic Info -->
            <div class="space-y-6">
              <div class="bg-green-50 rounded-xl p-6">
                <h4 class="text-lg font-semibold text-green-900 mb-4">Informasi Dasar</h4>
                <div class="space-y-3">
                  <div>
                    <label class="text-sm font-medium text-gray-600">Nama Lokal</label>
                    <p class="text-gray-900 font-medium">${tree.nama_lokal}</p>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-600">Nama Ilmiah</label>
                    <p class="text-gray-900 italic">${tree.nama_ilmiah || '-'}</p>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-600">Famili</label>
                    <p class="text-gray-900">${tree.famili || '-'}</p>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-600">Asal</label>
                    <p class="text-gray-900">${tree.asal || '-'}</p>
                  </div>
                </div>
              </div>
              
              ${tree.deskripsi ? `
                <div class="bg-blue-50 rounded-xl p-6">
                  <h4 class="text-lg font-semibold text-blue-900 mb-3">Deskripsi</h4>
                  <p class="text-gray-700 leading-relaxed">${tree.deskripsi}</p>
                </div>
              ` : ''}
            </div>
            
            <!-- Additional Info -->
            <div class="space-y-6">
              <div class="bg-yellow-50 rounded-xl p-6">
                <h4 class="text-lg font-semibold text-yellow-900 mb-4">Informasi Ekologi</h4>
                <div class="space-y-3">
                  <div>
                    <label class="text-sm font-medium text-gray-600">Habitat</label>
                    <p class="text-gray-900">${tree.habitat || '-'}</p>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-600">Persebaran</label>
                    <p class="text-gray-900">${tree.persebaran || '-'}</p>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-600">Manfaat</label>
                    <p class="text-gray-900">${tree.manfaat || '-'}</p>
                  </div>
                  <div>
                    <label class="text-sm font-medium text-gray-600">Budidaya</label>
                    <p class="text-gray-900">${tree.budidaya || '-'}</p>
                  </div>
                </div>
              </div>
              
              ${(tree.kelebihan || tree.kekurangan) ? `
                <div class="bg-purple-50 rounded-xl p-6">
                  <h4 class="text-lg font-semibold text-purple-900 mb-4">Kelebihan & Kekurangan</h4>
                  <div class="space-y-3">
                    ${tree.kelebihan ? `
                      <div>
                        <label class="text-sm font-medium text-green-600">Kelebihan</label>
                        <p class="text-gray-900">${tree.kelebihan}</p>
                      </div>
                    ` : ''}
                    ${tree.kekurangan ? `
                      <div>
                        <label class="text-sm font-medium text-red-600">Kekurangan</label>
                        <p class="text-gray-900">${tree.kekurangan}</p>
                      </div>
                    ` : ''}
                  </div>
                </div>
              ` : ''}
              
              ${tree.qr_code ? `
                <div class="bg-gray-50 rounded-xl p-6">
                  <h4 class="text-lg font-semibold text-gray-900 mb-4">QR Code</h4>
                  <div class="text-center">
                    <div id="qr-preview-${tree.id}" class="inline-block p-4 bg-white rounded-lg shadow-sm border"></div>
                    <p class="text-sm text-gray-600 mt-2">Scan untuk mengakses detail pohon</p>
                  </div>
                </div>
              ` : ''}
            </div>
          </div>
          
          <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
            <button onclick="editTree(${tree.id}); this.closest('.fixed').remove();" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition-colors">
              Edit Pohon
            </button>
            <button onclick="window.open('/trees/${tree.id}', '_blank')" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
              Lihat di Website
            </button>
            <button onclick="this.closest('.fixed').remove()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-lg transition-colors">
              Tutup
            </button>
          </div>
        </div>
      </div>
    `;
    
    document.body.appendChild(modal);
    
    // Generate QR code if available
    if (tree.qr_code) {
      generateQRPreview(tree.qr_code, tree.id);
    }
    
  } catch (error) {
    showNotification('Gagal memuat detail pohon', 'error');
  }
};

window.editTree = async function(id) {
  try {
    const response = await axios.get(`${API}/trees/${id}`);
    const tree = response.data.data;
    
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4';
    modal.innerHTML = `
      <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
          <h3 class="text-xl font-semibold text-gray-900">Edit Pohon: ${tree.nama_lokal}</h3>
          <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-[70vh]">
          <form id="editTreeForm-${tree.id}" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
              <!-- Left Column -->
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lokal *</label>
                  <input type="text" name="nama_lokal" value="${tree.nama_lokal}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Nama Ilmiah</label>
                  <input type="text" name="nama_ilmiah" value="${tree.nama_ilmiah || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Famili</label>
                  <input type="text" name="famili" value="${tree.famili || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Asal</label>
                  <input type="text" name="asal" value="${tree.asal || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Habitat</label>
                  <input type="text" name="habitat" value="${tree.habitat || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Persebaran</label>
                  <input type="text" name="persebaran" value="${tree.persebaran || ''}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
                </div>
              </div>
              
              <!-- Right Column -->
              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                  <textarea name="deskripsi" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">${tree.deskripsi || ''}</textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Manfaat</label>
                  <textarea name="manfaat" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">${tree.manfaat || ''}</textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Budidaya</label>
                  <textarea name="budidaya" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">${tree.budidaya || ''}</textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Kelebihan</label>
                  <textarea name="kelebihan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">${tree.kelebihan || ''}</textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">Kekurangan</label>
                  <textarea name="kekurangan" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">${tree.kekurangan || ''}</textarea>
                </div>
              </div>
            </div>
            
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
              <button type="button" onclick="this.closest('.fixed').remove()" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-lg transition-colors">
                Batal
              </button>
              <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition-colors">
                Simpan Perubahan
              </button>
            </div>
          </form>
        </div>
      </div>
    `;
    
    document.body.appendChild(modal);
    
    // Handle form submission
    const form = modal.querySelector(`#editTreeForm-${tree.id}`);
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const formData = new FormData(form);
      const treeData = {};
      for (let [key, value] of formData.entries()) {
        treeData[key] = value.trim();
      }
      
      try {
        await axios.put(`${API}/admin/trees/${tree.id}`, treeData);
        showNotification('Pohon berhasil diperbarui', 'success');
        modal.remove();
        loadTrees();
      } catch (error) {
        showNotification('Gagal memperbarui pohon', 'error');
      }
    });
    
  } catch (error) {
    showNotification('Gagal memuat data pohon untuk diedit', 'error');
  }
};

// QR Code Preview Function
function generateQRPreview(qrData, treeId) {
  const container = document.getElementById(`qr-preview-${treeId}`);
  if (!container) return;
  
  try {
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js';
    script.onload = function() {
      const qr = qrcode(0, 'M');
      qr.addData(qrData);
      qr.make();
      
      const qrString = qr.createImgTag(3, 4);
      container.innerHTML = qrString;
      
      const img = container.querySelector('img');
      if (img) {
        img.className = 'border border-gray-300 rounded';
        img.style.maxWidth = '150px';
        img.style.height = 'auto';
      }
    };
    document.head.appendChild(script);
  } catch (error) {
    console.error('Error generating QR preview:', error);
    container.innerHTML = '<p class="text-red-500 text-sm">Error generating QR preview</p>';
  }
}

// Add Tree Modal Function
window.showAddTreeModal = function() {
  const modal = document.createElement('div');
  modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4';
  modal.innerHTML = `
    <div class="bg-white rounded-xl max-w-2xl w-full max-h-96 overflow-hidden">
      <div class="flex items-center justify-between p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Tambah Pohon Baru</h3>
        <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
          </svg>
        </button>
      </div>
      <div class="p-6 overflow-y-auto max-h-80">
        <form id="addTreeForm" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lokal *</label>
              <input type="text" name="nama_lokal" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ilmiah</label>
              <input type="text" name="nama_ilmiah" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Famili</label>
              <input type="text" name="famili" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Asal</label>
              <input type="text" name="asal" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Habitat</label>
              <input type="text" name="habitat" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Persebaran</label>
              <input type="text" name="persebaran" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" />
            </div>
          </div>
          
          <div class="flex space-x-4 pt-4">
            <button type="button" onclick="this.closest('.fixed').remove()" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded-lg transition-colors">
              Batal
            </button>
            <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
              Tambah Pohon
            </button>
          </div>
        </form>
      </div>
    </div>
  `;
  
  document.body.appendChild(modal);
  
  // Handle form submission
  const form = modal.querySelector('#addTreeForm');
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(form);
    const treeData = {};
    for (let [key, value] of formData.entries()) {
      treeData[key] = value.trim();
    }
    
    try {
      await axios.post(`${API}/admin/trees`, treeData);
      showNotification('Pohon berhasil ditambahkan', 'success');
      modal.remove();
      loadTrees();
    } catch (error) {
      showNotification('Gagal menambahkan pohon', 'error');
    }
  });
};

// Add Tree Button Event
addTreeButton.addEventListener('click', showAddTreeModal);

window.deleteTree = async function(id) {
  if (!confirm('Apakah Anda yakin ingin menghapus pohon ini?')) return;
  
  try {
    await axios.delete(`${API}/admin/trees/${id}`);
    showNotification('Pohon berhasil dihapus', 'success');
    loadTrees();
  } catch (error) {
    showNotification('Gagal menghapus pohon', 'error');
  }
};

// File Upload Handling
importFile.addEventListener('change', function() {
  const file = this.files[0];
  if (file) {
    fileName.textContent = file.name;
    fileInfo.classList.remove('hidden');
    importButton.disabled = false;
  } else {
    fileInfo.classList.add('hidden');
    importButton.disabled = true;
  }
});

window.clearFile = function() {
  importFile.value = '';
  fileInfo.classList.add('hidden');
  importButton.disabled = true;
};

// Import Form Handling
importForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  
  if (!importFile.files[0]) {
    showNotification('Pilih file untuk diimport', 'error');
    return;
  }
  
  const originalText = importButtonText.textContent;
  importButtonText.textContent = 'Mengimport...';
  importButton.disabled = true;
  
  const formData = new FormData();
  formData.append('file', importFile.files[0]);
  
  try {
    const response = await axios.post(`${API}/admin/import`, formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    
    const result = response.data;
    importResult.classList.remove('hidden');
    importResult.innerHTML = `
      <div class="bg-green-50 border border-green-200 rounded-lg p-4">
        <div class="flex items-center mb-2">
          <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <h4 class="text-green-800 font-medium ml-2">Import Berhasil</h4>
        </div>
        <div class="text-green-700 text-sm space-y-1">
          <p>Total records: ${result.data.totalRecords}</p>
          <p>Berhasil diimport: ${result.data.imported}</p>
          <p>Gagal: ${result.data.failed}</p>
          ${result.data.errors?.length > 0 ? `
            <details class="mt-2">
              <summary class="cursor-pointer font-medium">Lihat Errors (${result.data.errors.length})</summary>
              <ul class="mt-1 ml-4 list-disc space-y-1">
                ${result.data.errors.map(error => `<li>${error}</li>`).join('')}
              </ul>
            </details>
          ` : ''}
        </div>
      </div>
    `;
    
    showNotification(`Import berhasil: ${result.data.imported} records`, 'success');
    clearFile();
    loadTrees();
    
  } catch (error) {
    const errorMessage = error.response?.data?.message || 'Import gagal';
    importResult.classList.remove('hidden');
    importResult.innerHTML = `
      <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center mb-2">
          <svg class="w-5 h-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
          </svg>
          <h4 class="text-red-800 font-medium ml-2">Import Gagal</h4>
        </div>
        <p class="text-red-700 text-sm">${errorMessage}</p>
      </div>
    `;
    showNotification(errorMessage, 'error');
  } finally {
    importButtonText.textContent = originalText;
    importButton.disabled = false;
  }
});

// QR Code Management
btnGenerateQR.addEventListener('click', async () => {
  const originalText = btnGenerateQR.textContent;
  
  let treeIds = [];
  if (selectedTrees.size > 0) {
    treeIds = Array.from(selectedTrees);
    if (!confirm(`Generate QR codes untuk ${selectedTrees.size} pohon yang dipilih?`)) {
      return;
    }
  } else {
    if (!confirm('Generate QR codes untuk semua pohon yang belum memiliki QR?')) {
      return;
    }
  }
  
  btnGenerateQR.textContent = 'Generating...';
  btnGenerateQR.disabled = true;
  
  try {
    const payload = treeIds.length > 0 ? { treeIds } : {};
    const response = await axios.post(`${API}/admin/generate-qr-codes`, payload);
    const result = response.data.data;
    
    showNotification(`QR Code berhasil dibuat: ${result.generated} QR codes`, 'success');
    loadTrees();
    
  } catch (error) {
    showNotification('Gagal membuat QR codes', 'error');
  } finally {
    btnGenerateQR.textContent = originalText;
    btnGenerateQR.disabled = false;
  }
});

btnDownloadQR.addEventListener('click', async () => {
  try {
    const token = localStorage.getItem('jwt_token');
    const response = await axios.get(`${API}/admin/qr-codes/download`, {
      headers: {
        'Authorization': `Bearer ${token}`
      },
      responseType: 'blob'
    });
    
    // Create blob link to download file
    const url = window.URL.createObjectURL(new Blob([response.data]));
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `tree_qr_codes_${Date.now()}.zip`);
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.URL.revokeObjectURL(url);
    
    showNotification('QR codes ZIP file downloaded successfully!', 'success');
  } catch (error) {
    console.error('Download failed:', error);
    showNotification('Failed to download QR codes', 'error');
  }
});

// Find Duplicates Function
btnFindDuplicates.addEventListener('click', async () => {
  try {
    const response = await axios.get(`${API}/admin/duplicates`, {
      params: { criteria: 'nama_lokal' }
    });
    
    const result = response.data.data;
    if (result.duplicates.length === 0) {
      showNotification('Tidak ada data duplikat ditemukan', 'success');
      return;
    }
    
    const confirmDelete = confirm(
      `Ditemukan ${result.totalGroups} grup duplikat dengan total ${result.totalDuplicatesToDelete} records yang dapat dihapus. Hapus duplikat?`
    );
    
    if (confirmDelete) {
      await axios.delete(`${API}/admin/duplicates`, {
        data: { criteria: 'nama_lokal' }
      });
      showNotification(`${result.totalDuplicatesToDelete} duplikat berhasil dihapus`, 'success');
      loadTrees();
    }
    
  } catch (error) {
    showNotification('Gagal mencari duplikat', 'error');
  }
});

// View Logs Function
btnViewLogs.addEventListener('click', async () => {
  try {
    const response = await axios.get(`${API}/admin/import-logs`);
    const logs = response.data.data;
    
    if (logs.length === 0) {
      showNotification('Tidak ada log import', 'info');
      return;
    }
    
    // Create modal to show logs
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4';
    modal.innerHTML = `
      <div class="bg-white rounded-xl max-w-4xl w-full max-h-96 overflow-hidden">
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
          <h3 class="text-lg font-semibold text-gray-900">Log Import</h3>
          <button onclick="this.closest('.fixed').remove()" class="text-gray-400 hover:text-gray-600">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </button>
        </div>
        <div class="p-6 overflow-y-auto max-h-80">
          <div class="space-y-4">
            ${logs.map(log => `
              <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                  <span class="font-medium text-gray-900">${log.file_name}</span>
                  <span class="text-sm text-gray-500">${formatDate(log.imported_at)}</span>
                </div>
                <div class="grid grid-cols-3 gap-4 text-sm">
                  <div>
                    <span class="text-gray-600">Import:</span>
                    <span class="font-medium text-green-600">${log.records_imported}</span>
                  </div>
                  <div>
                    <span class="text-gray-600">Gagal:</span>
                    <span class="font-medium text-red-600">${log.records_failed}</span>
                  </div>
                  <div>
                    <span class="text-gray-600">Status:</span>
                    <span class="font-medium ${
                      log.import_status === 'success' ? 'text-green-600' :
                      log.import_status === 'partial' ? 'text-yellow-600' : 'text-red-600'
                    }">${log.import_status}</span>
                  </div>
                </div>
                ${log.error_message ? `
                  <div class="mt-2 text-sm text-red-600">
                    <strong>Errors:</strong> ${log.error_message}
                  </div>
                ` : ''}
              </div>
            `).join('')}
          </div>
        </div>
      </div>
    `;
    document.body.appendChild(modal);
    
  } catch (error) {
    showNotification('Gagal memuat log import', 'error');
  }
});

// Search functionality
searchTrees.addEventListener('input', function() {
  const searchTerm = this.value.toLowerCase();
  if (searchTerm === '') {
    renderTrees(currentTrees);
    return;
  }
  
  const filteredTrees = currentTrees.filter(tree => 
    tree.nama_lokal.toLowerCase().includes(searchTerm) ||
    (tree.nama_ilmiah && tree.nama_ilmiah.toLowerCase().includes(searchTerm)) ||
    (tree.famili && tree.famili.toLowerCase().includes(searchTerm))
  );
  
  renderTrees(filteredTrees);
});

// Refresh button
refreshTrees.addEventListener('click', loadTrees);

// Initialize dashboard
document.addEventListener('DOMContentLoaded', () => {
  initializeAdminData();
  loadTrees();
});

// Load trees on page load
loadTrees();

// ========================================
// NOTES MANAGEMENT FUNCTIONS
// ========================================

// Open Notes Modal
window.openNotesModal = function() {
  document.getElementById('notesModal').classList.remove('hidden');
  document.getElementById('notesModal').classList.add('flex');
  loadNotes();
};

// Close Notes Modal
window.closeNotesModal = function() {
  document.getElementById('notesModal').classList.add('hidden');
  document.getElementById('notesModal').classList.remove('flex');
  resetNoteForm();
};

// Load Notes List
async function loadNotes() {
  const notesList = document.getElementById('notesList');
  notesList.innerHTML = '<div class="text-center py-8 text-gray-500">Loading memories... 🐘</div>';
  
  try {
    const response = await axios.get(`${API}/admin/notes`);
    const notes = response.data.data;
    
    if (notes.length === 0) {
      notesList.innerHTML = `
        <div class="text-center py-12">
          <span class="text-6xl mb-4 block">🐘</span>
          <p class="text-gray-500">No memories yet. Create your first one!</p>
        </div>
      `;
      return;
    }
    
    notesList.innerHTML = notes.map(note => `
      <div class="bg-white border-2 border-orange-200 rounded-xl p-6 hover:shadow-lg transition-shadow">
        <div class="flex items-start justify-between mb-3">
          <div class="flex-1">
            <h4 class="text-lg font-semibold text-gray-900 mb-1">${note.title}</h4>
            <p class="text-sm text-gray-600 flex items-center">
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
              ${new Date(note.note_date).toLocaleDateString('id-ID', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
              })}
            </p>
          </div>
          <div class="flex space-x-2 ml-4">
            <button 
              onclick="editNote(${note.id})" 
              class="text-orange-600 hover:text-orange-700 p-2 rounded-lg hover:bg-orange-50 transition-colors"
              title="Edit"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
              </svg>
            </button>
            <button 
              onclick="deleteNote(${note.id}, '${note.title.replace(/'/g, "\\'")}')" 
              class="text-red-600 hover:text-red-700 p-2 rounded-lg hover:bg-red-50 transition-colors"
              title="Delete"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>
        </div>
        
        <p class="text-gray-700 mb-3 whitespace-pre-line line-clamp-3">${note.content}</p>
        
        ${note.image_path ? `
          <div class="mt-3">
            <img 
              src="/storage/${note.image_path}" 
              alt="${note.title}" 
              class="rounded-lg w-full h-48 object-cover cursor-pointer hover:opacity-90 transition-opacity"
              onclick="viewNoteImage('/storage/${note.image_path}', '${note.title.replace(/'/g, "\\'")}')"
            />
          </div>
        ` : ''}
      </div>
    `).join('');
    
  } catch (error) {
    console.error('Error loading notes:', error);
    notesList.innerHTML = `
      <div class="text-center py-12 text-red-600">
        <p>Failed to load memories. Please try again.</p>
      </div>
    `;
    showNotification('Failed to load memories', 'error');
  }
}

// View Note Image in Modal
window.viewNoteImage = function(imagePath, title) {
  const modal = document.createElement('div');
  modal.className = 'fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-50 p-4';
  modal.onclick = function() { this.remove(); };
  modal.innerHTML = `
    <div class="max-w-5xl w-full">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-white text-xl font-semibold">${title}</h3>
        <button onclick="this.closest('.fixed').remove()" class="text-white hover:text-gray-300">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      <img src="${imagePath}" alt="${title}" class="w-full h-auto rounded-lg" onclick="event.stopPropagation()">
    </div>
  `;
  document.body.appendChild(modal);
};

// Reset Note Form
window.resetNoteForm = function() {
  const form = document.getElementById('noteForm');
  form.reset();
  document.getElementById('noteId').value = '';
  document.getElementById('noteFormTitle').textContent = 'Add New Memory';
  document.getElementById('imagePreview').classList.add('hidden');
  form.querySelector('button[type="submit"]').innerHTML = `
    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
    </svg>
    Save Memory
  `;
};

// Image Preview Handler
document.getElementById('noteImage').addEventListener('change', function() {
  const file = this.files[0];
  const preview = document.getElementById('imagePreview');
  const previewImg = document.getElementById('previewImg');
  
  if (file) {
    const reader = new FileReader();
    reader.onload = function(e) {
      previewImg.src = e.target.result;
      preview.classList.remove('hidden');
    };
    reader.readAsDataURL(file);
  } else {
    preview.classList.add('hidden');
  }
});

// Note Form Submit Handler
document.getElementById('noteForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  
  const noteId = document.getElementById('noteId').value;
  const submitButton = this.querySelector('button[type="submit"]');
  const originalText = submitButton.innerHTML;
  
  submitButton.disabled = true;
  submitButton.innerHTML = `
    <svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24">
      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
    </svg>
    Saving...
  `;
  
  try {
    const formData = new FormData(this);
    
    if (noteId) {
      // Update existing note
      await axios.post(`${API}/admin/notes/${noteId}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' },
        params: { _method: 'PUT' }
      });
      showNotification('Memory updated successfully! 🎉', 'success');
    } else {
      // Create new note
      await axios.post(`${API}/admin/notes`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      });
      showNotification('New memory created! 🐘✨', 'success');
    }
    
    resetNoteForm();
    loadNotes();
    
  } catch (error) {
    console.error('Error saving note:', error);
    const errorMsg = error.response?.data?.message || 'Failed to save memory';
    showNotification(errorMsg, 'error');
  } finally {
    submitButton.disabled = false;
    submitButton.innerHTML = originalText;
  }
});

// Edit Note Function
window.editNote = async function(id) {
  try {
    const response = await axios.get(`${API}/admin/notes/${id}`);
    const note = response.data.data;
    
    document.getElementById('noteId').value = note.id;
    document.getElementById('noteTitle').value = note.title;
    document.getElementById('noteContent').value = note.content;
    document.getElementById('noteDate').value = note.note_date;
    
    document.getElementById('noteFormTitle').textContent = 'Edit Memory';
    
    // Show image preview if exists
    if (note.image_path) {
      const preview = document.getElementById('imagePreview');
      const previewImg = document.getElementById('previewImg');
      previewImg.src = `/storage/${note.image_path}`;
      preview.classList.remove('hidden');
    }
    
    // Change submit button text
    const submitButton = document.getElementById('noteForm').querySelector('button[type="submit"]');
    submitButton.innerHTML = `
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
      </svg>
      Update Memory
    `;
    
    // Scroll to form
    document.getElementById('noteForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
    
  } catch (error) {
    console.error('Error loading note:', error);
    showNotification('Failed to load memory for editing', 'error');
  }
};

// Delete Note Function
window.deleteNote = async function(id, title) {
  if (!confirm(`Are you sure you want to delete "${title}"?\n\nThis action cannot be undone. 🐘💔`)) {
    return;
  }
  
  try {
    await axios.delete(`${API}/admin/notes/${id}`);
    showNotification('Memory deleted successfully', 'success');
    loadNotes();
  } catch (error) {
    console.error('Error deleting note:', error);
    showNotification('Failed to delete memory', 'error');
  }
};

// Toggle password field visibility
window.togglePasswordField = function() {
  const checkbox = document.getElementById('lockNote');
  const passwordField = document.getElementById('passwordField');
  const passwordInput = document.getElementById('notePassword');
  
  if (checkbox.checked) {
    passwordField.classList.remove('hidden');
    passwordInput.required = true;
  } else {
    passwordField.classList.add('hidden');
    passwordInput.required = false;
    passwordInput.value = '';
  }
};

// Attach to Manage Notes button
const btnManageNotes = document.getElementById('btnManageNotes');
if (btnManageNotes) {
  btnManageNotes.addEventListener('click', openNotesModal);
}

import axios from 'axios';

const API = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

const loadingState = document.getElementById('loadingState');
const treeContainer = document.getElementById('treeContainer');
const errorState = document.getElementById('errorState');

function showLoading() {
  loadingState.classList.remove('hidden');
  treeContainer.classList.add('hidden');
  errorState.classList.add('hidden');
}

function showTree() {
  loadingState.classList.add('hidden');
  treeContainer.classList.remove('hidden');
  errorState.classList.add('hidden');
}

function showError() {
  loadingState.classList.add('hidden');
  treeContainer.classList.add('hidden');
  errorState.classList.remove('hidden');
}

function getFamilyIcon(famili) {
  const family = famili?.toLowerCase() || '';
  if (family.includes('anacard')) return '🥭';
  if (family.includes('morac')) return '🌳';
  if (family.includes('areca')) return '🥥';
  if (family.includes('caric')) return '🍈';
  return '🌿';
}

function createInfoSection(title, content, icon = null) {
  if (!content) return '';
  
  const iconSvg = icon || `
    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
    </svg>
  `;
  
  return `
    <div class="bg-gray-50 rounded-xl p-6 border border-gray-100">
      <div class="flex items-center mb-4">
        ${iconSvg}
        <h3 class="text-lg font-semibold text-gray-900 ml-3">${title}</h3>
      </div>
      <div class="text-gray-700 leading-relaxed whitespace-pre-wrap">${content}</div>
    </div>
  `;
}

function createQRSection(qrCode, treeId) {
  if (!qrCode) return '';
  
  return `
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
      <div class="flex items-center mb-4">
        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM12 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 ml-3">QR Code</h3>
      </div>
      
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- QR Code Image -->
        <div class="bg-white rounded-lg p-4 border border-blue-200 text-center">
          <h4 class="text-sm font-medium text-gray-700 mb-3">QR Code Image</h4>
          <div id="qr-code-container-${treeId}" class="flex justify-center mb-3">
            <!-- QR code will be generated here -->
          </div>
          <button onclick="downloadQRCode('${treeId}')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
            <svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Download QR
          </button>
        </div>
      </div>
    </div>
  `;
}

async function load() {
  try {
    showLoading();
    
    // Try to use slug first, fallback to ID if slug not available
    const slug = treeContainer.getAttribute('data-slug');
    const id = treeContainer.getAttribute('data-id');
    const identifier = slug || id;
    
    const response = await axios.get(`${API}/trees/${identifier}`);
    const tree = response.data.data;
    
    // Create comprehensive tree detail layout
    treeContainer.innerHTML = `
      <!-- Tree Header -->
      <div class="bg-gradient-to-r from-green-100 to-emerald-100 rounded-2xl p-8 mb-8">
        <div class="flex items-start justify-between mb-6">
          <div class="flex-1">
            <div class="flex items-center mb-4">
              <div class="text-4xl mr-4">${getFamilyIcon(tree.famili)}</div>
              <div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">${tree.nama_lokal}</h1>
                <p class="text-xl text-gray-600 italic font-medium">${tree.nama_ilmiah || 'Nama ilmiah tidak tersedia'}</p>
              </div>
            </div>
            
            <!-- Tree Meta Info -->
            <div class="flex flex-wrap gap-3">
              ${tree.famili ? `
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-200 text-green-800">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                  </svg>
                  Famili: ${tree.famili}
                </span>
              ` : ''}
              
              ${tree.qr_code ? `
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-200 text-blue-800">
                  <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM12 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1V4z" clip-rule="evenodd"/>
                  </svg>
                  QR Code Available
                </span>
              ` : ''}
            </div>
          </div>
          
          ${tree.foto ? `
            <div class="ml-8 flex-shrink-0">
              <img src="${tree.foto}" alt="${tree.nama_lokal}" 
                   class="w-32 h-32 object-cover rounded-xl shadow-lg border-4 border-white" />
            </div>
          ` : ''}
        </div>
        
        ${tree.deskripsi ? `
          <div class="bg-white/70 backdrop-blur-sm rounded-xl p-6 border border-white/50">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Deskripsi</h3>
            <p class="text-gray-700 leading-relaxed">${tree.deskripsi}</p>
          </div>
        ` : ''}
      </div>
      
      <!-- Tree Details Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Basic Information Column -->
        <div class="space-y-6">
          ${createInfoSection('Asal', tree.asal, `
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
            </svg>
          `)}
          
          ${createInfoSection('Habitat', tree.habitat, `
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"/>
            </svg>
          `)}
          
          ${createInfoSection('Persebaran', tree.persebaran, `
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z" clip-rule="evenodd"/>
            </svg>
          `)}
        </div>
        
        <!-- Usage & Cultivation Column -->
        <div class="space-y-6">
          ${createInfoSection('Manfaat', tree.manfaat, `
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          `)}
          
          ${createInfoSection('Budidaya', tree.budidaya, `
            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          `)}
        </div>
      </div>
      
      <!-- Advantages & Disadvantages -->
      ${(tree.kelebihan || tree.kekurangan) ? `
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
          ${tree.kelebihan ? `
            <div class="bg-green-50 rounded-xl p-6 border border-green-200">
              <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <h3 class="text-lg font-semibold text-green-900 ml-3">Kelebihan</h3>
              </div>
              <div class="text-green-800 leading-relaxed whitespace-pre-wrap">${tree.kelebihan}</div>
            </div>
          ` : ''}
          
          ${tree.kekurangan ? `
            <div class="bg-orange-50 rounded-xl p-6 border border-orange-200">
              <div class="flex items-center mb-4">
                <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <h3 class="text-lg font-semibold text-orange-900 ml-3">Kekurangan</h3>
              </div>
              <div class="text-orange-800 leading-relaxed whitespace-pre-wrap">${tree.kekurangan}</div>
            </div>
          ` : ''}
        </div>
      ` : ''}
      
      <!-- QR Code Section -->
      ${createQRSection(tree.qr_code, tree.id)}
      
      <!-- Action Buttons -->
      <div class="mt-8 flex flex-wrap gap-4 justify-center">
        <button onclick="window.print()" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H3a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H7a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
          </svg>
          Print Informasi
        </button>
        
        <button onclick="navigator.share({title: '${tree.nama_lokal}', text: '${tree.deskripsi || tree.nama_ilmiah}', url: window.location.href}).catch(() => {})" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
          </svg>
          Bagikan
        </button>
      </div>
    `;
    
    // Generate QR code after content is loaded
    if (tree.qr_code) {
      generateQRCodeImage(tree.qr_code, tree.id);
    }
    
    showTree();
    
  } catch (error) {
    console.error('Error loading tree:', error);
    showError();
  }
}

// QR Code generation and helper functions
function generateQRCodeImage(qrData, treeId) {
  const container = document.getElementById(`qr-code-container-${treeId}`);
  if (!container) return;
  
  try {
    // Create QR code using a CDN library
    const qrCodeDiv = document.createElement('div');
    qrCodeDiv.id = `qrcode-${treeId}`;
    container.appendChild(qrCodeDiv);
    
    // Using qrcode-generator library via CDN
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.min.js';
    script.onload = function() {
      const qr = qrcode(0, 'M');
      qr.addData(qrData);
      qr.make();
      
      const qrString = qr.createImgTag(4, 8);
      qrCodeDiv.innerHTML = qrString;
      
      // Style the QR code image
      const img = qrCodeDiv.querySelector('img');
      if (img) {
        img.className = 'border border-gray-300 rounded-lg shadow-sm';
        img.style.maxWidth = '200px';
        img.style.height = 'auto';
      }
    };
    document.head.appendChild(script);
    
  } catch (error) {
    console.error('Error generating QR code:', error);
    container.innerHTML = '<p class="text-red-500 text-sm">Error generating QR code</p>';
  }
}

function downloadQRCode(treeId) {
  const qrImg = document.querySelector(`#qrcode-${treeId} img`);
  if (!qrImg) {
    alert('QR code not found');
    return;
  }
  
  // Create a temporary link to download the QR code
  const canvas = document.createElement('canvas');
  const ctx = canvas.getContext('2d');
  
  canvas.width = qrImg.naturalWidth;
  canvas.height = qrImg.naturalHeight;
  
  ctx.drawImage(qrImg, 0, 0);
  
  canvas.toBlob(function(blob) {
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `tree-${treeId}-qr-code.png`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  });
}



// Make functions available globally
window.downloadQRCode = downloadQRCode;

// Initialize
load();

import axios from 'axios';
const API = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api';

// Check if already logged in
const token = localStorage.getItem('token');
if (token) {
  // Verify token is still valid
  axios.get(`${API}/auth/verify`, {
    headers: { 'Authorization': `Bearer ${token}` }
  }).then(() => {
    window.location.href = '/admin/dashboard';
  }).catch(() => {
    localStorage.removeItem('token');
  });
}

// DOM Elements
const form = document.getElementById('loginForm');
const usernameInput = document.querySelector('input[name="username"]');
const passwordInput = document.querySelector('input[name="password"]');
const loginError = document.getElementById('loginError');
const loginErrorMessage = document.getElementById('loginErrorMessage');
const loginButton = document.getElementById('loginButton');
const loginButtonText = document.getElementById('loginButtonText');
const loginSpinner = document.getElementById('loginSpinner');

// Show/Hide Error
function showError(message) {
  loginErrorMessage.textContent = message;
  loginError.classList.remove('hidden');
}

function hideError() {
  loginError.classList.add('hidden');
  loginErrorMessage.textContent = '';
}

// Show/Hide Loading
function showLoading() {
  loginButton.disabled = true;
  loginButtonText.classList.add('hidden');
  loginSpinner.classList.remove('hidden');
}

function hideLoading() {
  loginButton.disabled = false;
  loginButtonText.classList.remove('hidden');
  loginSpinner.classList.add('hidden');
}

// Form validation
function validateForm() {
  const username = usernameInput.value.trim();
  const password = passwordInput.value;
  
  if (!username) {
    showError('Username tidak boleh kosong');
    usernameInput.focus();
    return false;
  }
  
  if (!password) {
    showError('Password tidak boleh kosong');
    passwordInput.focus();
    return false;
  }
  
  if (username.length < 3) {
    showError('Username minimal 3 karakter');
    usernameInput.focus();
    return false;
  }
  
  return true;
}

// Handle login form submission
form.addEventListener('submit', async (e) => {
  e.preventDefault();
  hideError();
  
  if (!validateForm()) {
    return;
  }
  
  showLoading();
  
  const formData = new FormData(form);
  const loginData = {
    username: formData.get('username').trim(),
    password: formData.get('password')
  };
  
  try {
    const response = await axios.post(`${API}/auth/login`, loginData);
    
    if (response.data.success) {
      const { token, admin } = response.data.data;
      
      // Store token and admin data
      localStorage.setItem('token', token);
      localStorage.setItem('adminData', JSON.stringify(admin));
      
      // Success notification
      const successDiv = document.createElement('div');
      successDiv.className = 'fixed top-4 right-4 bg-green-600 text-white p-4 rounded-lg shadow-lg z-50';
      successDiv.innerHTML = `
        <div class="flex items-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span>Login berhasil! Mengalihkan ke dashboard...</span>
        </div>
      `;
      document.body.appendChild(successDiv);
      
      // Redirect to dashboard after short delay
      setTimeout(() => {
        window.location.href = '/admin/dashboard';
      }, 1500);
      
    } else {
      showError('Login gagal. Silakan coba lagi.');
    }
    
  } catch (error) {
    console.error('Login error:', error);
    
    if (error.response?.status === 401) {
      showError('Username atau password salah');
    } else if (error.response?.status === 429) {
      showError('Terlalu banyak percobaan. Coba lagi nanti.');
    } else if (error.response?.data?.message) {
      showError(error.response.data.message);
    } else {
      showError('Terjadi kesalahan. Periksa koneksi internet Anda.');
    }
  } finally {
    hideLoading();
  }
});

// Input event listeners for real-time validation
usernameInput.addEventListener('input', function() {
  if (this.value.trim()) {
    hideError();
  }
});

passwordInput.addEventListener('input', function() {
  if (this.value) {
    hideError();
  }
});

// Enter key handling
usernameInput.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    passwordInput.focus();
  }
});

passwordInput.addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    form.dispatchEvent(new Event('submit'));
  }
});

// Auto-focus username field on page load
document.addEventListener('DOMContentLoaded', () => {
  usernameInput.focus();
});

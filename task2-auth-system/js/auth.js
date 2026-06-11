// Session Management
class SessionManager {
    constructor() {
        this.init();
    }
    
    init() {
        this.checkAuthStatus();
    }
    
    checkAuthStatus() {
        const isLoggedIn = sessionStorage.getItem('isLoggedIn');
        const currentPage = window.location.pathname;
        
        // Protect dashboard - redirect to login if not authenticated
        if (currentPage.includes('dashboard.html') && !isLoggedIn) {
            window.location.href = 'login.html';
        }
        
        // Redirect to dashboard if already logged in and accessing auth pages
        if ((currentPage.includes('login.html') || currentPage.includes('register.html')) && isLoggedIn) {
            window.location.href = 'dashboard.html';
        }
        
        // Update dashboard user display
        if (currentPage.includes('dashboard.html') && isLoggedIn) {
            this.displayUserInfo();
        }
    }
    
    displayUserInfo() {
        const userName = sessionStorage.getItem('userName');
        const userNameSpan = document.getElementById('userName');
        
        if (userNameSpan) {
            userNameSpan.textContent = userName || 'User';
        }
    }
    
    setUserSession(userName, userEmail) {
        sessionStorage.setItem('isLoggedIn', 'true');
        sessionStorage.setItem('userName', userName);
        sessionStorage.setItem('userEmail', userEmail);
    }
    
    clearUserSession() {
        sessionStorage.removeItem('isLoggedIn');
        sessionStorage.removeItem('userName');
        sessionStorage.removeItem('userEmail');
    }
}

// Initialize session manager
const sessionManager = new SessionManager();

// Logout Handler
document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async function(e) {
            e.preventDefault();
            
            try {
                // Call server logout endpoint
                const response = await fetch('php/logout.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                
                const data = await response.json();
                
                // Clear session storage
                sessionManager.clearUserSession();
                
                // Show notification and redirect
                if (data.success) {
                    // Redirect to login page
                    setTimeout(() => {
                        window.location.href = 'login.html';
                    }, 500);
                }
            } catch (error) {
                console.error('Logout error:', error);
                // Clear local session even if server call fails
                sessionManager.clearUserSession();
                window.location.href = 'login.html';
            }
        });
    }
});
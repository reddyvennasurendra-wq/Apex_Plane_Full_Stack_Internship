// DOM Elements
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Navigation Toggle
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }
    
    // Close mobile menu when clicking on a link
    document.querySelectorAll('.nav-menu a').forEach(link => {
        link.addEventListener('click', () => {
            if (hamburger) {
                hamburger.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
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
    
    // Load projects dynamically
    loadProjects();
    
    // Initialize form handling
    initializeContactForm();
    
    // Animate progress bars on scroll
    animateProgressBars();
    
    // Add scroll effect to navbar
    handleNavbarScroll();
    
    // Initialize modal
    initializeModal();
    
    // Initialize scroll to top button
    addScrollToTopButton();
});

// Projects Data with REAL Images (using reliable CDN)
const projectsData = [
    {
        id: 1,
        title: "E-Commerce Platform",
        description: "Full-featured online shopping platform with user authentication, shopping cart, and secure payment integration.",
        longDescription: "This e-commerce platform includes features like user registration/login, product search and filtering, shopping cart with AJAX updates, order management, admin dashboard, payment gateway integration, and email notifications. Built with modern technologies for optimal performance.",
        techStack: ["React.js", "Node.js", "MongoDB", "Express", "Stripe API", "JWT"],
        image: "https://images.pexels.com/photos/230544/pexels-photo-230544.jpeg?w=600&h=400&fit=crop",
        features: [
            "User Authentication & Authorization",
            "Product Management System",
            "Shopping Cart with Quantity Control",
            "Secure Payment Gateway",
            "Order Tracking System",
            "Admin Dashboard",
            "Product Reviews & Ratings"
        ]
    },
    {
        id: 2,
        title: "Task Management App",
        description: "Productivity application for managing tasks, projects, and team collaboration with real-time updates.",
        longDescription: "A comprehensive task management system that helps teams organize work, track progress, and collaborate effectively. Features include task assignment, deadline tracking, file attachments, comments, and real-time notifications.",
        techStack: ["Vue.js", "Node.js", "PostgreSQL", "Socket.io", "Tailwind CSS"],
        image: "https://images.pexels.com/photos/669615/pexels-photo-669615.jpeg?w=600&h=400&fit=crop",
        features: [
            "Create & Manage Tasks",
            "Drag & Drop Interface",
            "Real-time Updates",
            "Team Collaboration",
            "File Attachments",
            "Due Date Reminders",
            "Progress Tracking"
        ]
    },
    {
        id: 3,
        title: "Weather Dashboard",
        description: "Real-time weather application with 5-day forecast, interactive maps, and location-based weather alerts.",
        longDescription: "A sophisticated weather application that provides current weather conditions, hourly forecasts, 5-day predictions, and severe weather alerts. Uses OpenWeatherMap API and includes interactive radar maps.",
        techStack: ["JavaScript", "OpenWeather API", "Chart.js", "Leaflet.js", "HTML5/CSS3"],
        image: "https://images.pexels.com/photos/209831/pexels-photo-209831.jpeg?w=600&h=400&fit=crop",
        features: [
            "Real-time Weather Data",
            "5-Day Forecast",
            "Interactive Weather Maps",
            "Location Auto-detection",
            "Weather Alerts",
            "Temperature Conversion",
            "Search History"
        ]
    },
    {
        id: 4,
        title: "AI Image Generator",
        description: "Artificial intelligence powered image generation tool using stable diffusion and DALL-E APIs.",
        longDescription: "An innovative AI-powered application that generates unique images from text descriptions. Features multiple AI models, image editing capabilities, and style transfer options.",
        techStack: ["React", "Python", "Flask", "OpenAI API", "TensorFlow"],
        image: "https://images.pexels.com/photos/8386440/pexels-photo-8386440.jpeg?w=600&h=400&fit=crop",
        features: [
            "Text-to-Image Generation",
            "Multiple AI Models",
            "Image Style Transfer",
            "Batch Processing",
            "HD Export Options",
            "Prompt Library",
            "Image Variations"
        ]
    },
    {
        id: 5,
        title: "Blockchain Explorer",
        description: "Blockchain explorer application for tracking transactions, blocks, and wallet addresses.",
        longDescription: "A comprehensive blockchain explorer that allows users to search and analyze blockchain data including transactions, blocks, addresses, and smart contracts.",
        techStack: ["Web3.js", "React", "Node.js", "Express", "MongoDB"],
        image: "https://images.pexels.com/photos/730564/pexels-photo-730564.jpeg?w=600&h=400&fit=crop",
        features: [
            "Transaction Tracking",
            "Block Explorer",
            "Wallet Address Lookup",
            "Smart Contract Verification",
            "Real-time Updates",
            "Analytics Dashboard",
            "Multi-chain Support"
        ]
    },
    {
        id: 6,
        title: "Video Conferencing App",
        description: "Real-time video conferencing application with screen sharing and recording capabilities.",
        longDescription: "A modern video conferencing solution supporting HD video calls, screen sharing, recording, chat messaging, and virtual backgrounds. Built with WebRTC technology.",
        techStack: ["WebRTC", "Socket.io", "React", "Node.js", "MongoDB"],
        image: "https://images.pexels.com/photos/2115217/pexels-photo-2115217.jpeg?w=600&h=400&fit=crop",
        features: [
            "HD Video Calls",
            "Screen Sharing",
            "Recording Capability",
            "Chat Messaging",
            "Virtual Backgrounds",
            "Participant Management",
            "Meeting Recording"
        ]
    }
];

// Load Projects with Images
function loadProjects() {
    const projectsContainer = document.getElementById('projects-container');
    if (!projectsContainer) return;
    
    // Generate project cards with images
    projectsContainer.innerHTML = projectsData.map(project => `
        <div class="project-card" data-project-id="${project.id}">
            <img src="${project.image}" alt="${project.title}" class="project-image" loading="lazy">
            <div class="project-content">
                <h3 class="project-title">${project.title}</h3>
                <p class="project-description">${project.description}</p>
                <div class="project-tech">
                    ${project.techStack.slice(0, 3).map(tech => `<span class="tech-tag">${tech}</span>`).join('')}
                </div>
                <button class="btn-view-project" data-id="${project.id}">View Details</button>
            </div>
        </div>
    `).join('');
    
    // Add event listeners to all view project buttons
    document.querySelectorAll('.btn-view-project').forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            const projectId = parseInt(this.getAttribute('data-id'));
            openProjectModal(projectId);
        });
    });
}

// Modal functionality with improved features
function initializeModal() {
    const modal = document.getElementById('projectModal');
    const closeBtn = document.querySelector('.close-modal');
    
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            closeModal(modal);
        });
    }
    
    // Close modal when clicking outside
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal(modal);
        }
    });
    
    // Close modal with ESC key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.style.display === 'block') {
            closeModal(modal);
        }
    });
}

function closeModal(modal) {
    modal.style.display = 'none';
    document.body.style.overflow = 'auto'; // Restore scrolling
}

function openProjectModal(projectId) {
    const project = projectsData.find(p => p.id === projectId);
    if (!project) return;
    
    const modal = document.getElementById('projectModal');
    const modalBody = document.getElementById('modalBody');
    
    // Prevent body scroll when modal is open
    document.body.style.overflow = 'hidden';
    
    modalBody.innerHTML = `
        <div class="modal-project">
            <img src="${project.image}" alt="${project.title}" class="modal-image" loading="lazy">
            <h2>${project.title}</h2>
            <p class="modal-description">${project.longDescription}</p>
            
            <h3>Technologies Used</h3>
            <div class="modal-tech">
                ${project.techStack.map(tech => `<span class="tech-tag">${tech}</span>`).join('')}
            </div>
            
            <h3>Key Features</h3>
            <ul class="modal-features">
                ${project.features.map(feature => `<li><i class="fas fa-check-circle"></i> ${feature}</li>`).join('')}
            </ul>
        </div>
    `;
    
    modal.style.display = 'block';
}

// Contact Form Handling
function initializeContactForm() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;
    
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Clear previous errors
        clearErrors();
        
        // Get form data
        const formData = {
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            subject: document.getElementById('subject')?.value.trim() || 'Portfolio Contact',
            message: document.getElementById('message').value.trim()
        };
        
        // Validate form
        const errors = validateForm(formData);
        
        if (Object.keys(errors).length === 0) {
            // Show loading state
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Simulate successful submission
            setTimeout(() => {
                showStatus('success', 'Thank you for your message! I will get back to you soon.');
                contactForm.reset();
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 1500);
        } else {
            displayErrors(errors);
        }
    });
}

// Form Validation
function validateForm(data) {
    const errors = {};
    
    if (!data.name) {
        errors.name = 'Name is required';
    } else if (data.name.length < 2) {
        errors.name = 'Name must be at least 2 characters';
    } else if (data.name.length > 50) {
        errors.name = 'Name must be less than 50 characters';
    }
    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!data.email) {
        errors.email = 'Email is required';
    } else if (!emailRegex.test(data.email)) {
        errors.email = 'Please enter a valid email address';
    }
    
    if (!data.message) {
        errors.message = 'Message is required';
    } else if (data.message.length < 10) {
        errors.message = 'Message must be at least 10 characters';
    } else if (data.message.length > 1000) {
        errors.message = 'Message must be less than 1000 characters';
    }
    
    return errors;
}

function displayErrors(errors) {
    for (const [field, message] of Object.entries(errors)) {
        const errorElement = document.getElementById(`${field}Error`);
        if (errorElement) {
            errorElement.textContent = message;
        }
        
        const inputField = document.getElementById(field);
        if (inputField) {
            inputField.style.borderColor = '#f56565';
            inputField.addEventListener('input', function() {
                this.style.borderColor = '#e2e8f0';
                const errorEl = document.getElementById(`${field}Error`);
                if (errorEl) errorEl.textContent = '';
            }, { once: true });
        }
    }
}

function clearErrors() {
    document.querySelectorAll('.error-message').forEach(el => {
        el.textContent = '';
    });
    
    document.querySelectorAll('.form-group input, .form-group textarea').forEach(field => {
        field.style.borderColor = '#e2e8f0';
    });
}

function showStatus(type, message) {
    const statusDiv = document.getElementById('formStatus');
    if (!statusDiv) return;
    
    statusDiv.innerHTML = `<div class="${type === 'success' ? 'success-message' : 'error-message-text'}">${message}</div>`;
    
    setTimeout(() => {
        statusDiv.innerHTML = '';
    }, 5000);
}

// Animate progress bars on scroll
function animateProgressBars() {
    const progressBars = document.querySelectorAll('.progress');
    
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const progressBar = entry.target;
                const width = progressBar.style.width;
                progressBar.style.width = '0';
                setTimeout(() => {
                    progressBar.style.width = width;
                }, 100);
                observer.unobserve(progressBar);
            }
        });
    }, observerOptions);
    
    progressBars.forEach(bar => observer.observe(bar));
}

// Handle navbar scroll effect
function handleNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    if (!navbar) return;
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.style.background = 'white';
            navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        } else {
            navbar.style.background = 'white';
            navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        }
    });
}

// Scroll to top button
function addScrollToTopButton() {
    const button = document.createElement('button');
    button.innerHTML = '<i class="fas fa-arrow-up"></i>';
    button.id = 'scrollToTop';
    button.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        cursor: pointer;
        display: none;
        z-index: 1000;
        transition: all 0.3s ease;
    `;
    
    document.body.appendChild(button);
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            button.style.display = 'block';
        } else {
            button.style.display = 'none';
        }
    });
    
    button.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Newsletter form handling
const newsletterForm = document.getElementById('newsletterForm');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const emailInput = newsletterForm.querySelector('input[type="email"]');
        const email = emailInput.value.trim();
        
        if (email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert('Thank you for subscribing!');
            emailInput.value = '';
        } else {
            alert('Please enter a valid email address');
        }
    });
}
// js/main.js

// State
let currentUser = null;

// DOM Elements
const headerAvatar = document.getElementById('header-avatar');
const headerUsername = document.getElementById('header-username');
const welcomeTitle = document.getElementById('welcome-title');
const welcomeSubtitle = document.getElementById('welcome-subtitle');
const profileAvatar = document.getElementById('profile-avatar');
const profileName = document.getElementById('profile-name');
const profileType = document.getElementById('profile-type');
const profileFullname = document.getElementById('profile-fullname');
const profileEmail = document.getElementById('profile-email');
const logoutBtn = document.getElementById('logout-btn');
const studentsMenu = document.getElementById('students-menu');
const activitiesContainer = document.getElementById('activities-container');
const projectsContainer = document.getElementById('projects-container');
const sentContainer = document.getElementById('sent-container');
const favoritesContainer = document.getElementById('favorites-container');
const studentsContainer = document.getElementById('students-container');

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    console.log('📄 Página carregada, iniciando verificação de sessão...');
    checkSession();
});

// Session Management
async function checkSession() {
    console.log('🔍 Verificando sessão...');
    
    try {
        const response = await fetch('php/check_session.php');
        console.log('📨 Resposta do check_session:', response);
        
        const data = await response.json();
        console.log('📊 Dados da sessão:', data);
        
        if (data.status === 'success') {
            // Sessão válida - mostrar dashboard
            console.log('✅ Sessão válida, mostrando dashboard');
            document.getElementById('loading-screen').style.display = 'none';
            document.getElementById('dashboard').style.display = 'block';
            
            // Inicializar a aplicação
            initializeApp(data.user);
        } else {
            // Sessão inválida - redirecionar
            console.log('❌ Sessão inválida, redirecionando para login');
            window.location.href = 'login.html';
        }
    } catch (error) {
        console.error('💥 Erro ao verificar sessão:', error);
        window.location.href = 'login.html';
    }
}

// Inicializar a aplicação com os dados do usuário
function initializeApp(userData) {
    console.log('🚀 Inicializando aplicação para:', userData);
    
    // Configurar usuário atual
    currentUser = userData;
    
    // Atualizar UI
    updateUIForUser();
    
    // Configurar event listeners
    setupEventListeners();
    
    // Carregar dados iniciais
    loadInitialData();
}

function updateUIForUser() {
    if (!currentUser) return;
    
    const avatarText = currentUser.name.split(' ').map(n => n[0]).join('').toUpperCase();
    
    // Update Header
    headerAvatar.textContent = avatarText;
    headerUsername.textContent = currentUser.name;
    
    // Update Welcome Message
    welcomeTitle.textContent = `Bem-vindo, ${currentUser.name}!`;
    welcomeSubtitle.textContent = currentUser.type === 'student' 
        ? 'Continue documentando suas conquistas e projetos!' 
        : 'Gerencie suas turmas e acompanhe o progresso dos alunos!';
    
    // Update Profile
    profileAvatar.textContent = avatarText;
    profileName.textContent = currentUser.name;
    profileType.textContent = currentUser.type === 'student' ? 'Aluno' : 'Professor';
    profileFullname.value = currentUser.name;
    profileEmail.value = currentUser.email;
    
    // Show/Hide Teacher Features
    if (currentUser.type === 'teacher') {
        document.getElementById('students-menu').style.display = 'block';
    }
}

function setupEventListeners() {
    // Logout
    logoutBtn.addEventListener('click', function() {
        if (confirm('Deseja realmente sair?')) {
            window.location.href = 'php/logout.php';
        }
    });
    
    // Sidebar Navigation
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const page = this.getAttribute('data-page');
            showPage(page);
            
            // Update active state
            sidebarLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Card Navigation
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('click', function() {
            const page = this.getAttribute('data-page');
            showPage(page);
            
            // Update active state in sidebar
            sidebarLinks.forEach(l => {
                l.classList.remove('active');
                if (l.getAttribute('data-page') === page) {
                    l.classList.add('active');
                }
            });
        });
    });
    
    // Forms
    document.getElementById('add-project').addEventListener('click', addProject);
    document.getElementById('change-avatar').addEventListener('click', function() {
        document.getElementById('avatar-upload').click();
    });
    
    const profileForm = document.getElementById('profile-form');
    if (profileForm) {
        profileForm.addEventListener('submit', updateProfile);
    }
    
    // Student Management
    setupStudentEventListeners();
}

// Student Management Event Listeners
function setupStudentEventListeners() {
    // Botão de adicionar aluno
    const addStudentBtn = document.getElementById('add-student-btn');
    if (addStudentBtn) {
        addStudentBtn.addEventListener('click', showAddStudentModal);
    }
    
    // Cancelar adição de aluno
    const cancelAddStudent = document.getElementById('cancel-add-student');
    if (cancelAddStudent) {
        cancelAddStudent.addEventListener('click', hideAddStudentModal);
    }
    
    // Formulário de adicionar aluno
    const addStudentForm = document.getElementById('add-student-form');
    if (addStudentForm) {
        addStudentForm.addEventListener('submit', handleAddStudent);
    }
}

// Modal Functions
function showAddStudentModal() {
    const modal = document.getElementById('add-student-modal');
    if (modal) {
        modal.style.display = 'flex';
        // Limpar formulário
        document.getElementById('new-student-name').value = '';
        document.getElementById('new-student-email').value = '';
    }
}

function hideAddStudentModal() {
    const modal = document.getElementById('add-student-modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

async function handleAddStudent(e) {
    e.preventDefault();
    
    const name = document.getElementById('new-student-name').value;
    const email = document.getElementById('new-student-email').value;
    
    if (!name.trim() || !email.trim()) {
        alert('Por favor, preencha todos os campos.');
        return;
    }
    
    // Validar formato do email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Por favor, insira um email válido.');
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('name', name.trim());
        formData.append('email', email.trim());
        
        const response = await fetch('php/add_student.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            alert(data.message);
            hideAddStudentModal();
            loadStudents(); // Recarregar a lista
        } else {
            alert('Erro ao adicionar aluno: ' + data.message);
        }
    } catch (error) {
        console.error('Erro ao adicionar aluno:', error);
        alert('Erro ao adicionar aluno. Tente novamente.');
    }
}

function showPage(pageName) {
    // Hide all pages
    const pageContents = document.querySelectorAll('.page-content');
    pageContents.forEach(page => {
        page.style.display = 'none';
    });
    
    // Show selected page
    const targetPage = document.getElementById(`${pageName}-page`);
    if (targetPage) {
        targetPage.style.display = 'block';
        
        // Load page-specific data
        switch(pageName) {
            case 'home':
                loadActivities();
                break;
            case 'projects':
                loadProjects();
                break;
            case 'sent':
                loadUserPosts();
                break;
            case 'favorites':
                loadFavorites();
                break;
            case 'students':
                if (currentUser.type === 'teacher') {
                    loadStudents();
                }
                break;
        }
    }
}

async function loadInitialData() {
    await loadActivities();
}

// Data Loading Functions
async function loadActivities() {
    try {
        const response = await fetch('php/get_activities.php');
        const data = await response.json();
        
        if (data.status === 'success') {
            renderActivities(data.activities);
        } else {
            activitiesContainer.innerHTML = '<p class="error">Erro ao carregar atividades.</p>';
        }
    } catch (error) {
        console.error('Error loading activities:', error);
        activitiesContainer.innerHTML = '<p class="error">Erro ao carregar atividades.</p>';
    }
}

async function loadProjects() {
    try {
        const response = await fetch('php/get_projects.php');
        const data = await response.json();
        
        if (data.status === 'success') {
            renderProjects(data.projects);
        } else {
            projectsContainer.innerHTML = '<p class="error">Erro ao carregar projetos.</p>';
        }
    } catch (error) {
        console.error('Error loading projects:', error);
        projectsContainer.innerHTML = '<p class="error">Erro ao carregar projetos.</p>';
    }
}

async function loadUserPosts() {
    try {
        const response = await fetch(`php/get_user_posts.php?user_id=${currentUser.id}`);
        const data = await response.json();
        
        if (data.status === 'success') {
            renderUserPosts(data.posts);
        } else {
            sentContainer.innerHTML = '<p class="error">Erro ao carregar postagens.</p>';
        }
    } catch (error) {
        console.error('Error loading user posts:', error);
        sentContainer.innerHTML = '<p class="error">Erro ao carregar postagens.</p>';
    }
}

async function loadFavorites() {
    try {
        const response = await fetch(`php/get_favorites.php?user_id=${currentUser.id}`);
        const data = await response.json();
        
        if (data.status === 'success') {
            renderFavorites(data.favorites);
        } else {
            favoritesContainer.innerHTML = '<p class="error">Erro ao carregar favoritos.</p>';
        }
    } catch (error) {
        console.error('Error loading favorites:', error);
        favoritesContainer.innerHTML = '<p class="error">Erro ao carregar favoritos.</p>';
    }
}

async function loadStudents() {
    try {
        const response = await fetch('php/get_students.php');
        const data = await response.json();
        
        if (data.status === 'success') {
            renderStudents(data.students);
        } else {
            studentsContainer.innerHTML = `
                <tr>
                    <td colspan="6" class="error">Erro ao carregar alunos: ${data.message}</td>
                </tr>
            `;
        }
    } catch (error) {
        console.error('Error loading students:', error);
        studentsContainer.innerHTML = `
            <tr>
                <td colspan="6" class="error">Erro ao carregar alunos</td>
            </tr>
        `;
    }
}

// Rendering Functions
function renderActivities(activities) {
    if (!activities || activities.length === 0) {
        activitiesContainer.innerHTML = '<p class="empty-state">Nenhuma atividade encontrada.</p>';
        return;
    }

    activitiesContainer.innerHTML = activities.map(activity => `
        <div class="activity-item">
            <div class="activity-header">
                <div class="activity-user">
                    <div class="activity-avatar">${activity.avatar}</div>
                    <div>
                        <strong>${activity.user}</strong>
                        <div class="activity-date">${activity.date}</div>
                    </div>
                </div>
            </div>
            <div class="activity-content">
                ${activity.content}
            </div>
        </div>
    `).join('');
}

function renderProjects(projects) {
    if (!projects || projects.length === 0) {
        projectsContainer.innerHTML = '<p class="empty-state">Nenhum projeto encontrado.</p>';
        return;
    }

    projectsContainer.innerHTML = projects.map(project => `
        <div class="activity-item">
            <div class="activity-header">
                <div class="activity-user">
                    <div class="activity-avatar">${project.author.split(' ').map(n => n[0]).join('')}</div>
                    <div>
                        <strong>${project.title}</strong>
                        <div class="activity-date">${project.date} - ${project.author}</div>
                    </div>
                </div>
            </div>
            <div class="activity-content">
                ${project.description}
            </div>
        </div>
    `).join('');
}

function renderUserPosts(posts, isTeacher = false) {
    const container = document.getElementById('sent-container');
    
    // Atualizar título da página baseado no tipo de usuário
    if (isTeacher) {
        document.getElementById('sent-page-title').textContent = 'Todas as Postagens';
        document.getElementById('sent-page-subtitle').textContent = 'Gerencie todas as postagens dos alunos';
    } else {
        document.getElementById('sent-page-title').textContent = 'Meus Enviados';
        document.getElementById('sent-page-subtitle').textContent = 'Gerencie suas postagens';
    }
    
    if (!posts || posts.length === 0) {
        const message = isTeacher 
            ? 'Nenhuma postagem encontrada no sistema.'
            : 'Você ainda não fez nenhuma postagem.';
        
        container.innerHTML = `
            <div class="empty-state">
                <div class="empty-state-icon">📝</div>
                <h3>${message}</h3>
                <p>Clique em "Nova Postagem" para começar.</p>
            </div>
        `;
        return;
    }

    container.innerHTML = posts.map(post => {
        // Determinar ícone e cor baseado no tipo de postagem
        const typeConfig = {
            'project': { icon: '📁', color: '#4a6fa5' },
            'achievement': { icon: '🏆', color: '#f39c12' },
            'task': { icon: '📝', color: '#27ae60' },
            'fact': { icon: '📅', color: '#9b59b6' },
            'announcement': { icon: '📢', color: '#e74c3c' }
        };
        
        const config = typeConfig[post.type] || { icon: '📄', color: '#95a5a6' };
        
        return `
        <div class="post-card" style="border-left-color: ${config.color}">
            <div class="post-header">
                <div class="post-info">
                    <div class="post-title">
                        ${config.icon} ${post.title}
                        <span class="post-type">${getPostTypeName(post.type)}</span>
                    </div>
                    <div class="post-meta">
                        Por: ${post.author} • ${post.date}
                        ${!post.is_owner && isTeacher ? 
                            '<span style="color: var(--accent-color); margin-left: 8px;">(Post de aluno)</span>' : 
                            ''
                        }
                    </div>
                </div>
                <div class="action-buttons">
                    ${(post.is_owner || isTeacher) ? `
                        <button class="btn-edit edit-post-btn" 
                                data-id="${post.id}" 
                                data-title="${post.title}" 
                                data-content="${post.content}" 
                                data-type="${post.type}">
                            ✏️ Editar
                        </button>
                        <button class="btn-delete delete-post-btn" 
                                data-id="${post.id}" 
                                data-title="${post.title}">
                            🗑️ Excluir
                        </button>
                    ` : ''}
                </div>
            </div>
            <div class="post-content">
                ${post.content}
            </div>
            <div class="post-actions">
                <button class="action-btn" data-action="like" data-id="${post.id}">
                    👍 ${post.likes || 0}
                </button>
                <button class="action-btn" data-action="comment" data-id="${post.id}">
                    💬 ${post.comments || 0}
                </button>
                <button class="action-btn" data-action="share" data-id="${post.id}">
                    🔄 ${post.shares || 0}
                </button>
                <button class="action-btn" data-action="favorite" data-id="${post.id}">
                    ⭐ Favoritar
                </button>
            </div>
        </div>
        `;
    }).join('');

    // Adicionar event listeners para os botões de postagem
    attachPostEventListeners();
}

// Função auxiliar para obter o nome do tipo de postagem
function getPostTypeName(type) {
    const typeNames = {
        'project': 'Projeto',
        'achievement': 'Conquista',
        'task': 'Tarefa',
        'fact': 'Fato',
        'announcement': 'Anúncio'
    };
    return typeNames[type] || type;
}

function renderFavorites(favoritesList) {
    if (!favoritesList || favoritesList.length === 0) {
        favoritesContainer.innerHTML = '<p class="empty-state">Você ainda não favoritou nenhuma postagem.</p>';
        return;
    }

    favoritesContainer.innerHTML = favoritesList.map(fav => `
        <div class="activity-item">
            <div class="activity-header">
                <div class="activity-user">
                    <div class="activity-avatar">${fav.avatar}</div>
                    <div>
                        <strong>${fav.author}</strong>
                        <div class="activity-date">${fav.date}</div>
                    </div>
                </div>
            </div>
            <div class="activity-content">
                ${fav.content || fav.description}
            </div>
        </div>
    `).join('');
}

// Student Management Functions
function renderStudents(students) {
    if (!students || students.length === 0) {
        studentsContainer.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px;">
                    <div class="empty-state">
                        <div class="empty-state-icon">👨‍🎓</div>
                        <h3>Nenhum aluno cadastrado</h3>
                        <p>Clique em "Adicionar Aluno" para começar.</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }

    studentsContainer.innerHTML = students.map(student => `
        <tr>
            <td>${student.name}</td>
            <td>${student.email}</td>
            <td>${student.join_date}</td>
            <td>${student.posts_count}</td>
            <td>${student.favorites_count}</td>
            <td class="action-buttons">
                <button class="btn btn-small edit-student" 
                        data-id="${student.id}" 
                        data-name="${student.name}" 
                        data-email="${student.email}">
                    Editar
                </button>
                <button class="btn btn-small btn-danger delete-student" 
                        data-id="${student.id}" 
                        data-name="${student.name}">
                    Excluir
                </button>
            </td>
        </tr>
    `).join('');

    // Adicionar event listeners
    attachStudentEventListeners();
}

function attachStudentEventListeners() {
    // Botões de editar
    document.querySelectorAll('.edit-student').forEach(btn => {
        btn.addEventListener('click', function() {
            const studentId = this.getAttribute('data-id');
            const studentName = this.getAttribute('data-name');
            const studentEmail = this.getAttribute('data-email');
            editStudent(studentId, studentName, studentEmail);
        });
    });

    // Botões de excluir
    document.querySelectorAll('.delete-student').forEach(btn => {
        btn.addEventListener('click', function() {
            const studentId = this.getAttribute('data-id');
            const studentName = this.getAttribute('data-name');
            deleteStudent(studentId, studentName);
        });
    });
}

function editStudent(studentId, currentName, currentEmail) {
    const newName = prompt('Editar nome do aluno:', currentName);
    if (newName === null) return; // Usuário cancelou

    const newEmail = prompt('Editar email do aluno:', currentEmail);
    if (newEmail === null) return; // Usuário cancelou

    if (!newName.trim() || !newEmail.trim()) {
        alert('Nome e email são obrigatórios!');
        return;
    }

    // Enviar para o servidor
    updateStudentOnServer(studentId, newName.trim(), newEmail.trim());
}

async function updateStudentOnServer(studentId, name, email) {
    try {
        const formData = new FormData();
        formData.append('student_id', studentId);
        formData.append('name', name);
        formData.append('email', email);

        const response = await fetch('php/update_student.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.status === 'success') {
            alert('Aluno atualizado com sucesso!');
            loadStudents(); // Recarregar a lista
        } else {
            alert('Erro ao atualizar aluno: ' + data.message);
        }
    } catch (error) {
        console.error('Erro ao atualizar aluno:', error);
        alert('Erro ao atualizar aluno. Tente novamente.');
    }
}

function deleteStudent(studentId, studentName) {
    if (!confirm(`Tem certeza que deseja excluir o aluno "${studentName}"?\n\nEsta ação não pode ser desfeita!`)) {
        return;
    }

    deleteStudentOnServer(studentId);
}

async function deleteStudentOnServer(studentId) {
    try {
        const formData = new FormData();
        formData.append('student_id', studentId);

        const response = await fetch('php/delete_student.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.status === 'success') {
            alert('Aluno excluído com sucesso!');
            loadStudents(); // Recarregar a lista
        } else {
            alert('Erro ao excluir aluno: ' + data.message);
        }
    } catch (error) {
        console.error('Erro ao excluir aluno:', error);
        alert('Erro ao excluir aluno. Tente novamente.');
    }
}

// CRUD Operations
async function addProject() {
    const title = document.getElementById('project-title').value;
    const description = document.getElementById('project-description').value;
    
    if (!title || !description) {
        alert('Por favor, preencha todos os campos.');
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('title', title);
        formData.append('content', description);
        formData.append('post_type', 'project');

        const response = await fetch('php/add_post.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.status === 'success') {
            alert('Projeto adicionado com sucesso!');
            document.getElementById('project-title').value = '';
            document.getElementById('project-description').value = '';
            loadProjects();
            loadUserPosts();
        } else {
            alert('Erro ao adicionar projeto: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Erro ao adicionar projeto.');
    }
}

async function updateProfile(e) {
    e.preventDefault();
    
    const name = document.getElementById('profile-fullname').value;
    const email = document.getElementById('profile-email').value;
    const password = document.getElementById('profile-password').value;
    
    try {
        const formData = new FormData();
        formData.append('name', name);
        formData.append('email', email);
        if (password) {
            formData.append('password', password);
        }

        const response = await fetch('php/update_profile.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();
        
        if (data.status === 'success') {
            alert('Perfil atualizado com sucesso!');
            currentUser.name = name;
            currentUser.email = email;
            updateUIForUser();
        } else {
            alert('Erro ao atualizar perfil: ' + data.message);
        }
    } catch (error) {
        console.error('Error updating profile:', error);
        alert('Erro ao atualizar perfil.');
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('add-student-modal');
    if (modal && e.target === modal) {
        hideAddStudentModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideAddStudentModal();
    }
});
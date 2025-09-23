// Système de badgeage Umbrella Corporation
class UmbrellaBadgeSystem {
    constructor() {
        this.currentSection = 'dashboard';
        this.init();
    }

    init() {
        this.setupNavigation();
        this.setupClock();
        this.loadDashboardData();
        this.setupEventListeners();
        this.startActivityMonitoring();
    }

    setupNavigation() {
        const navButtons = document.querySelectorAll('.nav-btn');
        navButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const section = e.target.closest('.nav-btn').dataset.section;
                this.showSection(section);
            });
        });
    }

    showSection(sectionName) {
        // Masquer toutes les sections
        document.querySelectorAll('.section').forEach(section => {
            section.classList.remove('active');
        });
        
        // Retirer active de tous les boutons
        document.querySelectorAll('.nav-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Activer la section et le bouton
        document.getElementById(sectionName).classList.add('active');
        document.querySelector(`[data-section="${sectionName}"]`).classList.add('active');
        
        this.currentSection = sectionName;
        
        // Charger les données de la section
        this.loadSectionData(sectionName);
    }

    setupClock() {
        const updateTime = () => {
            const now = new Date();
            const timeString = now.toLocaleString('fr-FR', {
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            document.getElementById('current-time').textContent = `HEURE: ${timeString}`;
        };
        
        updateTime();
        setInterval(updateTime, 1000);
    }

    loadDashboardData() {
        // Simuler le chargement des données
        this.updateStats();
        this.addTerminalMessage('SYSTÈME INITIALISÉ - SURVEILLANCE ACTIVE', 'info');
    }

    updateStats() {
        // Simuler des données en temps réel
        const presentCount = Math.floor(Math.random() * 50) + 10;
        const todayBadges = Math.floor(Math.random() * 200) + 50;
        const alertsCount = Math.floor(Math.random() * 5);
        
        document.getElementById('present-count').textContent = presentCount;
        document.getElementById('today-badges').textContent = todayBadges;
        document.getElementById('alerts-count').textContent = alertsCount;
    }

    addTerminalMessage(message, type = 'info') {
        const terminal = document.getElementById('activity-terminal');
        const timestamp = new Date().toLocaleTimeString('fr-FR');
        
        const messageElement = document.createElement('div');
        messageElement.className = 'terminal-line';
        messageElement.innerHTML = `
            <span class="timestamp">[${timestamp}]</span>
            <span class="${type}">${message}</span>
        `;
        
        terminal.appendChild(messageElement);
        terminal.scrollTop = terminal.scrollHeight;
        
        // Limiter à 50 messages
        const lines = terminal.querySelectorAll('.terminal-line');
        if (lines.length > 50) {
            lines[0].remove();
        }
    }

    loadSectionData(section) {
        switch(section) {
            case 'employees':
                this.loadEmployees();
                break;
            case 'badgeages':
                this.loadBadgeages();
                break;
            case 'reports':
                this.loadReportOptions();
                break;
            case 'security':
                this.loadSecurityData();
                break;
        }
    }

    loadEmployees() {
        // Simuler le chargement des employés
        const employees = [
            { id: 1, nom: 'REDFIELD', prenom: 'Chris', rfid: '04:2A:3B:4C', statut: 'PRÉSENT', derniere: '09:15' },
            { id: 2, nom: 'VALENTINE', prenom: 'Jill', rfid: '12:34:56:78', statut: 'ABSENT', derniere: '18:30' },
            { id: 3, nom: 'KENNEDY', prenom: 'Leon', rfid: 'AA:BB:CC:DD', statut: 'PRÉSENT', derniere: '08:45' },
            { id: 4, nom: 'WONG', prenom: 'Ada', rfid: 'EE:FF:11:22', statut: 'PRÉSENT', derniere: '10:20' }
        ];
        
        const tbody = document.querySelector('#employees-table tbody');
        tbody.innerHTML = '';
        
        employees.forEach(emp => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${emp.id}</td>
                <td>${emp.nom}</td>
                <td>${emp.prenom}</td>
                <td>${emp.rfid}</td>
                <td><span class="${emp.statut === 'PRÉSENT' ? 'online' : 'warning'}">${emp.statut}</span></td>
                <td>${emp.derniere}</td>
                <td>
                    <button class="btn btn-secondary" onclick="editEmployee(${emp.id})">MODIFIER</button>
                    <button class="btn btn-primary" onclick="deleteEmployee(${emp.id})">SUPPRIMER</button>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    loadBadgeages() {
        // Simuler le chargement des badgeages
        const badgeages = [
            { time: '14:30:25', employee: 'REDFIELD, Chris', type: 'SORTIE', status: 'VALIDE', correction: 'NON' },
            { time: '14:15:10', employee: 'KENNEDY, Leon', type: 'ENTRÉE', status: 'VALIDE', correction: 'NON' },
            { time: '12:45:33', employee: 'VALENTINE, Jill', type: 'SORTIE', status: 'CORRIGÉ', correction: 'OUI' },
            { time: '09:15:42', employee: 'WONG, Ada', type: 'ENTRÉE', status: 'VALIDE', correction: 'NON' }
        ];
        
        const tbody = document.querySelector('#badgeages-table tbody');
        tbody.innerHTML = '';
        
        badgeages.forEach(badge => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${badge.time}</td>
                <td>${badge.employee}</td>
                <td><span class="${badge.type === 'ENTRÉE' ? 'online' : 'warning'}">${badge.type}</span></td>
                <td><span class="${badge.status === 'VALIDE' ? 'online' : 'warning'}">${badge.status}</span></td>
                <td>${badge.correction}</td>
                <td>
                    <button class="btn btn-secondary">DÉTAILS</button>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    setupEventListeners() {
        // Formulaire employé
        const employeeForm = document.getElementById('employee-form');
        if (employeeForm) {
            employeeForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.addEmployee();
            });
        }
    }

    startActivityMonitoring() {
        // Simuler l'activité en temps réel
        setInterval(() => {
            const activities = [
                'Badge détecté - Vérification en cours',
                'Accès autorisé - Porte déverrouillée',
                'Synchronisation base de données',
                'Scan de sécurité terminé',
                'Mise à jour des statistiques'
            ];
            
            const randomActivity = activities[Math.floor(Math.random() * activities.length)];
            this.addTerminalMessage(randomActivity, 'info');
            
            // Mettre à jour les stats occasionnellement
            if (Math.random() < 0.3) {
                this.updateStats();
            }
        }, 5000);
    }
}

// Fonctions globales
function showAddEmployee() {
    document.getElementById('modal-employee').style.display = 'block';
}

function closeModal() {
    document.getElementById('modal-employee').style.display = 'none';
}

function editEmployee(id) {
    console.log('Modifier employé:', id);
    // Implémenter la modification
}

function deleteEmployee(id) {
    if (confirm('ATTENTION: Supprimer cet employé?')) {
        console.log('Supprimer employé:', id);
        // Implémenter la suppression
    }
}

function emergencyLockdown() {
    if (confirm('ALERTE: Déclencher le confinement d\'urgence?')) {
        alert('CONFINEMENT ACTIVÉ - TOUTES LES PORTES VERROUILLÉES');
        system.addTerminalMessage('CONFINEMENT D\'URGENCE ACTIVÉ', 'error');
    }
}

function resetSystem() {
    if (confirm('Redémarrer le système de badgeage?')) {
        alert('SYSTÈME EN COURS DE REDÉMARRAGE...');
        system.addTerminalMessage('REDÉMARRAGE SYSTÈME INITIÉ', 'warning');
    }
}

function exportLogs() {
    alert('EXPORT DES LOGS EN COURS...');
    system.addTerminalMessage('EXPORT LOGS - FICHIER GÉNÉRÉ', 'info');
}

// Initialisation
let system;
document.addEventListener('DOMContentLoaded', () => {
    system = new UmbrellaBadgeSystem();
});

// Fermer modal en cliquant à côté
window.onclick = function(event) {
    const modal = document.getElementById('modal-employee');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UMBRELLA CORP - Système de Badgeage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <img src="https://w7.pngwing.com/pngs/484/820/png-transparent-umbrella-corps-umbrella-corporation-logo-corporation-s-umbrella-triangle-logo.png" alt="Umbrella Corp" class="logo-img">
                <h1 class="title">UMBRELLA CORPORATION</h1>
                <p class="subtitle">BIOLOGICAL HAZARD CONTAINMENT FACILITY</p>
            </div>
            <div class="status-bar">
                <span class="status-item">SECURITY LEVEL: <span class="level-5">LEVEL 5</span></span>
                <span class="status-item">SYSTEM STATUS: <span class="online">ONLINE</span></span>
                <span class="status-item" id="current-time"></span>
            </div>
        </header>

        <nav class="nav-menu">
            <button class="nav-btn active" data-section="dashboard">
                <span class="nav-icon">⚡</span>
                TABLEAU DE BORD
            </button>
            <button class="nav-btn" data-section="employees">
                <span class="nav-icon">👤</span>
                PERSONNEL
            </button>
            <button class="nav-btn" data-section="badgeages">
                <span class="nav-icon">🔐</span>
                BADGEAGES
            </button>
            <button class="nav-btn" data-section="reports">
                <span class="nav-icon">📊</span>
                RAPPORTS
            </button>
            <button class="nav-btn" data-section="security">
                <span class="nav-icon">⚠️</span>
                SÉCURITÉ
            </button>
        </nav>

        <main class="main-content">
            <div id="dashboard" class="section active">
                <h2 class="section-title">TABLEAU DE BORD - CONTRÔLE D'ACCÈS</h2>
                
                <div class="dashboard-grid">
                    <div class="stat-card">
                        <h3>PERSONNEL PRÉSENT</h3>
                        <div class="stat-number" id="present-count">0</div>
                        <div class="stat-status online">ACTIF</div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>BADGEAGES AUJOURD'HUI</h3>
                        <div class="stat-number" id="today-badges">0</div>
                        <div class="stat-status">ENREGISTREMENTS</div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>ALERTES SÉCURITÉ</h3>
                        <div class="stat-number warning" id="alerts-count">0</div>
                        <div class="stat-status warning">SURVEILLANCE</div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>SYSTÈME BADGEAGE</h3>
                        <div class="stat-number online">ESP32</div>
                        <div class="stat-status online">OPÉRATIONNEL</div>
                    </div>
                </div>

                <div class="terminal-section">
                    <h3>ACTIVITÉ EN TEMPS RÉEL</h3>
                    <div class="terminal" id="activity-terminal">
                        <div class="terminal-line">
                            <span class="timestamp">[2024-01-15 14:30:25]</span>
                            <span class="info">SYSTÈME INITIALISÉ - PRÊT POUR BADGEAGE</span>
                        </div>
                    </div>
                </div>
            </div>

            <div id="employees" class="section">
                <h2 class="section-title">GESTION DU PERSONNEL</h2>
                
                <div class="action-bar">
                    <button class="btn btn-primary" onclick="showAddEmployee()">
                        <span class="btn-icon">➕</span>
                        NOUVEAU PERSONNEL
                    </button>
                    <button class="btn btn-secondary" onclick="refreshEmployees()">
                        <span class="btn-icon">🔄</span>
                        ACTUALISER
                    </button>
                </div>

                <div class="data-table">
                    <table id="employees-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOM</th>
                                <th>PRÉNOM</th>
                                <th>BADGE RFID</th>
                                <th>STATUT</th>
                                <th>DERNIÈRE ACTIVITÉ</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Données chargées par JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="badgeages" class="section">
                <h2 class="section-title">JOURNAL DES BADGEAGES</h2>
                
                <div class="filter-bar">
                    <select class="filter-select" id="filter-employee">
                        <option value="">TOUS LES EMPLOYÉS</option>
                    </select>
                    <input type="date" class="filter-input" id="filter-date" value="<?= date('Y-m-d') ?>">
                    <button class="btn btn-secondary" onclick="filterBadgeages()">
                        <span class="btn-icon">🔍</span>
                        FILTRER
                    </button>
                </div>

                <div class="data-table">
                    <table id="badgeages-table">
                        <thead>
                            <tr>
                                <th>HORODATAGE</th>
                                <th>EMPLOYÉ</th>
                                <th>TYPE</th>
                                <th>STATUT</th>
                                <th>CORRECTION</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Données chargées par JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="reports" class="section">
                <h2 class="section-title">RAPPORTS DE SÉCURITÉ</h2>
                
                <div class="report-controls">
                    <div class="control-group">
                        <label>EMPLOYÉ:</label>
                        <select class="control-input" id="report-employee">
                            <option value="">SÉLECTIONNER</option>
                        </select>
                    </div>
                    <div class="control-group">
                        <label>PÉRIODE:</label>
                        <input type="date" class="control-input" id="report-start">
                        <span>à</span>
                        <input type="date" class="control-input" id="report-end">
                    </div>
                    <button class="btn btn-primary" onclick="generateReport()">
                        <span class="btn-icon">📈</span>
                        GÉNÉRER RAPPORT
                    </button>
                </div>

                <div id="report-results" class="report-section">
                    <!-- Résultats du rapport -->
                </div>
            </div>

            <div id="security" class="section">
                <h2 class="section-title">CENTRE DE SÉCURITÉ</h2>
                
                <div class="security-grid">
                    <div class="security-card">
                        <h3>ÉTAT DU SYSTÈME</h3>
                        <div class="security-status online">
                            <span class="status-dot"></span>
                            TOUS SYSTÈMES OPÉRATIONNELS
                        </div>
                        <ul class="status-list">
                            <li><span class="check">✓</span> Lecteur RFID - ACTIF</li>
                            <li><span class="check">✓</span> LEDs Status - FONCTIONNEL</li>
                            <li><span class="check">✓</span> Base de données - SYNCHRONISÉE</li>
                            <li><span class="check">✓</span> Réseau - CONNECTÉ</li>
                        </ul>
                    </div>
                    
                    <div class="security-card">
                        <h3>CONTRÔLES D'URGENCE</h3>
                        <button class="emergency-btn" onclick="emergencyLockdown()">
                            <span class="btn-icon">🚨</span>
                            CONFINEMENT D'URGENCE
                        </button>
                        <button class="emergency-btn secondary" onclick="resetSystem()">
                            <span class="btn-icon">🔄</span>
                            RÉINITIALISER SYSTÈME
                        </button>
                        <button class="emergency-btn secondary" onclick="exportLogs()">
                            <span class="btn-icon">💾</span>
                            EXPORTER LOGS
                        </button>
                    </div>
                </div>
                
                <div class="security-logs">
                    <h3>JOURNAL DE SÉCURITÉ</h3>
                    <div class="log-terminal" id="security-logs">
                        <div class="log-entry warning">
                            <span class="log-time">[14:25:33]</span>
                            <span class="log-level">[WARNING]</span>
                            <span class="log-message">Tentative d''accès avec badge non reconnu</span>
                        </div>
                        <div class="log-entry info">
                            <span class="log-time">[14:20:15]</span>
                            <span class="log-level">[INFO]</span>
                            <span class="log-message">Système de badgeage redémarré avec succès</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal pour ajouter un employé -->
    <div id="modal-employee" class="modal">
        <div class="modal-content">
            <h3>NOUVEAU PERSONNEL</h3>
            <form id="employee-form">
                <div class="form-group">
                    <label>NOM:</label>
                    <input type="text" name="nom" required class="form-input">
                </div>
                <div class="form-group">
                    <label>PRÉNOM:</label>
                    <input type="text" name="prenom" required class="form-input">
                </div>
                <div class="form-group">
                    <label>BADGE RFID:</label>
                    <input type="text" name="rfid_uid" required class="form-input" placeholder="AA:BB:CC:DD:EE:FF">
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-primary">ENREGISTRER</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">ANNULER</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>
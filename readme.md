# Système de Badgeage ESP32

## Description
Système de badgeage d'employés utilisant un ESP32, un lecteur RFID RC522 et un anneau de 12 LEDs WS2812 pour la gestion des horaires de travail.

## Composants nécessaires
- ESP32 (30 broches)
- Module RFID RC522
- Module CJMCU avec 12 LEDs WS2812

## Fonctionnalités du système
- **Badgeage automatique**: Détection entrée/sortie selon le dernier badgeage
- **Badgeage manuel**: Correction en cas d'oubli avec type et heure spécifiés
- **Identification employés**: Chaque badge RFID unique identifie un salarié
- **Gestion des horaires**: 
  - 4 badgeages par jour (entrée matin, sortie midi, entrée après-midi, sortie soir)
  - Pause déjeuner minimum 1h (correction automatique si < 1h)
  - Temps de travail quotidien: 7h (compteur supplémentaire si dépassement)
- **Rapports**: Affichage des horaires par employé sur une période donnée

## Types de badgeage
1. **Prise de poste matin** (entrée)
2. **Sortie pause déjeuner** 
3. **Retour pause déjeuner** (entrée)
4. **Fin de poste soir**

## Feedback visuel (LEDs)
- **Vert**: Badgeage valide (entrée)
- **Bleu**: Badgeage valide (sortie)  
- **Rouge clignotant**: Employé non reconnu
- **Orange**: Correction automatique appliquée
- **Jaune séquentiel**: Traitement en cours (360ms)

## Performances INSTANTANÉES
- **Vérification locale**: Base de données intégrée dans l'ESP32
- **Zéro latence**: Aucune requête réseau
- **Réponse < 500ms**: Animation + traitement ultra-rapide
- **100% fiable**: Fonctionne toujours, même hors ligne

## Prérequis - Installation
⚠️ **IMPORTANT**: Installer ces bibliothèques dans l'IDE Arduino:
- **MFRC522** (par GithubCommunity)
- **FastLED** (par Daniel Garcia)

## Configuration ESP32
1. Ajouter: `https://dl.espressif.com/dl/package_esp32_index.json`
2. Installer "ESP32 by Espressif Systems"
3. Sélectionner votre carte ESP32

## Documentation complète
Voir `documentation.md` pour:
- Modèle de base de données
- Câblage détaillé
- Code complet avec gestion BDD
- Règles de planning
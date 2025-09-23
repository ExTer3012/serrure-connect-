# Projet Serrure Connectée avec ESP32

## Composants
- ESP32 (30 broches) - utilisation côté 3.3V uniquement
- Module RFID RC522
- Module CJMCU avec 12 LEDs WS2812 (NeoPixel)

## Installation des bibliothèques

### Étapes dans l'IDE Arduino:
1. **Ouvrir le gestionnaire de bibliothèques**: `Outils` → `Gérer les bibliothèques...`
2. **Installer MFRC522**:
   - Rechercher "MFRC522"
   - Installer "MFRC522" par GithubCommunity
3. **Installer FastLED**:
   - Rechercher "FastLED"
   - Installer "FastLED" par Daniel Garcia

### Bibliothèques requises:
- **MFRC522** (version 1.4.10 ou plus récente) - Pour le lecteur RFID
- **FastLED** (version 3.5.0 ou plus récente) - Pour contrôler les LEDs WS2812
- **SPI** (incluse avec Arduino) - Pour la communication SPI

### Alternative - Installation manuelle:
Si le gestionnaire ne fonctionne pas:
1. Télécharger les bibliothèques depuis GitHub:
   - MFRC522: https://github.com/miguelbalboa/rfid
   - FastLED: https://github.com/FastLED/FastLED
2. Extraire dans le dossier `libraries` de votre Arduino IDE

## Schéma de câblage

```
ESP32 (côté 3.3V)       RFID-RC522
------------------      ----------
GPIO 2   <------------>  SDA (SS)
GPIO 4   <------------>  SCK
GPIO 16  <------------>  MOSI
GPIO 17  <------------>  MISO
GPIO 5   <------------>  RST
3.3V     <------------>  3.3V
GND      <------------>  GND

ESP32 (côté 3.3V)       CJMCU (12 LEDs WS2812)
------------------      ----------------------
GPIO 18  <------------>  DIN (Data Input)
3.3V     <------------>  VCC (3.3V)
GND      <------------>  GND
```

## Connexions détaillées

### RFID-RC522 vers ESP32 (côté 3.3V)
| RC522 Pin | ESP32 Pin | Fonction |
|-----------|-----------|----------|
| SDA (SS)  | GPIO 2    | Slave Select |
| SCK       | GPIO 4    | Serial Clock |
| MOSI      | GPIO 16   | Master Out Slave In |
| MISO      | GPIO 17   | Master In Slave Out |
| RST       | GPIO 5    | Reset |
| 3.3V      | 3.3V      | Alimentation |
| GND       | GND       | Masse |

### CJMCU (LEDs WS2812) vers ESP32 (côté 3.3V)
| CJMCU Pin | ESP32 Pin | Fonction |
|-----------|-----------|----------|
| DIN       | GPIO 18   | Signal de données |
| VCC       | 3.3V      | Alimentation 3.3V |
| GND       | GND       | Masse |

## Notes importantes de câblage
- **Pins utilisés**: Tous les GPIO sont du côté 3.3V de l'ESP32 (15 pins disponibles)
- **SPI personnalisé**: Utilisation de pins SPI personnalisés (pas les pins SPI par défaut)
- **Alimentation unique 3.3V**: Tous les composants alimentés depuis le côté 3.3V
- **Limitation des LEDs**: WS2812 moins lumineuses en 3.3V mais fonctionnelles
- **Résistance recommandée**: 330Ω entre GPIO 18 et DIN des LEDs

⚠️ **PINS CÔTÉ 3.3V**: GPIO 2, 4, 5, 12, 13, 14, 15, 16, 17, 18, 19, 21, 22, 23, 3.3V, GND

## Modèle de Base de Données

### Table: employees
```sql
CREATE TABLE employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    rfid_uid VARCHAR(20) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Table: badgeages
```sql
CREATE TABLE badgeages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    type ENUM('entree', 'sortie') NOT NULL,
    heure_reelle DATETIME NOT NULL,
    heure_corrigee DATETIME,
    correction_appliquee BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);
```

### Table: corrections_horaires
```sql
CREATE TABLE corrections_horaires (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    date_travail DATE NOT NULL,
    temps_theorique TIME DEFAULT '07:00:00',
    temps_reel TIME,
    heures_supplementaires TIME DEFAULT '00:00:00',
    pause_corrigee BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);
```

## Code Arduino Complet
```cpp
#include <SPI.h>
#include <MFRC522.h>
#include <FastLED.h>

// Pins côté 3.3V uniquement
#define SS_PIN    2
#define RST_PIN   5
#define LED_PIN   18
#define NUM_LEDS  12
#define SCK_PIN   4
#define MOSI_PIN  16
#define MISO_PIN  17

MFRC522 rfid(SS_PIN, RST_PIN);
CRGB leds[NUM_LEDS];

// Base de données locale des employés (INSTANTANÉ)
struct Employee {
  String uid;
  String nom;
  String type_precedent; // "entree" ou "sortie"
};

Employee employees[] = {
  {"04:2A:3B:4C", "Jean Dupont", "sortie"},
  {"12:34:56:78", "Marie Martin", "sortie"},
  {"AA:BB:CC:DD", "Paul Durand", "entree"},
  // Ajouter vos employés ici
};

const int numEmployees = sizeof(employees) / sizeof(employees[0]);

void setup() {
  Serial.begin(115200);
  Serial.println("Système de badgeage - Démarrage...");
  
  // Initialisation matériel
  SPI.begin(SCK_PIN, MISO_PIN, MOSI_PIN, SS_PIN);
  rfid.PCD_Init();
  FastLED.addLeds<NEOPIXEL, LED_PIN>(leds, NUM_LEDS);
  FastLED.setBrightness(120);
  
  bootAnimation();
  Serial.println("Système prêt - Badgeage instantané activé");
}

void loop() {
  clearLEDs();
  
  if (!rfid.PICC_IsNewCardPresent() || !rfid.PICC_ReadCardSerial()) {
    return;
  }
  
  String cardUID = getCardUID();
  Serial.println("Badge détecté - UID: " + cardUID);
  
  // Animation immédiate - LEDs jaunes une par une
  startProcessingAnimation();
  
  // Vérification INSTANTANÉE locale
  processLocalBadgeage(cardUID);
  
  delay(1500); // Éviter les double-badgeages
  rfid.PICC_HaltA();
  rfid.PCD_StopCrypto1();
}

// Animation rapide - LEDs jaunes une par une
void startProcessingAnimation() {
  clearLEDs();
  
  // Allumer les LEDs jaunes une par une rapidement
  for (int i = 0; i < NUM_LEDS; i++) {
    leds[i] = CRGB::Yellow;
    FastLED.show();
    delay(30); // Délai très court
  }
}

// Traitement LOCAL INSTANTANÉ
void processLocalBadgeage(String cardUID) {
  clearLEDs(); // Effacer les LEDs jaunes
  
  // Rechercher l'employé dans la base locale
  int employeeIndex = -1;
  for (int i = 0; i < numEmployees; i++) {
    if (employees[i].uid == cardUID) {
      employeeIndex = i;
      break;
    }
  }
  
  if (employeeIndex == -1) {
    // Employé non trouvé
    Serial.println("✗ Employé non reconnu");
    employeeNotFoundAnimationFast();
    return;
  }
  
  // Employé trouvé - déterminer le type de badgeage
  String currentType;
  if (employees[employeeIndex].type_precedent == "sortie") {
    currentType = "entree";
    employees[employeeIndex].type_precedent = "entree";
  } else {
    currentType = "sortie";
    employees[employeeIndex].type_precedent = "sortie";
  }
  
  Serial.println("Employé: " + employees[employeeIndex].nom);
  Serial.println("Type: " + currentType);
  
  // Animation immédiate selon le type
  if (currentType == "entree") {
    Serial.println("✓ Entrée enregistrée");
    entreeAnimationFast(false);
  } else {
    Serial.println("✓ Sortie enregistrée");
    sortieAnimationFast(false);
  }
}

// Animations rapides et courtes
void entreeAnimationFast(bool correction) {
  CRGB color = correction ? CRGB::Orange : CRGB::Green;
  
  // Allumage instantané
  for (int i = 0; i < NUM_LEDS; i++) {
    leds[i] = color;
  }
  FastLED.show();
  delay(600);
  
  // Un clignotement rapide
  clearLEDs();
  delay(100);
  for (int i = 0; i < NUM_LEDS; i++) {
    leds[i] = color;
  }
  FastLED.show();
  delay(300);
}

void sortieAnimationFast(bool correction) {
  CRGB color = correction ? CRGB::Orange : CRGB::Blue;
  
  // Allumage instantané
  for (int i = 0; i < NUM_LEDS; i++) {
    leds[i] = color;
  }
  FastLED.show();
  delay(600);
  
  // Pulsation rapide
  for (int brightness = 255; brightness >= 150; brightness -= 35) {
    for (int i = 0; i < NUM_LEDS; i++) {
      if (correction) {
        leds[i] = CRGB(brightness, brightness/2, 0);
      } else {
        leds[i] = CRGB(0, 0, brightness);
      }
    }
    FastLED.show();
    delay(80);
  }
  for (int brightness = 150; brightness <= 255; brightness += 35) {
    for (int i = 0; i < NUM_LEDS; i++) {
      if (correction) {
        leds[i] = CRGB(brightness, brightness/2, 0);
      } else {
        leds[i] = CRGB(0, 0, brightness);
      }
    }
    FastLED.show();
    delay(80);
  }
}

void employeeNotFoundAnimationFast() {
  // Clignotement rouge ultra rapide
  for (int blink = 0; blink < 4; blink++) {
    for (int i = 0; i < NUM_LEDS; i++) {
      leds[i] = CRGB::Red;
    }
    FastLED.show();
    delay(150);
    
    clearLEDs();
    delay(150);
  }
}

String getCardUID() {
  String uid = "";
  for (byte i = 0; i < rfid.uid.size; i++) {
    if (i > 0) uid += ":";
    if (rfid.uid.uidByte[i] < 0x10) uid += "0";
    uid += String(rfid.uid.uidByte[i], HEX);
  }
  uid.toUpperCase();
  return uid;
}

void bootAnimation() {
  for (int i = 0; i < NUM_LEDS; i++) {
    leds[i] = CRGB::Purple;
    FastLED.show();
    delay(80);
  }
  clearLEDs();
}

void clearLEDs() {
  for (int i = 0; i < NUM_LEDS; i++) {
    leds[i] = CRGB::Black;
  }
  FastLED.show();
}
```

## Règles de Planning

### Temps de travail
- **Journée standard**: 7 heures
- **Pause déjeuner**: 1 heure minimum
- **Heures supplémentaires**: Comptabilisées au-delà de 7h

### Corrections automatiques
- **Pause < 1h**: Extension automatique à 1h
- **Oubli de badgeage**: Saisie manuelle avec heure corrigée
- **Double badgeage**: Ignoré (délai de 2 secondes)

### Feedback visuel
- **Vert**: Entrée normale
- **Bleu**: Sortie normale  
- **Orange**: Correction appliquée
- **Rouge clignotant**: Employé non reconnu
- **Jaune séquentiel**: Traitement en cours (360ms)

## Avantages du système local
- **INSTANTANÉ**: Aucune latence réseau
- **Fiable**: Fonctionne toujours, même hors ligne
- **Simple**: Base de données intégrée dans l'ESP32
- **Rapide**: Réponse en moins de 500ms

## Fonctionnalités Web (PHP/MySQL)

### Interface de gestion
- Ajout/modification employés
- Badgeage manuel en cas d'oubli
- Rapports d'horaires par employé
- Statistiques et export Excel

### API Endpoints
- `POST /badgeage.php?action=badge` - Enregistrer badgeage
- `GET /rapports.php?employee=X&debut=DATE&fin=DATE` - Rapport employé
- `POST /manuel.php` - Badgeage manuel

## Nouvelles fonctionnalités du code
- **Pins côté 3.3V**: Tous les GPIO utilisés sont du même côté de l'ESP32
- **SPI personnalisé**: Configuration SPI avec pins spécifiques côté 3.3V
- **Gestion des UIDs autorisés**: Liste configurable des cartes autorisées
- **Feedback visuel différencié**: Vert pour accès autorisé, rouge pour refusé
- **Animations**: Démarrage, clignotement, pulsation
- **Feedback série**: Messages détaillés dans le moniteur série
- **Structure modulaire**: Fonctions séparées pour chaque animation
- **Luminosité adaptée**: Réglage optimisé pour fonctionnement en 3.3V

## Configuration
1. **Vérification des pins**: Tous les GPIO utilisés (2, 4, 5, 16, 17, 18) sont côté 3.3V
2. **Remplacer les UIDs**: Modifiez le tableau `authorizedUIDs[]` avec vos vraies cartes
3. **Ajouter des cartes**: Utilisez le moniteur série pour voir les UIDs des nouvelles cartes
4. **Personnaliser les animations**: Modifiez les fonctions d'animation selon vos préférences
5. **Ajuster la luminosité**: Modifier `setBrightness()` si nécessaire (max 255)

## Fonctionnement
1. Le système initialise le lecteur RFID et les LEDs au démarrage
2. En boucle, il vérifie si une carte RFID est présente
3. Quand une carte est détectée, toutes les LEDs s'allument en vert pendant 1 seconde
4. Les LEDs s'éteignent ensuite automatiquement en attendant la prochaine lecture

## Dépannage
- **Vérification des pins**: S'assurer que tous les fils sont connectés côté 3.3V uniquement
- **LEDs faibles**: Normal avec 3.3V, augmenter la luminosité dans le code (jusqu'à 255)
- **LEDs ne s'allument pas**: Vérifier GPIO 18 et alimentation 3.3V
- **RFID ne fonctionne pas**: Vérifier les connexions SPI personnalisées (GPIO 2, 4, 16, 17, 5)
- **Signal instable**: Ajouter une résistance de 330Ω sur la ligne de données des LEDs
- **SPI ne fonctionne pas**: Vérifier que les pins SPI personnalisés sont bien configurés
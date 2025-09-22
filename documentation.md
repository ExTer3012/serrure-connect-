# Projet Serrure Connectée avec ESP32

## Composants
- ESP32
- Module RFID RC522
- Module CJMCU avec 12 LEDs WS2812

## Connexions
### RFID-RC522 vers ESP32
- SDA (SS) -> GPIO 5
- SCK -> GPIO 18
- MOSI -> GPIO 23
- MISO -> GPIO 19
- GND -> GND
- RST -> GPIO 27
- 3.3V -> 3.3V

### CJMCU (LEDs) vers ESP32
- DIN -> GPIO 12
- GND -> GND
- 5V -> 5V

## Code Arduino
```cpp
#include <SPI.h>
#include <MFRC522.h>
#include <FastLED.h>

#define SS_PIN    5
#define RST_PIN   27
#define LED_PIN   12
#define NUM_LEDS  12

MFRC522 rfid(SS_PIN, RST_PIN);
CRGB leds[NUM_LEDS];

void setup() {
  Serial.begin(115200);
  SPI.begin();
  rfid.PCD_Init();
  FastLED.addLeds<NEOPIXEL, LED_PIN>(leds, NUM_LEDS);
  FastLED.setBrightness(50);
}

void loop() {
  // Réinitialiser les LEDs
  for(int i = 0; i < NUM_LEDS; i++) {
    leds[i] = CRGB::Black;
  }
  FastLED.show();

  // Vérifier s'il y a une nouvelle carte
  if (!rfid.PICC_IsNewCardPresent() || !rfid.PICC_ReadCardSerial()) {
    return;
  }

  // Si une carte est détectée, allumer toutes les LEDs en vert
  for(int i = 0; i < NUM_LEDS; i++) {
    leds[i] = CRGB::Green;
  }
  FastLED.show();
  
  delay(1000); // Garder les LEDs allumées pendant 1 seconde
  
  rfid.PICC_HaltA();
  rfid.PCD_StopCrypto1();
}
```

## Fonctionnement
1. Le système initialise le lecteur RFID et les LEDs au démarrage
2. En boucle, il vérifie si une carte RFID est présente
3. Quand une carte est détectée, toutes les LEDs s'allument en vert pendant 1 seconde
4. Les LEDs s'éteignent ensuite automatiquement en attendant la prochaine lecture
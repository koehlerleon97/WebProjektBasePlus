

## **Custom WordPress Theme (Vite & SASS Workflow)**

  

Ein modernes, hochperformantes WordPress-Theme mit einem professionellen Frontend-Workflow. Dieses Projekt nutzt Vite für ein blitzschnelles JavaScript-Development (HMR), SASS für skalierbares Styling und Docker für eine konsistente Entwicklungsumgebung.

  

## Tech-Stack

*Backend*: PHP, WordPress
*Frontend-Framework*: Bootstrap 5
*CSS-Präprozessor*: SASS (via npm)
*Build-Tool / Bundler*: Vite (ermöglicht Hot Module Replacement für JS/CSS)
*Bibliotheken*: Swiper.js (für Touch-gesteuerte Karussells)
*Containerisierung*: Docker & Docker Compose

  

## Voraussetzungen

Bevor du beginnst, stelle bitte sicher, dass du folgende Software installiert hast:

 - Docker & Docker Compose   
 - Node.js (LTS-Version empfohlen)
 - npm (wird mit Node.js installiert)

  

## Einrichtung & Start

1. ***Umgebung aufsetzen***

	Das Projekt ist containerisiert, um eine identische Umgebung für alle Entwickler zu gewährleisten. Um die lokale Umgebung zu starten, führe diesen Befehl im Hauptverzeichnis aus:

		docker-compose up -d

	Dies startet die WordPress-Instanz sowie die MariaDB-Datenbank im Hintergrund.

  

2. ***Abhängigkeiten installieren***

	Installiere alle Frontend-Abhängigkeiten (Bootstrap, SASS, Vite, Swiper.js etc.):
		

	    npm install

3. ***Workflow***

	*Development-Modus (Hot Module Replacement)*

		

    Um Änderungen an JavaScript oder SASS in Echtzeit ohne manuellen Refresh zu sehen, starte den Vite-Dev-Server:
    
		npm run dev

	Vite stellt eine Verbindung zum Vite-Client in WordPress her und lädt geänderte Dateien sofort nach (HMR).

  

	*Production Build*

	Um alle Assets für den Live-Einsatz zu kompilieren (SASS zu CSS optimieren, JS bündeln, Dateien versionieren), führe aus:
		
		npm run build

	Dies generiert einen optimierten dist/-Ordner innerhalb des Themes mit bereinigten Dateien.*

  

## Projektstruktur

Die Architektur trennt strikt zwischen den Quellcode-Dateien (Development) und den kompilierten Dateien (Production):

  

├── src/ # Quellcode für Frontend-Entwicklung

│ ├── js/ # JavaScript Entry Points (main.js)

│ └── scss/ # SASS Architektur (Abstracts, Components, Layout, Utils)

├── wp-content/ # WordPress Core & Content

│ └── themes/

│ └── mein-projekt/ # Aktuelles Theme

│ ├── assets/ # Kompilierte Dateien (CSS/JS) & Bilder

│ ├── template-parts/ # Modulare PHP-Komponenten (Header, Footer, Sections)

│ ├── functions.php # Theme-Setup & Asset Enqueuing

│ └── index.php # Haupttemplate

├── dist/ # Kompilierte Production-Assets (erstellt durch Vite)

├── docker-compose.yml # Docker-Orchestrierung

└── package.json # Abhängigkeiten & Build-Skripte

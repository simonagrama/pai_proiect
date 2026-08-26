# 🗺️ Interactive Web Dashboard & Geospatial Mapping

Aplicație web interactivă de tip Full-Stack cu sistem securizat de autentificare a utilizatorilor și afișare de date geospațiale în timp real pe o hartă interactivă. Proiectul include de asemenea secțiuni dedicate pentru portofoliu și vizualizare dinamică a fișierelor de documentație (PDF/ZIP).

---

## 🛠️ Tehnologii Utilizate

* **Backend:** PHP (arhitectură bazată pe sesiuni și extensia `mysqli`)
* **Bază de date:** MySQL / MariaDB (gestionată prin phpMyAdmin)
* **Frontend:** HTML5, CSS3, JavaScript (Flexbox, pop-up-uri dinamice)
* **Geospatial & Hărți:** Leaflet JS (interfață de cartografiere OpenStreetMap/Google Maps)

---

## ✨ Funcționalități Cheie

### 1. 🔐 Autentificare & Securitate (Login & Register)
* **Securizare parole:** Parolele sunt criptate și stocate folosind `password_hash()` și verificate prin `password_verify()`.
* **Managementul sesiunilor:** Protecție pe rute utilizând variabile de sesiune PHP (`$_SESSION`).
* **Tratare erori & Validare:** Prevenirea duplicării utilizatorilor cu alerte JavaScript dinamice.

### 2. 📍 Hartă Geospațială Interactivă
* Preluare dinamică a coordonatelor (`lat`, `longi`) din tabela `points` a bazei de date.
* Randare markeri pe hartă cu etichete/descrieri customizate.

### 3. 📄 Vizualizare Documente & Portofoliu
* **Secțiune CV Multi-limbă:** Vizualizare PDF integrată responsiv (full-height `iframe`) cu selector de limbă (RO / EN).
* **Centru Proiecte:** Carduri interactive de proiecte cu previzualizare imagini și descărcare documentație tehnică (format `.pdf` și `.zip`).

---

## 🗂️ Structura Proiectului

```text
pai_proiect/
├── config.php          # Conexiune la baza de date MySQL
├── login.php           # Logica backend pentru login & înregistrare
├── login_view.php      # Interfața vizuală de autentificare
├── google_maps.php     # Controller pentru afișarea hărții
├── maps_view.php       # Interfața hărții interactive
├── cv.php              # Secțiunea CV (suport multi-limbă)
├── proiecte.php        # Secțiunea de afișare a portofoliului
├── logout.php          # Distrugerea sesiunii curente
├── Imagini/            # Imagini și diagrame folosite în CV
└── PDF_documente/      # Documentația tehnică și CV-urile în format PDF/ZIP

```

---

## ⚙️ Instalare și Rulare Locală

1. **Clonarea repozitoriului:**
   ```bash
   git clone [https://github.com/simonagrama/pai_proiect.git](https://github.com/simonagrama/pai_proiect.git)
    ```

2. **Configurarea Mediului Local:**

* Porniți modulul Apache și MySQL în XAMPP / WAMP.

* Copiați folderul proiectului în directorul htdocs (XAMPP) sau www (WAMP).

3. **Importul Bazei de Date:**

* Deschideți http://localhost/phpmyadmin.

* Creați baza de date pai_proiect.

* Creați tabelele users și points conform structurii:

* * users: ID, user, password

* * points: ID, lat, longi, description

* Accesarea Aplicației:

* * Deschideți în browser: http://localhost/pai_proiect/login_view.php

---

## 👤 Autor

* **Simona Grama**

* Facultatea de Inginerie Electrică și Știința Calculatoarelor (IESC)

* Tehnologii și Sisteme de Telecomunicații

* Universitatea Transilvania din Brașov

---



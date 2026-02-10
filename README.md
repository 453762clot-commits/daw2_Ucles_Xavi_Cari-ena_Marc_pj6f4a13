# Projecte Gestió Empresa - Grup 9

Aquest projecte ha estat desenvolupat seguint les especificacions de la Fase 4 - Activitat 13.

## Estructura del Projecte
- `app/`: Conté tot el codi font PHP, CSS i components.
  - `admin/`: Funcionalitats exclusives per a administradors.
  - `treballador/`: Funcionalitats exclusives per a treballadors.
  - `config/`: Connexió a DB i gestió de sessions/autorització.
  - `css/`: Estils premium amb disseny modern i efectes de vidre.
  - `components/`: Peces reutilitzables com la capçalera.
- `sql/`: Scripts per a la creació de la base de dades i usuaris.
- `Dockerfile` & `docker-compose.yml`: Configuració per al desplegament amb Docker.

## Instruccions per al Desplegament

### Opció A: Amb Vagrant (Recomanat)
Si teniu Vagrant i VirtualBox instal·lats, només cal:
1. Dins de la carpeta `Empresa`, executeu:
   ```bash
   vagrant up
   ```
2. La màquina es configurarà sola (instalarà Debian 12, Docker i aixecarà el projecte).
3. Accediu a: `https://192.168.56.10` o `https://localhost:8443`.

### Opció B: Amb Docker Directament
1. Assegureu-vos de tenir Docker instal·lat.
2. Dins de la carpeta `Empresa`, executeu:
   ```bash
   docker-compose up --build -d
   ```
3. L'aplicació estarà disponible a:
   - `https://localhost`

## Credencials per defecte (Admin)
- **Usuari:** `admin1`
- **Contrasenya:** `Admin123!`

## Característiques Implementades
- **Seguretat:** Sessions protegides, HTTPS, contrasenyes segures (hash) i autorització per rols.
- **Mètodes HTTP:** Implementació de "Method Spoofing" per a mètodes PUT i DELETE.
- **Informes:** Generació de PDFs amb DomPDF per a llistats i fitxes individuals.
- **Disseny:** Interfície "Premium" amb Google Fonts (Outfit) i efectes moderns.
- **Tecnologia:** PHP 8.2, MySQLi, Docker i Git.

---
*Escola del Clot - DAW PJ6 - 2026*

# Calcolatore Statistico e Ordinamento Numeri con Storico MySQL (PHP)

Web application didattica in **PHP** e **MySQL** (MySQLi ad oggetti) per l'inserimento di fino a 10 numeri (escludendo `0`), il calcolo di operazioni statistiche selezionabili, l'ordinamento dell'array, il salvataggio tramite *Prepared Statements* e la visualizzazione dello storico delle ultime 5 elaborazioni.

Riferimento grafico: `ModuloRaccolta_DB.png`.

## Struttura del progetto

* `connessione.php` — connessione al database `scuola_db` tramite `new mysqli` con charset `utf8mb4` e gestione errori con `try / catch (mysqli_sql_exception $e)` senza esporre dettagli tecnici.
* `modulo.php` — form `GET` verso `risposta.php` con 10 campi `num[]`, checkbox operazioni, radio button ordinamento (con preselezione da cookie `ultimo_ordinamento`), validazione JS `onsubmit` e tabella delle ultime 5 elaborazioni.
* `risposta.php` — validazione/filtro dei numeri (`is_numeric()`, scarto `0`), salvataggio cookie `ultimo_ordinamento` (1 ora, path `/`), calcolo statistiche, ordinamento (`sort` / `rsort`), salvataggio con `prepare()` + `bind_param()`, output in campi `readonly` e link di ritorno a `modulo.php`.
* `code.css` — foglio di stile per `.centra`, `fieldset`/`legend`, `.input-container`, `.input-container2`, pulsanti, tabella storico e layout responsive.
* `ModuloRaccolta_DB.png` — riferimento grafico del layout atteso.

## Database (phpMyAdmin)

```sql
CREATE DATABASE IF NOT EXISTS scuola_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE scuola_db;

CREATE TABLE elaborazioni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numeri_inseriti VARCHAR(255) NOT NULL,
    ordinamento INT NOT NULL,
    somma DECIMAL(10,2) DEFAULT NULL,
    prodotto DECIMAL(15,2) DEFAULT NULL,
    media DECIMAL(10,2) DEFAULT NULL,
    minimo DECIMAL(10,2) DEFAULT NULL,
    massimo DECIMAL(10,2) DEFAULT NULL,
    data_ora DATETIME DEFAULT CURRENT_TIMESTAMP
);
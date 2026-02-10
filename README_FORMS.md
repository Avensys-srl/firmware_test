# Gestione moduli test firmware

## Flusso attuale
- `index.php`: schermata principale con lista report salvati e avvio nuovo report.
- `report.php`: compilazione modulo, salvataggio/caricamento da file JSON, stampa PDF.
- `config/forms.php`: registro moduli disponibili.
- `data/reports/<modulo>/`: archivio file report (`*.json`).

## Aggiungere un nuovo modulo
1. Aggiungi una nuova chiave in `config/forms.php` con:
   - `name`
   - `title`
   - `hint`
   - `storage_dir`
2. Duplica `report.php` in un file dedicato al nuovo modulo se la struttura campi/checklist cambia.
3. Punta i link della home al nuovo file (oppure estendi `report.php` per switch dinamico del template).

## Compatibilita
- Codice compatibile con PHP 7.2.x.
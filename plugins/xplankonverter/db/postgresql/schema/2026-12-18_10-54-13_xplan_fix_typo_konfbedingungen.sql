BEGIN;
UPDATE xplankonverter.konformitaetsbedingungen
SET bezeichnung = 'Relation auf Präsentationsobjekte'
WHERE bezeichnung = 'g Relation auf Präsentationsobjekte';
COMMIT;

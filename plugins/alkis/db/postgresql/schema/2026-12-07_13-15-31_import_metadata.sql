BEGIN;

ALTER TABLE alkis.import
    ADD COLUMN portion_datum timestamp,
    ADD COLUMN portion_nummer integer,
    ADD COLUMN portion_gesamtzahl integer,
    ADD COLUMN letzte_abgabeart integer,
    ADD COLUMN profilkennung text,
    ADD COLUMN abgabeintervall_beginn timestamp,
    ADD COLUMN abgabeintervall_ende timestamp;

COMMIT;

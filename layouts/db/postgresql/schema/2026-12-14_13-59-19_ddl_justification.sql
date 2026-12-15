BEGIN;

ALTER TABLE kvwmap.ddl_elemente ADD COLUMN justification varchar(6) NOT NULL DEFAULT 'left';

ALTER TABLE kvwmap.druckfreitexte ADD COLUMN justification varchar(6) NOT NULL DEFAULT 'left';

UPDATE kvwmap.ddl_elemente
SET justification = 'full'
WHERE width IS NOT NULL;

UPDATE kvwmap.druckfreitexte
SET justification = 'full'
WHERE width IS NOT NULL;

UPDATE kvwmap.ddl_elemente
SET justification = 'right'
WHERE xpos < 0;

UPDATE kvwmap.druckfreitexte
SET justification = 'right'
WHERE posx < 0;

COMMIT;

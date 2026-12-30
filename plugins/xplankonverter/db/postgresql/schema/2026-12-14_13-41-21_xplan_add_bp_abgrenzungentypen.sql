BEGIN;
/* 
-- As types cannot be altered in transaction blocks, type has to be changed, type dropped, new type created and tables changed back
*/
ALTER TABLE xplan_gml.bp_nutzungsartengrenze ALTER COLUMN typ TYPE text;


DROP TYPE xplan_gml.bp_abgrenzungentypen;
CREATE TYPE xplan_gml.bp_abgrenzungentypen AS ENUM
    ('1000', '2000', '9999');

ALTER TABLE xplan_gml.bp_nutzungsartengrenze ALTER COLUMN typ TYPE xplan_gml.bp_abgrenzungentypen USING typ::xplan_gml.bp_abgrenzungentypen;

COMMIT;
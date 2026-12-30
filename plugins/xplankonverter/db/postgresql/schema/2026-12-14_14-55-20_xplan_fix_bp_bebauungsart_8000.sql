BEGIN;

/* 
-- As types cannot be altered in transaction blocks, type has to be changed, type dropped, new type created and tables changed back
*/
ALTER TABLE xplan_gml.bp_besonderernutzungszweckflaeche ALTER COLUMN bebauungsart TYPE text;
ALTER TABLE xplan_gml.bp_ueberbaubaregrundstuecksflaeche ALTER COLUMN bebauungsart TYPE text;
ALTER TABLE xplan_gml.bp_wohngebaeudeflaeche ALTER COLUMN bebauungsart TYPE text;
ALTER TABLE xplan_gml.bp_gemeinbedarfsflaeche ALTER COLUMN bebauungsart TYPE text;
ALTER TABLE xplan_gml.bp_baugebietsteilflaeche ALTER COLUMN bebauungsart TYPE text;



DROP TYPE xplan_gml.bp_bebauungsart;
CREATE TYPE xplan_gml.bp_bebauungsart AS ENUM
    ('1000', '2000', '3000', '4000', '5000', '6000', '7000', '8000');

ALTER TABLE xplan_gml.bp_besonderernutzungszweckflaeche ALTER COLUMN bebauungsart TYPE xplan_gml.bp_bebauungsart USING bebauungsart::xplan_gml.bp_bebauungsart;
ALTER TABLE xplan_gml.bp_ueberbaubaregrundstuecksflaeche ALTER COLUMN bebauungsart TYPE xplan_gml.bp_bebauungsart USING bebauungsart::xplan_gml.bp_bebauungsart;
ALTER TABLE xplan_gml.bp_wohngebaeudeflaeche ALTER COLUMN bebauungsart TYPE xplan_gml.bp_bebauungsart USING bebauungsart::xplan_gml.bp_bebauungsart;
ALTER TABLE xplan_gml.bp_gemeinbedarfsflaeche ALTER COLUMN bebauungsart TYPE xplan_gml.bp_bebauungsart USING bebauungsart::xplan_gml.bp_bebauungsart;
ALTER TABLE xplan_gml.bp_baugebietsteilflaeche ALTER COLUMN bebauungsart TYPE xplan_gml.bp_bebauungsart USING bebauungsart::xplan_gml.bp_bebauungsart;

COMMIT;

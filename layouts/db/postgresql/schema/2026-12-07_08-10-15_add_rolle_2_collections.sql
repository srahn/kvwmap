BEGIN;
  ALTER TABLE kvwmap.collections ADD COLUMN stelle_id integer;
  ALTER TABLE kvwmap.collections ADD COLUMN user_id integer;
  ALTER TABLE kvwmap.collections ADD COLUMN status int2 NOT NULL DEFAULT 1;
  ALTER TABLE kvwmap.collections ADD CONSTRAINT collections_rolle_fk FOREIGN KEY (stelle_id, user_id) REFERENCES kvwmap.rolle(stelle_id, user_id) ON UPDATE CASCADE ON DELETE CASCADE;

  ALTER TABLE kvwmap.collection_groups ADD COLUMN stelle_id integer;
  ALTER TABLE kvwmap.collection_groups ADD COLUMN user_id integer;
  ALTER TABLE kvwmap.collection_groups ADD COLUMN status int2 NOT NULL DEFAULT 1;
  ALTER TABLE kvwmap.collection_groups ADD CONSTRAINT collection_groups_rolle_fk FOREIGN KEY (stelle_id, user_id) REFERENCES kvwmap.rolle(stelle_id, user_id) ON UPDATE CASCADE ON DELETE CASCADE;

  ALTER TABLE kvwmap.collection_layer ADD COLUMN stelle_id integer;
  ALTER TABLE kvwmap.collection_layer ADD COLUMN user_id integer;
  ALTER TABLE kvwmap.collection_layer ADD COLUMN aktivstatus int2 NOT NULL DEFAULT 1;
  ALTER TABLE kvwmap.collection_layer ADD COLUMN querystatus int2 NOT NULL DEFAULT 0;
  ALTER TABLE kvwmap.collection_layer ADD COLUMN gle_view int2 NOT NULL DEFAULT 0;
  ALTER TABLE kvwmap.collection_layer ADD COLUMN showclasses int2 NOT NULL DEFAULT 1;
  ALTER TABLE kvwmap.collection_layer ADD COLUMN labelitem varchar(100);
  ALTER TABLE kvwmap.collection_layer ADD CONSTRAINT collection_layer_rolle_fk FOREIGN KEY (stelle_id, user_id) REFERENCES kvwmap.rolle(stelle_id, user_id) ON UPDATE CASCADE ON DELETE CASCADE;
COMMIT;
USE recipe_sharing;

ALTER TABLE recipes
    ADD COLUMN image_path VARCHAR(255) NULL AFTER prep_time;

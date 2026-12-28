SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- custom_field_value: one value per field, source, entity and repeater row
-- ---------------------------------------------------------------------

ALTER TABLE `custom_field_value` ADD INDEX `idx_cfv_custom_field` (`custom_field_id`);
ALTER TABLE `custom_field_value` DROP INDEX `uq_cfv_field_source`;
ALTER TABLE `custom_field_value` ADD UNIQUE INDEX `uq_cfv_field_source` (`custom_field_id`, `source`, `source_id`, `repeater_row_id`);
ALTER TABLE `custom_field_value` DROP INDEX `idx_cfv_custom_field`;

SET FOREIGN_KEY_CHECKS = 1;

ALTER TABLE `ptl_level_4`
    ADD COLUMN `status_posisi_dokumen` VARCHAR(200) NULL DEFAULT NULL
    AFTER `workflow_status`;

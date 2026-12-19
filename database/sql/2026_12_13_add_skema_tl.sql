ALTER TABLE ptl_level_4_setoran
    ADD COLUMN skema_tl ENUM('setoran','perbaikan','termin','dokumen') NULL DEFAULT NULL AFTER jenis;

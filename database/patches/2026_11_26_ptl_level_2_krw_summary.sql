-- SiRekap-TL stores monetary allocations on ptl_level_3 (per satker).
-- Run once against the sirekap database. The UPDATE rebuilds level 2 summaries
-- from active satker allocations after the new KRW summary fields are added.
ALTER TABLE `ptl_level_2`
    ADD COLUMN `rekomendasi_nilai_krw` DECIMAL(16,2) NOT NULL DEFAULT 0 AFTER `rekomendasi_nilai_euro`,
    ADD COLUMN `nilai_ss_krw` DECIMAL(16,2) NOT NULL DEFAULT 0 AFTER `nilai_ss_eu`;

UPDATE `ptl_level_3`
SET `is_setoran` = IF(COALESCE(`nilai_rekomendasi_idr`,0) + COALESCE(`nilai_rekomendasi_usd`,0) + COALESCE(`nilai_rekomendasi_eu`,0) + COALESCE(`nilai_rekomendasi_krw`,0) > 0, 'ya', 'tidak')
WHERE `is_active` = 1;

UPDATE `ptl_level_2` AS r
LEFT JOIN (
    SELECT `id_rekomendasi`,
        SUM(COALESCE(`nilai_rekomendasi_idr`, 0)) AS `idr`,
        SUM(COALESCE(`nilai_rekomendasi_usd`, 0)) AS `usd`,
        SUM(COALESCE(`nilai_rekomendasi_eu`, 0)) AS `euro`,
        SUM(COALESCE(`nilai_rekomendasi_krw`, 0)) AS `krw`,
        SUM(COALESCE(`nilai_ss_idr`, 0)) AS `ss_idr`,
        SUM(COALESCE(`nilai_ss_usd`, 0)) AS `ss_usd`,
        SUM(COALESCE(`nilai_ss_eu`, 0)) AS `ss_euro`,
        SUM(COALESCE(`nilai_ss_krw`, 0)) AS `ss_krw`
    FROM `ptl_level_3`
    WHERE `is_active` = 1
    GROUP BY `id_rekomendasi`
) AS p ON p.`id_rekomendasi` = r.`id`
SET r.`rekomendasi_nilai_idr` = COALESCE(p.`idr`, 0),
    r.`rekomendasi_nilai_usd` = COALESCE(p.`usd`, 0),
    r.`rekomendasi_nilai_euro` = COALESCE(p.`euro`, 0),
    r.`rekomendasi_nilai_krw` = COALESCE(p.`krw`, 0),
    r.`nilai_ss_idr` = COALESCE(p.`ss_idr`, 0),
    r.`nilai_ss_usd` = COALESCE(p.`ss_usd`, 0),
    r.`nilai_ss_eu` = COALESCE(p.`ss_euro`, 0),
    r.`nilai_ss_krw` = COALESCE(p.`ss_krw`, 0),
    r.`is_setoran` = IF(COALESCE(p.`idr`,0) + COALESCE(p.`usd`,0) + COALESCE(p.`euro`,0) + COALESCE(p.`krw`,0) > 0, 'ya', 'tidak');

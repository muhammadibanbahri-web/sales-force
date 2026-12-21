-- ============================================================================
-- Update Master Harga & Stock TCO (External Memo TAM Dec 2026 + Foto Display KC)
-- dan Update Stock Cabang GR Merchandise (Foto Display Tunas Kircon)
-- Target Database: u253557905_db_sales (Sales Force / SFT)
-- ============================================================================

START TRANSACTION;

-- ============================================================================
-- 1. TCO MODELS BARU (Memo Dec 2026)
-- ============================================================================
INSERT INTO `tco_models` (`name`, `pdfPage`)
SELECT 'LC FJ', 2 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `tco_models` WHERE `name` = 'LC FJ');

INSERT INTO `tco_models` (`name`, `pdfPage`)
SELECT 'bZ4X Touring', 12 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `tco_models` WHERE `name` = 'bZ4X Touring');

SET @model_lcfj = (SELECT id FROM `tco_models` WHERE `name` = 'LC FJ' LIMIT 1);
SET @model_bz4x_tour = (SELECT id FROM `tco_models` WHERE `name` = 'bZ4X Touring' LIMIT 1);

-- ============================================================================
-- 2. UPDATE HARGA TCO PER DECEMBER 2026 (tco_items)
-- ============================================================================

-- 2A. Innova Zenix (model_id = 1)
UPDATE `tco_items` SET `price`='Rp 950,000', `price_tpos`='Rp 558,122', `price_tls`='Rp 684,000' WHERE `model_id`=1 AND `part_number`='45802TA560';
UPDATE `tco_items` SET `price`='Rp 420,000', `price_tpos`='Rp 233,075', `price_tls`='Rp 283,500' WHERE `model_id`=1 AND `part_number`='64102TA560';
UPDATE `tco_items` SET `price`='Rp 2,000,000', `price_tpos`='Rp 1,261,261', `price_tls`='Rp 1,261,261' WHERE `model_id`=1 AND `part_number`='P51700KA0S';
UPDATE `tco_items` SET `price`='Rp 2,504,000', `price_tpos`='Rp 1,579,099', `price_tls`='Rp 1,579,099' WHERE `model_id`=1 AND `part_number`='P52800KA05';
UPDATE `tco_items` SET `price`='Rp 2,699,000', `price_tpos`='Rp 1,821,825', `price_tls`='Rp 1,821,825', `part_number`='P56A30KA0V01' WHERE `model_id`=1 AND `part_number`='PC6A30K01FA1';
UPDATE `tco_items` SET `price`='Rp 5,949,000', `price_tpos`='Rp 3,751,622', `price_tls`='Rp 3,751,622' WHERE `model_id`=1 AND `part_number`='P51540KA2D11';
UPDATE `tco_items` SET `price`='Rp 5,999,000', `price_tpos`='Rp 3,783,153', `price_tls`='Rp 3,783,153' WHERE `model_id`=1 AND `part_number`='P51560KA0X11';
UPDATE `tco_items` SET `price`='Rp 5,949,000', `price_tpos`='Rp 3,751,623', `price_tls`='Rp 3,751,623' WHERE `model_id`=1 AND `part_number`='P51580KA2011';
UPDATE `tco_items` SET `price`='Rp 350,000', `price_tpos`='Rp 220,721', `price_tls`='Rp 220,721' WHERE `model_id`=1 AND `part_number` LIKE '%P55040KA3N%';

-- Tambah Part Baru Zenix: TPMS Innova Zenix, Set (W3 Dec 2026) & Side Visor
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 1, 'TPMS Innova Zenix, Set (W3 Des 2026)', 'P59260KA01', 'fa-solid fa-gauge-high', 'Safety', 'Rp 899,000', 'Rp 647,280', '-', 'G Gas, V Gas, G Hv, V Hv', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=1 AND `part_number`='P59260KA01');

INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 1, 'Side Visor', 'P51620KA1C', 'fa-solid fa-cloud-sun', 'Exterior', 'Rp 499,000', 'Rp 336,825', 'Rp 336,825', 'G Gas, V Gas, G Hv, V Hv, Q Hv, Modellista', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=1 AND `part_number`='P51620KA1C');

-- 2B. Innova Reborn (model_id = 2)
UPDATE `tco_items` SET `price`='Rp 2,124,000', `price_tpos`='Rp 1,338,120', `price_tls`='Rp 1,338,120' WHERE `model_id`=2 AND `name` LIKE 'Luxury Package%';
UPDATE `tco_items` SET `price`='Rp 3,023,000', `price_tpos`='Rp 1,904,490', `price_tls`='Rp 1,904,490' WHERE `model_id`=2 AND `name` LIKE 'Full Package%';
UPDATE `tco_items` SET `price`='Rp 899,000', `price_tpos`='Rp 552,410', `price_tls`='Rp 566,370' WHERE `model_id`=2 AND `part_number`='45801TA591';
UPDATE `tco_items` SET `price`='Rp 1,499,000', `price_tpos`='Rp 932,370', `price_tls`='Rp 944,370' WHERE `model_id`=2 AND `part_number`='41101TA591';
UPDATE `tco_items` SET `price`='Rp 350,000', `price_tpos`='Rp 208,500', `price_tls`='Rp 220,500' WHERE `model_id`=2 AND `part_number`='P51580KA07';

-- 2C. Calya (model_id = 3)
UPDATE `tco_items` SET `price`='Rp 2,058,000', `price_tpos`='Rp 1,389,150', `price_tls`='Rp 1,389,150' WHERE `model_id`=3 AND `name` LIKE 'Lux Package%';
UPDATE `tco_items` SET `price`='Rp 1,825,000', `price_tpos`='Rp 1,262,250', `price_tls`='Rp 1,262,250' WHERE `model_id`=3 AND `name` LIKE 'Stylish Package%';
UPDATE `tco_items` SET `price`='Rp 950,000', `price_tpos`='Rp 813,063', `price_tls`='Rp 813,063' WHERE `model_id`=3 AND `name` LIKE 'Seat Cover Package%';
UPDATE `tco_items` SET `price`='Rp 3,125,000', `price_tpos`='Rp 2,109,375', `price_tls`='Rp 2,109,375' WHERE `model_id`=3 AND `name` LIKE 'Functional Package%';
UPDATE `tco_items` SET `part_number`='16251TAD79', `price`='Rp 425,000', `price_tpos`='Rp 244,425', `price_tls`='Rp 286,875' WHERE `model_id`=3 AND `part_number` IN ('16251TA079','16251TAD79');
UPDATE `tco_items` SET `part_number`='28161TAD79', `price`='Rp 1,025,000', `price_tpos`='Rp 658,225', `price_tls`='Rp 691,875' WHERE `model_id`=3 AND `part_number` IN ('28161TA079','28161TAD79');
UPDATE `tco_items` SET `part_number`='40102TAD52', `price`='Rp 675,000', `price_tpos`='Rp 418,380', `price_tls`='Rp 486,000' WHERE `model_id`=3 AND `part_number` IN ('40107TA052','40102TAD52');
UPDATE `tco_items` SET `price`='Rp 725,000', `price_tpos`='Rp 453,125', `price_tls`='Rp 489,375' WHERE `model_id`=3 AND `part_number`='P5168BZA1K';
UPDATE `tco_items` SET `part_number`='22002TAD52', `price`='Rp 1,975,000', `price_tpos`='Rp 1,355,190', `price_tls`='Rp 1,599,750' WHERE `model_id`=3 AND `part_number` IN ('22007TAD02','22002TAD52');
UPDATE `tco_items` SET `part_number`='22005TAD52', `price`='Rp 950,000', `price_tpos`='Rp 577,950', `price_tls`='Rp 812,250' WHERE `model_id`=3 AND `part_number` IN ('22005TAD02','22005TAD52');

-- 2D. Fortuner (model_id = 4)
UPDATE `tco_items` SET `price`='Rp 2,435,000', `price_tpos`='Rp 1,643,625', `price_tls`='Rp 1,643,625' WHERE `model_id`=4 AND `name` LIKE 'Style Package%';
UPDATE `tco_items` SET `price`='Rp 2,985,000', `price_tpos`='Rp 2,014,875', `price_tls`='Rp 2,014,875' WHERE `model_id`=4 AND `name` LIKE 'Sporty Package%';
UPDATE `tco_items` SET `price`='Rp 4,846,000', `price_tpos`='Rp 3,271,050', `price_tls`='Rp 3,271,050' WHERE `model_id`=4 AND `name` LIKE 'Full Spec 4x4 GR-S (%';
UPDATE `tco_items` SET `price`='Rp 4,306,000', `price_tpos`='Rp 2,906,550', `price_tls`='Rp 2,906,550' WHERE `model_id`=4 AND `name` LIKE 'Full Spec 4x4 GR-S Black%';
UPDATE `tco_items` SET `price`='Rp 1,638,000', `price_tpos`='Rp 1,179,360', `price_tls`='Rp 1,179,360' WHERE `model_id`=4 AND `name` LIKE 'Smart Car Fragrance Package 1%';
UPDATE `tco_items` SET `price`='Rp 289,000', `price_tpos`='Rp 187,605', `price_tls`='Rp 195,075' WHERE `model_id`=4 AND `part_number`='24601TA338';
UPDATE `tco_items` SET `price`='Rp 989,000', `price_tpos`='Rp 654,735', `price_tls`='Rp 667,575' WHERE `model_id`=4 AND `part_number`='45801TA338';
UPDATE `tco_items` SET `price`='Rp 469,000', `price_tpos`='Rp 291,709', `price_tls`='Rp 316,575' WHERE `model_id`=4 AND `part_number`='64102TA274';
UPDATE `tco_items` SET `price`='Rp 420,000', `price_tpos`='Rp 233,075', `price_tls`='Rp 283,500' WHERE `model_id`=4 AND `part_number`='64102TA560';
UPDATE `tco_items` SET `part_number`='P56A30KA17', `name`='DVR (Front & Rear Recording)', `price`='Rp 3,299,000', `price_tpos`='Rp 2,226,825', `price_tls`='-' WHERE `model_id`=4 AND `part_number` IN ('P56A30KA0F','P56A30KA17');
UPDATE `tco_items` SET `price`='Rp 1,439,000', `price_tpos`='Rp 974,880', `price_tls`='Rp 1,036,080' WHERE `model_id`=4 AND `part_number`='PC5560K00B';

-- 2E. Avanza & Veloz (model_id = 5)
UPDATE `tco_items` SET `price`='Rp 2,080,000', `price_tpos`='Rp 1,507,000', `price_tls`='Rp 1,507,000' WHERE `model_id`=5 AND `name` LIKE 'Lux Package%';
UPDATE `tco_items` SET `price`='Rp 1,075,000', `price_tpos`='Rp 919,125', `price_tls`='Rp 919,125' WHERE `model_id`=5 AND `name` LIKE 'Seat Cover Package%';
UPDATE `tco_items` SET `price`='Rp 255,000', `price_tpos`='Rp 172,715', `price_tls`='Rp 172,715' WHERE `model_id`=5 AND (`name` LIKE 'Lite Package%' OR `name` LIKE 'Basic Package%');
UPDATE `tco_items` SET `price`='Rp 1,454,000', `price_tpos`='Rp 1,168,135', `price_tls`='Rp 1,168,135' WHERE `model_id`=5 AND `name` LIKE 'Value Package%';
UPDATE `tco_items` SET `price`='Rp 255,000', `price_tpos`='Rp 159,975', `price_tls`='Rp 172,125' WHERE `model_id`=5 AND `part_number`='P5246BYA02';
UPDATE `tco_items` SET `price`='Rp 1,075,000', `price_tpos`='Rp 595,050', `price_tls`='Rp 919,125' WHERE `model_id`=5 AND `part_number`='22002TAD26';
UPDATE `tco_items` SET `price`='Rp 750,000', `price_tpos`='Rp 392,025', `price_tls`='Rp 506,250' WHERE `model_id`=5 AND `part_number`='P5458BYA02';
UPDATE `tco_items` SET `price`='Rp 675,000', `price_tpos`='Rp 429,075', `price_tls`='Rp 455,625' WHERE `model_id`=5 AND `part_number`='P5401BYA02';
UPDATE `tco_items` SET `price`='Rp 1,150,000', `price_tpos`='Rp 818,635', `price_tls`='Rp 879,750' WHERE `model_id`=5 AND `part_number`='P5170BYA1D';
UPDATE `tco_items` SET `price`='Rp 559,000', `price_tpos`='Rp 357,425', `price_tls`='Rp 402,480' WHERE `model_id`=5 AND `part_number`='P5401BYA15';

INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 5, 'Wire Harness Premium Horn, Set (Veloz)', '6A211TAD37', 'fa-solid fa-bullhorn', 'Exterior', 'Rp 280,000', 'Rp 189,000', 'Rp 189,000', 'V HV, Q HV', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=5 AND `part_number`='6A211TAD37');

-- 2F. Rush (model_id = 6) — termasuk 4 part baru dari Memo Dec 2026
UPDATE `tco_items` SET `price`='Rp 2,006,000', `price_tpos`='Rp 1,354,050', `price_tls`='Rp 1,354,050' WHERE `model_id`=6 AND `name` LIKE 'Adventure Package%';
UPDATE `tco_items` SET `price`='Rp 1,028,000', `price_tpos`='Rp 693,900', `price_tls`='Rp 693,900' WHERE `model_id`=6 AND `name` LIKE 'Convenience Package%';
UPDATE `tco_items` SET `price`='Rp 745,000', `price_tpos`='Rp 484,187', `price_tls`='Rp 502,875' WHERE `model_id`=6 AND `part_number`='45801TAD14';
UPDATE `tco_items` SET `price`='Rp 1,399,000', `price_tpos`='Rp 833,856', `price_tls`='Rp 1,007,280' WHERE `model_id`=6 AND `part_number`='5B001TAD14TC';
UPDATE `tco_items` SET `price`='Rp 559,000', `price_tpos`='Rp 357,425', `price_tls`='Rp 402,480' WHERE `model_id`=6 AND `part_number`='P5401BYA15';

INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 6, 'Interior Upgrade Package (Pkg C)', 'CA, CB', 'fa-solid fa-chair', 'Package', 'Rp 2,749,000', 'Rp 2,103,233', 'Rp 2,103,233', 'G, GR', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=6 AND `name` LIKE 'Interior Upgrade Package%');

INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 6, 'TPMS Rush, Set (W3 Des 2026)', 'P5926BYA02', 'fa-solid fa-gauge-high', 'Safety', 'Rp 899,000', 'Rp 647,280', '-', 'G', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=6 AND `part_number`='P5926BYA02');

INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 6, 'Sporty Seat Cover', 'P5220BYA0F', 'fa-solid fa-chair', 'Comfort', 'Rp 2,749,000', 'Rp 2,102,985', 'Rp 2,102,985', 'G, GR', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=6 AND `part_number`='P5220BYA0F');

INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 6, 'Side Visor, Set', 'P5162BZA0R', 'fa-solid fa-cloud-sun', 'Exterior', 'Order via TPOS', 'Order via TPOS', '-', 'G, GR', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=6 AND `part_number`='P5162BZA0R');

INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT 6, 'Portable Tire Inflator 12W', 'PC55700002MP', 'fa-solid fa-tire', 'Utility', 'Order via TPOS', 'Order via TPOS', '-', 'G, GR', 0
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=6 AND `part_number`='PC55700002MP');

-- 2G. Raize (model_id = 7)
UPDATE `tco_items` SET `price`='Rp 2,214,000', `price_tpos`='Rp 1,560,255', `price_tls`='Rp 1,560,255' WHERE `model_id`=7 AND `name` LIKE 'Sporty Essence Package%';
UPDATE `tco_items` SET `price`='Rp 1,988,000', `price_tpos`='Rp 1,436,832', `price_tls`='Rp 1,436,832' WHERE `model_id`=7 AND `name` LIKE 'Aero Scent Package%';
UPDATE `tco_items` SET `price`='Rp 1,449,000', `price_tpos`='Rp 931,725', `price_tls`='Rp 1,108,485' WHERE `model_id`=7 AND `part_number`='P55B0BZA01TC';
UPDATE `tco_items` SET `price`='Rp 399,000', `price_tpos`='Rp 255,645', `price_tls`='Rp 341,145' WHERE `model_id`=7 AND `part_number`='P5162BZA15M2';

-- 2H. New Agya (model_id = 8)
UPDATE `tco_items` SET `price`='Rp 6,347,000', `price_tpos`='Rp 4,289,163', `price_tls`='Rp 4,289,163' WHERE `model_id`=8 AND `name` LIKE 'Stylix Max Package%';
UPDATE `tco_items` SET `price`='Rp 6,658,000', `price_tpos`='Rp 4,499,088', `price_tls`='Rp 4,499,088' WHERE `model_id`=8 AND `name` LIKE 'Aerokit & Function Package%';
UPDATE `tco_items` SET `price`='Rp 5,699,000', `price_tpos`='Rp 3,851,763', `price_tls`='Rp 3,851,763' WHERE `model_id`=8 AND `name` LIKE 'Aerokit Package%';
UPDATE `tco_items` SET `price`='Rp 2,241,000', `price_tpos`='Rp 1,647,675', `price_tls`='Rp 1,647,675' WHERE `model_id`=8 AND `name` LIKE 'Advance package%';
UPDATE `tco_items` SET `price`='Rp 550,000', `price_tpos`='Rp 376,188', `price_tls`='Rp 376,188' WHERE `model_id`=8 AND `name` LIKE 'Basic Package%';
UPDATE `tco_items` SET `price`='Rp 1,475,000', `price_tpos`='Rp 953,655', `price_tls`='Rp 995,625' WHERE `model_id`=8 AND `part_number`='P5154BYA0U3F';
UPDATE `tco_items` SET `price`='Rp 2,375,000', `price_tpos`='Rp 1,547,965', `price_tls`='Rp 1,603,125' WHERE `model_id`=8 AND `part_number`='P5156BYA0T3F';
UPDATE `tco_items` SET `price`='Rp 1,299,000', `price_tpos`='Rp 850,935', `price_tls`='Rp 876,825' WHERE `model_id`=8 AND `part_number`='P5158BYA0X3F';

-- 2I. Yaris Cross (model_id = 9)
UPDATE `tco_items` SET `price`='Rp 2,384,000', `price_tpos`='Rp 1,609,250', `price_tls`='Rp 1,609,250' WHERE `model_id`=9 AND `name` LIKE 'Sporty Package%';
UPDATE `tco_items` SET `price`='Rp 4,379,000', `price_tpos`='Rp 2,955,825', `price_tls`='Rp 2,955,825' WHERE `model_id`=9 AND `name` LIKE 'Full Spec Package%';
UPDATE `tco_items` SET `price`='Rp 610,000', `price_tpos`='Rp 389,325', `price_tls`='Rp 411,750' WHERE `model_id`=9 AND `part_number`='P5405BYA0D';
UPDATE `tco_items` SET `price`='Rp 1,125,000', `price_tpos`='Rp 659,525', `price_tls`='Rp 759,375' WHERE `model_id`=9 AND `part_number`='P5405BYA0J';
UPDATE `tco_items` SET `price`='Rp 1,715,000', `price_tpos`='Rp 974,625', `price_tls`='-' WHERE `model_id`=9 AND `part_number`='P55B0BYA0A';

-- 2J. Hilux D-Cab (model_id = 10), Rangga (11), bZ4X (15)
UPDATE `tco_items` SET `price`='Rp 2,198,000', `price_tpos`='Rp 1,483,650', `price_tls`='Rp 1,483,650' WHERE `model_id`=10 AND `name` LIKE 'Convenience Package%';
UPDATE `tco_items` SET `price`='Rp 1,996,000', `price_tpos`='Rp 1,347,300', `price_tls`='Rp 1,347,300' WHERE `model_id`=10 AND `name` LIKE 'Sporty Package%';
UPDATE `tco_items` SET `price`='Rp 469,000', `price_tpos`='Rp 291,709', `price_tls`='Rp 316,575' WHERE `model_id`=10 AND `part_number`='64102TA274';
UPDATE `tco_items` SET `price`='Rp 7,499,000', `price_tpos`='Rp 6,166,395', `price_tls`='-' WHERE `model_id`=11 AND `part_number` IN ('35002TA320','35001TA320');
UPDATE `tco_items` SET `price`='Rp 499,000', `price_tpos`='Rp 388,778', `price_tls`='Rp 426,645' WHERE `model_id`=11 AND `part_number`='P52870KA02';
UPDATE `tco_items` SET `price`='Rp 420,000', `price_tpos`='Rp 233,075', `price_tls`='Rp 283,500' WHERE `model_id`=11 AND `part_number`='64102TA560';
UPDATE `tco_items` SET `price`='Rp 239,000', `price_tpos`='Rp 133,767', `price_tls`='Rp 161,325' WHERE `model_id`=11 AND `part_number`='16202TA320';
UPDATE `tco_items` SET `price`='Rp 36,600,000', `price_tpos`='Rp 32,280,222', `price_tls`='Rp 32,280,222' WHERE `model_id`=15;

-- 2K. Insert Part LC FJ (jika belum ada)
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT @model_lcfj, 'ROCK RAIL (ARB)', 'PC38860002', 'fa-solid fa-car-side', 'Protection', 'Rp 19,499,000', 'Rp 15,793,312', '-', 'Hi, Adv', 0
FROM DUAL WHERE @model_lcfj IS NOT NULL AND NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=@model_lcfj AND `part_number`='PC38860002');
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT @model_lcfj, 'SNORKEL', 'PC4A260003', 'fa-solid fa-wind', 'Exterior', 'Rp 9,960,000', 'Rp 7,171,649', '-', 'Hi, Adv', 0
FROM DUAL WHERE @model_lcfj IS NOT NULL AND NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=@model_lcfj AND `part_number`='PC4A260003');
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT @model_lcfj, 'ROOF RACK PLATFORM (ARB)', 'PC30160002', 'fa-solid fa-boxes-stacked', 'Utility', 'Rp 24,160,000', 'Rp 20,656,800', '-', 'Hi, Adv', 0
FROM DUAL WHERE @model_lcfj IS NOT NULL AND NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=@model_lcfj AND `part_number`='PC30160002');
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT @model_lcfj, 'SKID PLAT (ARB)', 'PC41760001', 'fa-solid fa-shield', 'Protection', 'Rp 7,499,000', 'Rp 6,411,645', '-', 'Hi, Adv', 0
FROM DUAL WHERE @model_lcfj IS NOT NULL AND NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=@model_lcfj AND `part_number`='PC41760001');
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT @model_lcfj, 'MUDGUARD SET', 'PC38960001', 'fa-solid fa-shield-halved', 'Protection', 'Rp 5,499,000', 'Rp 4,454,190', '-', 'Hi, Adv', 0
FROM DUAL WHERE @model_lcfj IS NOT NULL AND NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=@model_lcfj AND `part_number`='PC38960001');
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT @model_lcfj, 'LUGGAGE TRAY', 'PC24160001', 'fa-solid fa-box', 'Utility', 'Rp 949,000', 'Rp 768,647', '-', 'Hi, Adv', 0
FROM DUAL WHERE @model_lcfj IS NOT NULL AND NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=@model_lcfj AND `part_number`='PC24160001');
INSERT INTO `tco_items` (`model_id`, `name`, `part_number`, `icon`, `type`, `price`, `price_tpos`, `price_tls`, `applicable_grade`, `stock`)
SELECT @model_lcfj, 'PREMIUM HORN', '6A201TA560', 'fa-solid fa-bullhorn', 'Exterior', 'Rp 299,000', 'Rp 185,445', '-', 'Hi, Adv', 0
FROM DUAL WHERE @model_lcfj IS NOT NULL AND NOT EXISTS (SELECT 1 FROM `tco_items` WHERE `model_id`=@model_lcfj AND `part_number`='6A201TA560');

-- ============================================================================
-- 3. UPDATE STOCK CABANG TCO SESUAI FOTO DISPLAY TUNAS KIRCON
-- ============================================================================
UPDATE `tco_items` SET `stock` = 0;

UPDATE `tco_items` SET `stock` = 3 WHERE `part_number` = '16251TAD79';     -- Side Visor Calya
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = 'P5154BYA0U3F';   -- Front Bumper Spoiler Agya
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = 'P5156BYA0T3F';   -- GR Side Skirt Set Agya
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = 'P5158BYA0X3F';   -- Rear Bumper Spoiler Agya
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = 'P54010KA0Q';     -- Upper Grille Ornament Zenix
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = '86520BZ150';     -- Horn As Low Pitched
UPDATE `tco_items` SET `stock` = 2 WHERE `part_number` = 'PC5560K006A1';   -- Scent Stick Blossom Whisper
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = 'PC5560K009A1';   -- Scent Stick Sunlit Zest
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = 'PC5560K00AA1';   -- Scent Stick Oceanic Joy
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` = '16809TA274';     -- Door Hndl Cvr Set Black Fortuner
UPDATE `tco_items` SET `stock` = 1 WHERE `part_number` IN ('P5480BYA02','P5458BYA02'); -- Spare Tire Cover Avanza

-- ============================================================================
-- 4. UPDATE STOCK CABANG & HARGA GR MERCHANDISE (Foto Display + Memo Dec 2026)
--    Semua item yang tidak ada di foto di-set stock_cabang = 0
-- ============================================================================
UPDATE `merchandise_parts` SET `stock_cabang` = 0;

-- Update harga Memo Dec 2026 untuk payung lipat (Rp 219,000 / WPBT Rp 186,150)
UPDATE `merchandise_parts` SET `wpbt` = '186150', `retail_price` = '219000' WHERE `part_number` IN ('1082ATAG22', '1082BTAG22');

-- Insert Gazoo Casual Cap Monochrome (10307TAG26) jika belum ada di tabel
INSERT INTO `merchandise_parts` (`image`, `name`, `size`, `part_number`, `wpbt`, `retail_price`, `stock_cabang`, `stock_tam`, `ket_indent`)
SELECT 'uploads/merchandise/gazoo_racing_cap_classic_type1.png', 'Gazoo Casual Cap Monochrome', '-', '10307TAG26', '141750', '189000', 4, 10, 'Ready Stock Cabang'
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM `merchandise_parts` WHERE `part_number` = '10307TAG26');

-- Set stock_cabang sesuai kolom STOCK AKHIR pada foto Display Tunas Kircon
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '10304TAG25'; -- Gazoo Casual Light Jacket 2L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1030JTAG25'; -- Gazoo Casual Polo Shirt Black 2L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` IN ('1030TAG22','1030LTAG22'); -- Gazoo T-Shirt Type 3 (Black) M
UPDATE `merchandise_parts` SET `stock_cabang` = 2 WHERE `part_number` = '1030NTAG22'; -- Gazoo T-Shirt Type 3 (Black) 2L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1030WTAG23'; -- T-Shirt Combi S
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '10311TAG23'; -- T-Shirt Combi 3L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1031DTAG22'; -- Gazoo Polo Shirt Type 1 (Black) 2L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1031ZTAG25'; -- Gazoo T-Shirt Rally2 Boxy Cut White 3L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '10323TAG21'; -- Gazoo T-Shirt Type 1 Putih 1 L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1030CTAG25'; -- Gazoo Sporty Light Jacket Black M
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1030RTAG22'; -- Gazoo T-Shirt Type 3 (White) L
UPDATE `merchandise_parts` SET `stock_cabang` = 2 WHERE `part_number` = '1030UTAG24'; -- GR T-Shirt Prius (Limited Edition) 2L
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1031ITAG22'; -- Gazoo Polo Shirt Type 1 (White) 2L
UPDATE `merchandise_parts` SET `stock_cabang` = 2 WHERE `part_number` = '1031BTAG23'; -- Gazoo R Cap Red Type 2 Kids
UPDATE `merchandise_parts` SET `stock_cabang` = 4 WHERE `part_number` = '10307TAG26'; -- Gazoo Casual Cap Monochrome
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1080HTAG24'; -- Gazoo Lanyard Type 2 Black
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1080GTAG24'; -- Gazoo Lanyard Type 2 Red
UPDATE `merchandise_parts` SET `stock_cabang` = 1 WHERE `part_number` = '1082ATAG22'; -- Gazoo Umbrella Folding Black
UPDATE `merchandise_parts` SET `stock_cabang` = 2 WHERE `part_number` = '1082BTAG22'; -- Gazoo Umbrella Folding Red

COMMIT;

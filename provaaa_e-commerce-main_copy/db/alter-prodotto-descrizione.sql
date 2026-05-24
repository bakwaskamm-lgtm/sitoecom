ALTER TABLE `prodotto` ADD COLUMN `descrizione` text DEFAULT NULL;

UPDATE `prodotto` SET `descrizione` = 'Cuffie over-ear Logitech con audio bilanciato e microfono integrato.' WHERE `id` = 12;
UPDATE `prodotto` SET `descrizione` = 'Scheda video NVIDIA top di gamma per gaming 4K e rendering.' WHERE `id` = 14;
UPDATE `prodotto` SET `descrizione` = 'GPU high-end per 1440p/4K e creatività.' WHERE `id` = 15;
UPDATE `prodotto` SET `descrizione` = 'Auricolari true wireless con ANC e audio spaziale.' WHERE `id` = 16;
UPDATE `prodotto` SET `descrizione` = 'Aspirapolvere cordless Dyson.' WHERE `id` = 17;
UPDATE `prodotto` SET `descrizione` = 'Robot aspirapolvere intelligente Dyson.' WHERE `id` = 18;
UPDATE `prodotto` SET `descrizione` = 'Asciugacapelli Dyson professionale.' WHERE `id` = 19;
UPDATE `prodotto` SET `descrizione` = 'iPad Pro con chip M-series e Apple Pencil.' WHERE `id` = 20;
UPDATE `prodotto` SET `descrizione` = 'Chitarra Fender Stratocaster stile anni 60.' WHERE `id` = 21;
UPDATE `prodotto` SET `descrizione` = 'Pianoforte digitale Yamaha Clavinova.' WHERE `id` = 22;
UPDATE `prodotto` SET `descrizione` = 'Piumino The North Face leggero e caldo.' WHERE `id` = 24;
UPDATE `prodotto` SET `descrizione` = 'Cuffie over-ear AirPods Max con ANC.' WHERE `id` = 25;
UPDATE `prodotto` SET `descrizione` = 'TV OLED Samsung 83 pollici, edizione rara.' WHERE `id` = 27;

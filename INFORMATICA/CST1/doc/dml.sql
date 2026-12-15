INSERT INTO Clienti (Tipo, CodiceFiscale, PartitaIva, Indirizzo, Telefono, Mail, ScontoPercentuale) VALUES
('Privato', 'RSSMRA80A01A944X', NULL, 'Via Rizzoli, 12', '3331234567', 'mario.rossi@email.it', 0),
('Privato', 'BNCGPP75M15D548K', NULL, 'Via Mazzini, 45', '3479876543', 'giuseppe.bianchi@email.it', 10),
('Azienda', NULL, '01234560374', 'Via Emilia Est, 102', '059123456', 'info@emiliaeventi.it', 20),
('Privato', 'VRDLRA92C41G337Z', NULL, 'Strada Repubblica, 8', '3205554433', 'laura.verdi@email.it', 5),
('Ente Pubblico', NULL, '00123450398', 'Piazza del Popolo, 1', '0544998877', 'cultura@comune.ravenna.it', 25),
('Associazione', NULL, '91023450401', 'Viale Ceccarini, 30', '0541667788', 'segreteria@cralrimini.it', 15);
-- 1. CATEGORIE
INSERT INTO Categorie (Tipo, Descrizione) VALUES
('Frenante', 'Dischi, pastiglie, ganasce e componenti impianto frenante'),
('Filtrazione', 'Filtri olio, aria, abitacolo e carburante'),
('Motore', 'Cinghie di distribuzione, guarnizioni, pompe acqua e candele'),
('Sospensioni', 'Ammortizzatori, bracci oscillanti e molle'),
('Elettrico', 'Batterie, alternatori, motorini avviamento e sensori');

-- 2. MODELLI VEICOLI (ID generati: 1 -> 5)
INSERT INTO ModelliVeicoli (CasaCostruttrice, Nome, Anno) VALUES
('Fiat', 'Panda 1.2', 2018),
('Volkswagen', 'Golf VII 1.6 TDI', 2016),
('Alfa Romeo', 'Giulietta 2.0 JTDM', 2019),
('Ford', 'Fiesta 1.0 EcoBoost', 2020),
('Renault', 'Clio 1.5 dCi', 2017);

-- 3. CLIENTI (ID generati: 1 -> 5)
INSERT INTO Clienti (Tipo, CodiceFiscale, PartitaIva, Indirizzo, Telefono, Mail, ScontoPercentuale) VALUES
('Privato', 'RSSMRA80A01A944X', NULL, 'Via Rizzoli, 12', '3331234567', 'mario.rossi@email.it', 0),
('Officina', NULL, '01234560374', 'Via Emilia Est, 102', '059123456', 'info@officinabianchi.it', 20),
('Privato', 'VRDLRA92C41G337Z', NULL, 'Strada Repubblica, 8', '3205554433', 'laura.verdi@email.it', 5),
('Carrozzeria', NULL, '02345670368', 'Via Modena, 45', '051998877', 'ordini@carrozzeriaemilia.it', 15),
('Azienda Trasporti', NULL, '03456780401', 'Via Adriatica, 88', '0541443322', 'logistica@trasportirom.it', 25);

-- 4. ARTICOLI (ID generati: 1 -> 6)
-- Nota: rispettato il vincolo ScortaMinima < Quantita
INSERT INTO Articoli (CodiceOE, Descrizione, Marca, Prezzo, Quantita, ScortaMinima, Scaffale, Ripiano) VALUES
('OE-77362190', 'Kit Pastiglie Freno Anteriori Panda', 'Brembo', 45.50, 20, 5, 'A1', 'R2'),
('OE-5Q0129620B', 'Filtro Aria Motore Golf VII', 'Bosch', 18.90, 35, 10, 'B3', 'R1'),
('OE-55248394', 'Kit Distribuzione + Pompa Acqua', 'Dayco', 135.00, 12, 3, 'C1', 'R4'),
('OE-1780982', 'Ammortizzatore Anteriore Destro', 'Monroe', 78.00, 10, 2, 'D2', 'R1'),
('OE-8200768913', 'Filtro Olio Motore 1.5 dCi', 'Mann-Filter', 12.50, 50, 15, 'B3', 'R3'),
('OE-51873924', 'Batteria Auto 60Ah 540A', 'Varta', 89.90, 15, 4, 'E1', 'R1');

-- 5. ASSOCIA (Compatibilità Articoli <-> ModelliVeicoli)
INSERT INTO Associa (Articolo, ModelloVeicolo) VALUES
(1, 1), -- Pastiglie Brembo -> Fiat Panda
(2, 2), -- Filtro Aria Bosch -> VW Golf VII
(3, 3), -- Kit Distribuzione -> Alfa Giulietta
(4, 4), -- Ammortizzatore -> Ford Fiesta
(5, 5), -- Filtro Olio -> Renault Clio
(6, 1), -- Batteria 60Ah -> Fiat Panda
(6, 4); -- Batteria 60Ah -> Ford Fiesta

-- 6. FATTURE (Numeri generati: 1 -> 4)
INSERT INTO Fatture (Anno, DataOra, CodiceCliente) VALUES
(2026, '2026-01-15 10:30:00', 1),
(2026, '2026-02-03 15:45:00', 2),
(2026, '2026-03-10 09:15:00', 4),
(2026, '2026-04-02 17:00:00', 5);

-- 7. COMPRENDE (Dettaglio righe Fatture)
INSERT INTO Comprende (Articolo, Fattura, Quantita, Prezzo) VALUES
(1, 1, 1, 45.50),  -- Fattura 1: 1x Pastiglie
(6, 1, 1, 89.90),  -- Fattura 1: 1x Batteria
(2, 2, 4, 18.90),  -- Fattura 2: 4x Filtri Aria
(3, 2, 2, 135.00), -- Fattura 2: 2x Kit Distribuzione
(4, 3, 2, 78.00),  -- Fattura 3: 2x Ammortizzatori
(5, 4, 10, 12.50); -- Fattura 4: 10x Filtri Olio

-- 8. FORNITORI
INSERT INTO Fornitori (PartitaIva, RagioneSociale, Indirizzo, Telefono, Mail) VALUES
('09876540152', 'Rhiag Group S.r.l.', 'Via Industriale, 10', '029988776', 'ordini@rhiag-demo.it'),
('08765430961', 'Autodis Italia S.p.A.', 'Via delle Scienze, 22', '051445566', 'commerciale@autodis-demo.it'),
('07654320378', 'Brembo Ricambi Nord S.r.l.', 'Via Europa, 5', '035112233', 'b2b@brembonord-demo.it');

-- 9. RIFORNISCE (Listino/Storico prezzi Fornitori per Articolo)
INSERT INTO Rifornisce (Fornitore, Articolo, Prezzo, Tempo) VALUES
('07654320378', 1, 28.00, '2026-01-10'),
('09876540152', 2, 10.50, '2026-01-12'),
('09876540152', 3, 85.00, '2026-01-15'),
('08765430961', 4, 48.00, '2026-02-01'),
('08765430961', 5, 6.80, '2026-02-05'),
('09876540152', 6, 55.00, '2026-02-10');

-- 10. ORDINI (Numeri generati: 1 -> 3)
INSERT INTO Ordini (DataEmmissione, Stato, Fornitore) VALUES
('2026-02-15', 'Consegnato', '07654320378'),
('2026-03-01', 'Consegnato', '09876540152'),
('2026-04-10', 'Emesso', '08765430961');

-- 11. CONTIENE (Dettaglio righe Ordini ai Fornitori)
INSERT INTO Contiene (Ordine, Articolo, Quantita, Prezzo) VALUES
(1, 1, 15, 28.00), -- Ordine 1: 15x Pastiglie
(2, 2, 20, 10.50), -- Ordine 2: 20x Filtri Aria
(2, 6, 10, 55.00), -- Ordine 2: 10x Batterie
(3, 4, 6, 48.00),  -- Ordine 3: 6x Ammortizzatori
(3, 5, 30, 6.80);  -- Ordine 3: 30x Filtri Olio

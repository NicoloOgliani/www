--  FILE CONTENENTE IL DDL DEL NOSTRO CASO STUDIO
--  CONTIENE LO SCHEMA LOGICO E IL CODICE SQL

--  Categorie(_Tipo_, Descrizione)
--  ModelliVeicoli(_CasaCostruttrice_, _Nome_, _Anno_)
--  Clienti(_Codice_, Tipo, CodiceFiscale, PartitaIva, Indirizzo, Telefono, Mail, Sconto)
--  Fatture(_Numero_, _Anno_, FK_Cliente)
--  Articoli(_CodiceInterno_, Codice OE, Descrizione, Marca, Prezzo, Quantità, ScortaMinima, Scaffale, Email, FK_CategoriaVeicolo)
--  Comprende(_FK_Articolo_, _FK_Fattura_, Quantità, Prezzo)
--  Associa(_FK_Articolo_, _FK_ModelloVeicolo_)
--  Fornitori(_PartitaIva_, RagioneSociale, Indirizzo, Telefono, Email)
--  Rifornisce(_FK_Fornitore_, _FK_Articolo_, Prezzo, Tempo)
--  Ordini(_Numero_, DataEmmissione, Stato, FK_Fornitore)
--  Contiene(_FK_Ordine_, _FK_Articolo_, Quantità, Prezzo)

USE `cs05_p73`;

CREATE TABLE IF NOT EXISTS Fatture(
    Numero          INT UNSIGNED AUTO_INCREMENT NOT NULL,
    Anno            YEAR                        NOT NULL,
    DataOra         DATETIME                    NOT NULL,
    CodiceCliente   INT UNSIGNED                NOT NULL,

    PRIMARY KEY (Numero, Anno),
    KEY idx_fatture_numero (Numero),
    FOREIGN KEY (CodiceCliente) REFERENCES Clienti(Codice)
);

CREATE TABLE IF NOT EXISTS Articoli(
    CodiceInterno   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    CodiceOE        VARCHAR(20)         NOT NULL,
    Tipo            VARCHAR(30)         NULL,
    Descrizione     VARCHAR(100)        NOT NULL,
    Marca           VARCHAR(20)         NOT NULL,
    Prezzo          DECIMAL(7,2)        NOT NULL CHECK (Prezzo >= 0),
    Quantita        SMALLINT UNSIGNED   NOT NULL,
    ScortaMinima    SMALLINT UNSIGNED   NOT NULL CHECK (ScortaMinima < Quantita),
    Scaffale        VARCHAR(10)         NOT NULL,
    Ripiano         VARCHAR(10)         NOT NULL,

    FOREIGN KEY (Tipo) REFERENCES Categorie(Tipo)
);

CREATE TABLE IF NOT EXISTS Comprende(
    Articolo    INT UNSIGNED        NOT NULL,
    Fattura     INT UNSIGNED        NOT NULL,
    Quantita    SMALLINT UNSIGNED   NOT NULL,
    Prezzo      DECIMAL(7, 2)       CHECK (Prezzo >= 0),

    PRIMARY KEY (Articolo, Fattura),
    FOREIGN KEY (Articolo) REFERENCES Articoli(CodiceInterno),
    FOREIGN KEY (Fattura) REFERENCES Fatture(Numero)
);

CREATE TABLE IF NOT EXISTS Associa(
    Articolo        INT UNSIGNED NOT NULL,
    ModelloVeicolo  INT UNSIGNED NOT NULL,

    PRIMARY KEY (Articolo, ModelloVeicolo),
    FOREIGN KEY (Articolo) REFERENCES Articoli(CodiceInterno),
    FOREIGN KEY (ModelloVeicolo) REFERENCES ModelliVeicoli(Codice)
);

CREATE TABLE IF NOT EXISTS Rifornisce(
    Fornitore   VARCHAR(20)     NOT NULL,
    Articolo    INT UNSIGNED    NOT NULL,
    Prezzo      DECIMAL(7, 2)   NOT NULL CHECK (Prezzo >= 0),
    Tempo       DATE            NOT NULL,

    PRIMARY KEY (Fornitore, Articolo),
    FOREIGN KEY (Fornitore) REFERENCES Fornitori(PartitaIva),
    FOREIGN KEY (Articolo) REFERENCES Articoli(CodiceInterno)
);

CREATE TABLE IF NOT EXISTS Ordini(
    Numero          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    DataEmmissione  DATE                                        NOT NULL,
    Stato           ENUM('Emesso', 'Consegnato')                DEFAULT 'Emesso',
    Fornitore       VARCHAR(20)                                 NOT NULL,

    FOREIGN KEY (Fornitore) REFERENCES Fornitori(PartitaIva)
);

CREATE TABLE IF NOT EXISTS Contiene(
    Ordine      INT UNSIGNED    NOT NULL,
    Articolo    INT UNSIGNED    NOT NULL,
    Quantita    SMALLINT        NOT NULL,
    Prezzo      DECIMAL(7, 2)   NOT NULL CHECK (Prezzo >= 0),

    PRIMARY KEY (Ordine, Articolo),
    FOREIGN KEY (Ordine) REFERENCES Ordini(Numero),
    FOREIGN KEY (Articolo) REFERENCES Articoli(CodiceInterno)
);
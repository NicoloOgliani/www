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

CREATE TABLE Categorie(
    Tipo        VARCHAR(30)     PRIMARY KEY,
    Descrizione VARCHAR(100)    NOT NULL
);

CREATE TABLE ModelliVeicoli(
    Codice              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    CasaCostruttrice    VARCHAR(30)     NOT NULL,
    Nome                VARCHAR(30)     NOT NULL,
    Anno                YEAR            NOT NULL
);

CREATE TABLE Clienti(
    Codice              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Tipo                VARCHAR(30)     NOT NULL,
    CodiceFiscale       CHAR(16)        UNIQUE,
    PartitaIva          VARCHAR(20)     UNIQUE,
    Indirizzo           VARCHAR(30)     NOT NULL,
    Telefono            VARCHAR(15)     NOT NULL UNIQUE,
    Mail                VARCHAR(100)    NOT NULL UNIQUE,
    ScontoPercentuale   TINYINT         CHECK(ScontoPercentuale>=0 && ScontoPercentuale<=100)
);

CREATE TABLE Fatture(
    Numero          INT UNSIGNED AUTO_INCREMENT NOT NULL,
    Anno            YEAR                        NOT NULL,
    DataOra         DateTime                    NOT NULL,
    CodiceCliente   INT UNSIGNED                NOT NULL,

    PRIMARY KEY(Numero, Anno),
    FOREIGN KEY CodiceCliente REFERENCES Clienti(Codice)
);

CREATE TABLE Articoli(
    CodiceInterno   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    CodiceOE        VARCHAR(20)         NOT NULL,
    Descrizione     VARCHAR(100)        NOT NULL,
    Marca           VARCHAR(20)         NOT NULL,
    Prezzo          DECIMAL(7,2)        NOT NULL CHECK(Prezzo >= 0),
    Quantita        SMALLINT UNSIGNED   NOT NULL,
    ScortaMinima    SMALLINT UNSIGNED   NOT NULL CHECK(ScortaMinima < Quantita),
    Scaffale        VARCHAR(10)         NOT NULL,
    Ripiano         VARCHAR(10)         NOT NULL
);

CREATE TABLE Comprende(
    Articolo    INT                 NOT NULL,
    Fattura     INT                 NOT NULL,
    Quantita    SMALLINT UNSIGNED   NOT NULL,
    Prezzo      DECIMAL(7, 2)       CHECK(Prezzo >= 0),

    PRIMARY KEY(Articolo, Fattura),
    FOREIGN KEY Articolo REFERENCES Articoli(CodiceInterno),
    FOREIGN KEY Fattura REFERENCES Fatture(Numero)
);

CREATE TABLE Associa(
    Articolo        INT NOT NULL,
    ModelloVeicolo  INT NOT NULL,

    PRIMARY KEY(Articolo, ModelloVeicolo),
    FOREIGN KEY Articolo REFERENCES Articoli(CodiceInterno),
    FOREIGN KEY ModelloVeicolo REFERENCES ModelliVeicoli(Codice)
);

CREATE TABLE Fornitori(
    PartitaIva      VARCHAR(20) PRIMARY KEY,
    RagioneSociale  VARCHAR(50)                 NOT NULL,
    Indirizzo       VARCHAR(30)                 NOT NULL,
    Telefono        VARCHAR(15)                 NOT NULL UNIQUE,
    Mail            VARCHAR(100)                NOT NULL UNIQUE
);

CREATE TABLE Rifornisce(
    Fornitore   VARCHAR(20)     NOT NULL,
    Articolo    INT             NOT NULL,
    Prezzo      DECIMAL(7, 2)   NOT NULL CHECK(Prezzo >= 0),
    Tempo       DATE            NOT NULL,

    PRIMARY KEY(Fornitore, Articolo),
    FOREIGN KEY Fornitore REFERENCES Fornitori(PartitaIva),
    FOREIGN KEY Articolo REFERENCES Articoli(CodiceInterno)
);

CREATE TABLE Ordini(
    Numero          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    DataEmmissione  DATE                                        NOT NULL,
    Stato           ENUM('Emesso', 'Consegnato')                DEFAULT 'Emesso',
    Fornitore       VARCHAR(20)                                 NOT NULL,

    FOREIGN KEY Fornitore REFERENCES Fornitori(PartitaIva)
);

CREATE TABLE Contiene(
    Ordine      INT             NOT NULL,
    Articolo    INT             NOT NULL,
    Quantita    SMALLINT        NOT NULL,
    Prezzo      DECIMAL(7, 2)   NOT NULL CHECK(Prezzo >= 0)

    PRIMARY KEY(Ordine, Articolo),
    FOREIGN KEY Ordine REFERENCES Ordini(Numero),
    FOREIGN KEY Articolo REFERENCES Articoli(CodiceInterno)
);
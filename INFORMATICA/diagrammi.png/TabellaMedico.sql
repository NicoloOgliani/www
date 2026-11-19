CREATE TABLE medici(
    idMedico INTEGER UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome varchar(20)        NOT NULL,
    cognome varchar(20)     NOT NULL, 
    codiceFiscale char(16)  NOT NULL UNIQUE,
    numeroAlbo int unsigned NOT NULL UNIQUE,
    telefono varchar(20)    NOT NULL UNIQUE,
    email varchar(100)      NOT NULL UNIQUE
)
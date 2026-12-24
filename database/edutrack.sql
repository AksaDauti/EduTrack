
CREATE DATABASE IF NOT EXISTS edutrack;
USE edutrack;

CREATE TABLE IF NOT EXISTS perdoruesit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    fjalekalimi_hash VARCHAR(255) NOT NULL,
    roli VARCHAR(50) NOT NULL,
    emri VARCHAR(100) NOT NULL,
    mbiemri VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS shkollat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emri VARCHAR(150) NOT NULL,
    drejtori_id INT,
    FOREIGN KEY (drejtori_id) REFERENCES perdoruesit(id)
);

CREATE TABLE IF NOT EXISTS klasat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shkolla_id INT NOT NULL,
    kujdestari_id INT,
    niveli INT NOT NULL,
    paralelja VARCHAR(10),
    FOREIGN KEY (shkolla_id) REFERENCES shkollat(id),
    FOREIGN KEY (kujdestari_id) REFERENCES perdoruesit(id)
);

CREATE TABLE IF NOT EXISTS nxenesit (
    id INT AUTO_INCREMENT PRIMARY KEY,
    klasa_id INT NOT NULL,
    emri VARCHAR(100) NOT NULL,
    mbiemri VARCHAR(100) NOT NULL,
    data_lindjes DATE,
    statusi VARCHAR(30),
    FOREIGN KEY (klasa_id) REFERENCES klasat(id)
);

CREATE TABLE IF NOT EXISTS prindi_nxenesi (
    prindi_id INT NOT NULL,
    nxenesi_id INT NOT NULL,
    PRIMARY KEY (prindi_id, nxenesi_id),
    FOREIGN KEY (prindi_id) REFERENCES perdoruesit(id),
    FOREIGN KEY (nxenesi_id) REFERENCES nxenesit(id)
);

CREATE TABLE IF NOT EXISTS notat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nxenesi_id INT NOT NULL,
    kujdestari_id INT NOT NULL,
    lenda VARCHAR(100) NOT NULL,
    vlera DECIMAL(4,2) NOT NULL,
    data DATE NOT NULL,
    FOREIGN KEY (nxenesi_id) REFERENCES nxenesit(id),
    FOREIGN KEY (kujdestari_id) REFERENCES perdoruesit(id)
);

CREATE TABLE IF NOT EXISTS aktivitetet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    klasa_id INT NOT NULL,
    data DATE NOT NULL,
    tema VARCHAR(150) NOT NULL,
    pershkrimi TEXT,
    FOREIGN KEY (klasa_id) REFERENCES klasat(id)
);

CREATE TABLE IF NOT EXISTS njoftimet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    autori_id INT NOT NULL,
    titulli VARCHAR(150) NOT NULL,
    permbajtja TEXT NOT NULL,
    data DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (autori_id) REFERENCES perdoruesit(id)
);

CREATE TABLE IF NOT EXISTS njoftimi_prindi (
    njoftimi_id INT NOT NULL,
    prindi_id INT NOT NULL,
    statusi VARCHAR(30) DEFAULT 'palexuar',
    PRIMARY KEY (njoftimi_id, prindi_id),
    FOREIGN KEY (njoftimi_id) REFERENCES njoftimet(id),
    FOREIGN KEY (prindi_id) REFERENCES perdoruesit(id)
);

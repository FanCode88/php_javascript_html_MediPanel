-- Crearea bazei de date dacă nu există
CREATE DATABASE IF NOT EXISTS clinica;

-- Selectarea bazei de date
USE clinica;

-- Crearea tabelei utilizatori
CREATE TABLE IF NOT EXISTS utilizatori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    parola VARCHAR(255) NOT NULL
    -- șir de caractere de lungime variabilă.
);

-- Crearea tabelei specializari
CREATE TABLE IF NOT EXISTS specializari (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100) NOT NULL
);

-- Crearea tabelei servicii
CREATE TABLE IF NOT EXISTS servicii (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_specializare INT,
    nume VARCHAR(100),
    descriere TEXT,
    FOREIGN KEY (id_specializare) REFERENCES specializari(id)
);

-- Crearea tabelei medici
CREATE TABLE IF NOT EXISTS medici (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100),
    id_specializare INT,
    descriere TEXT,
    FOREIGN KEY (id_specializare) REFERENCES specializari(id)
    -- coloana id_specializare ste o cheie străină
    -- Asta înseamnă că fiecare valoare din id_specializare trebuie să existe în specializari.id
);

-- Inserare specializări
INSERT INTO specializari (nume) VALUES
('Cardiologie'),
('Pediatrie'),
('Dermatologie'),
('Neurologie'),
('Oncologie');

-- Inserare servicii
INSERT INTO servicii (id_specializare, nume, descriere) VALUES
(1, 'Consult cardiologic', 'Evaluare medicală completă a funcției cardiace.'),
(2, 'Control pediatric', 'Verificare periodică a dezvoltării copiilor.'),
(3, 'Tratare acnee', 'Tratament profesional pentru problemele pielii.'),
(4, 'EEG', 'Electroencefalogramă pentru evaluarea activității cerebrale.'),
(5, 'Consultație oncologică', 'Evaluare de specialitate pentru pacienți oncologici.');

-- Inserare medici
INSERT INTO medici (nume, id_specializare, descriere) VALUES
('Dr. Andrei Popescu', 1, 'Specialist în cardiologie cu 10 ani experiență.'),
('Dr. Maria Ionescu', 2, 'Pediatru cu abordare blândă și modernă.'),
('Dr. Elena Radu', 3, 'Dermatolog specializat în tratamente estetice.'),
('Dr. Ioan Mihai', 4, 'Neurolog cu studii avansate în epilepsie.'),
('Dr. Cristina Dobre', 5, 'Medic oncolog dedicat pacienților în toate stadiile.');

CREATE DATABASE guide_touristique_bf;

USE guide_touristique_bf;

CREATE TABLE reservation(

id INT PRIMARY KEY AUTO_INCREMENT,

nom_client VARCHAR(100),

lieu VARCHAR(100),

personnes INT,

prix FLOAT,

montant FLOAT

);
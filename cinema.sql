CREATE DATABASE explosive_cinema;

USE `explosive_cinema`;

CREATE TABLE films (
    id int AUTO_INCREMENT PRIMARY KEY,
    titel varchar(255) not null,
    omschrijving text not null,
    trailer_link varchar(255) not null,
    duur_in_min int not null,
    rating decimal(2,1) null,
    awards int not null,
    datum_van_uitkomst date,
    land_van_uitkomst varchar(255),
    taal varchar(255) not null,
    afbeelding varchar(255)
);

CREATE TABLE gebruikers (
    id int AUTO_INCREMENT PRIMARY KEY,
    naam varchar(255) not null,
    wachtwoord varchar(255) not null
);
INSERT INTO films (titel, omschrijving, trailer_link, duur_in_min, rating, awards, datum_van_uitkomst, land_van_uitkomst, taal, afbeelding) 
VALUES
('Mad Max: Fury Road', 'Een post-apocalyptische achtervolging vol actie waarin Max en Furiosa proberen te ontsnappen aan een tiran.', 'https://www.youtube.com/watch?v=hEJnMQG9ev8', 120, 8.1, 6, '2015-05-15', 'Australië', 'Engels', 'img/mad_max.jpg'),

('John Wick', 'Een ex-huurmoordenaar neemt wraak op degenen die zijn hond hebben gedood en zijn auto hebben gestolen.', 'https://www.youtube.com/watch?v=2AUmvWm5ZDQ', 101, 7.4, 0, '2014-10-24', 'Verenigde Staten', 'Engels', 'img/john wick.jpg'),

('Die Hard', 'Een politieagent moet een groep terroristen stoppen die een gebouw in Los Angeles hebben overgenomen.', 'https://www.youtube.com/watch?v=jaJuwKCmJbY', 132, 8.2, 4, '1988-07-15', 'Verenigde Staten', 'Engels', 'img/die hard.jpg'),

('The Dark Knight', 'Batman gaat de strijd aan met de Joker, die chaos en anarchie zaait in Gotham City.', 'https://www.youtube.com/watch?v=EXeTwQWrcwY', 152, 9.0, 2, '2008-07-18', 'Verenigde Staten', 'Engels', 'img/dark knight.jpg'),

('Gladiator', 'Een verraden generaal keert terug als gladiator om wraak te nemen op de corrupte keizer die zijn familie heeft gedood.', 'https://www.youtube.com/watch?v=owK1qxDselE', 155, 8.5, 5, '2000-05-05', 'Verenigde Staten', 'Engels', 'img/gladiator.jpg'),

('The Matrix', 'Een hacker ontdekt de waarheid achter de realiteit en vecht tegen machines om de mensheid te redden.', 'https://www.youtube.com/watch?v=vKQi3bBA1y8', 136, 8.7, 4, '1999-03-31', 'Verenigde Staten', 'Engels', 'img/matrix.jpg'),

('Lethal Weapon', 'Twee agenten met tegengestelde persoonlijkheden worden partners en nemen het op tegen een drugsbende.', 'https://www.youtube.com/watch?v=bKeW-MGu-qQ', 110, 7.6, 1, '1987-03-06', 'Verenigde Staten', 'Engels', 'img/lethal weapon.jpg'),

('Mission: Impossible – Fallout', 'Ethan Hunt en zijn team moeten een ramp zien te voorkomen na een mislukte missie.', 'https://www.youtube.com/watch?v=wb49-oV0F78', 147, 7.7, 1, '2018-07-27', 'Verenigde Staten', 'Engels', 'img/mission impossible fallout.jpg'),

('300', 'Koning Leonidas en 300 Spartanen vechten tegen het immense Perzische leger.', 'https://www.youtube.com/watch?v=UrIbxk7idYA', 117, 7.6, 1, '2006-03-09', 'Verenigde Staten', 'Engels', 'img/300.jpg'),

('The Raid: Redemption', 'Een SWAT-team valt een flatgebouw binnen dat vol zit met criminelen en moet vechten om te overleven.', 'https://www.youtube.com/watch?v=PkULMOFpuCo', 101, 7.6, 0, '2011-09-08', 'Indonesië', 'Indonesisch', 'img/the raid.jpg');

CREATE TABLE IF NOT EXISTS ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    film_id INT,
    gebruiker_id INT,
    rating DECIMAL(3, 2),
    FOREIGN KEY (film_id) REFERENCES films(id),
    FOREIGN KEY (gebruiker_id) REFERENCES gebruikers(id)
);

SELECT r.id, f.titel AS film_titel, g.naam AS gebruiker, r.rating
FROM ratings r
JOIN films f ON r.film_id = f.id
JOIN gebruikers g ON r.gebruiker_id = g.id;
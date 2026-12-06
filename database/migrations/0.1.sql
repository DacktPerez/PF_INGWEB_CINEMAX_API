-- MariaDB 10.4+, ejecutar en la base existente con el sitio en mantenimiento.
-- Reanudable. Las filas ajenas a la semilla requieren identificar el año manualmente.
SET NAMES utf8mb4;
ALTER TABLE cliente ADD COLUMN IF NOT EXISTS rol ENUM('cliente','administrador') NOT NULL DEFAULT 'cliente';
ALTER TABLE contenido ADD COLUMN IF NOT EXISTS anio SMALLINT UNSIGNED NULL,
 ADD COLUMN IF NOT EXISTS estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo', ADD COLUMN IF NOT EXISTS version INT UNSIGNED NOT NULL DEFAULT 1;
-- Mad Max: Fury Road · https://www.imdb.com/title/tt1392190/
UPDATE contenido SET anio=2015 WHERE id_contenido=1 AND BINARY titulo='Mad Max: Fury Road' AND anio IS NULL;
-- John Wick: Chapter 4 · https://www.imdb.com/title/tt10366206/
UPDATE contenido SET anio=2023 WHERE id_contenido=2 AND BINARY titulo='John Wick 4' AND anio IS NULL;
-- The Dark Knight · https://www.imdb.com/title/tt0468569/
UPDATE contenido SET anio=2008 WHERE id_contenido=3 AND BINARY titulo='The Dark Knight' AND anio IS NULL;
-- Top Gun: Maverick · https://www.imdb.com/title/tt1745960/
UPDATE contenido SET anio=2022 WHERE id_contenido=4 AND BINARY titulo='Top Gun: Maverick' AND anio IS NULL;
-- Avengers: Endgame · https://www.imdb.com/title/tt4154796/
UPDATE contenido SET anio=2019 WHERE id_contenido=5 AND BINARY titulo='Avengers: Endgame' AND anio IS NULL;
-- Barbie · https://www.imdb.com/title/tt1517268/
UPDATE contenido SET anio=2023 WHERE id_contenido=7 AND BINARY titulo='Barbie' AND anio IS NULL;
-- The Hangover · https://www.imdb.com/title/tt1119646/
UPDATE contenido SET anio=2009 WHERE id_contenido=8 AND BINARY titulo='The Hangover' AND anio IS NULL;
-- Superbad · https://www.imdb.com/title/tt0829482/
UPDATE contenido SET anio=2007 WHERE id_contenido=9 AND BINARY titulo='Superbad' AND anio IS NULL;
-- The Office · https://www.imdb.com/title/tt0386676/
UPDATE contenido SET anio=2005 WHERE id_contenido=10 AND BINARY titulo='The Office' AND anio IS NULL;
-- Mean Girls · https://www.imdb.com/title/tt0377092/
UPDATE contenido SET anio=2004 WHERE id_contenido=11 AND BINARY titulo='Mean Girls' AND anio IS NULL;
-- It · https://www.imdb.com/title/tt1396484/
UPDATE contenido SET anio=2017 WHERE id_contenido=13 AND BINARY titulo='It (Eso)' AND anio IS NULL;
-- The Exorcist · https://www.imdb.com/title/tt0070047/
UPDATE contenido SET anio=1973 WHERE id_contenido=14 AND BINARY titulo='The Exorcist' AND anio IS NULL;
-- Hereditary · https://www.imdb.com/title/tt7784604/
UPDATE contenido SET anio=2018 WHERE id_contenido=15 AND BINARY titulo='Hereditary' AND anio IS NULL;
-- A Quiet Place · https://www.imdb.com/title/tt6644200/
UPDATE contenido SET anio=2018 WHERE id_contenido=16 AND BINARY titulo='A Quiet Place' AND anio IS NULL;
-- Halloween · https://www.imdb.com/title/tt1502407/
UPDATE contenido SET anio=2018 WHERE id_contenido=17 AND BINARY titulo='Halloween' AND anio IS NULL;
-- Oppenheimer · https://www.imdb.com/title/tt15398776/
UPDATE contenido SET anio=2023 WHERE id_contenido=19 AND BINARY titulo='Oppenheimer' AND anio IS NULL;
-- The Godfather · https://www.imdb.com/title/tt0068646/
UPDATE contenido SET anio=1972 WHERE id_contenido=20 AND BINARY titulo='The Godfather' AND anio IS NULL;
-- Breaking Bad · https://www.imdb.com/title/tt0903747/
UPDATE contenido SET anio=2008 WHERE id_contenido=21 AND BINARY titulo='Breaking Bad' AND anio IS NULL;
-- Forrest Gump · https://www.imdb.com/title/tt0109830/
UPDATE contenido SET anio=1994 WHERE id_contenido=22 AND BINARY titulo='Forrest Gump' AND anio IS NULL;
-- Titanic · https://www.imdb.com/title/tt0120338/
UPDATE contenido SET anio=1997 WHERE id_contenido=23 AND BINARY titulo='Titanic' AND anio IS NULL;
-- Inception · https://www.imdb.com/title/tt1375666/
UPDATE contenido SET anio=2010 WHERE id_contenido=25 AND BINARY titulo='Inception' AND anio IS NULL;
-- Interstellar · https://www.imdb.com/title/tt0816692/
UPDATE contenido SET anio=2014 WHERE id_contenido=26 AND BINARY titulo='Interstellar' AND anio IS NULL;
-- The Matrix · https://www.imdb.com/title/tt0133093/
UPDATE contenido SET anio=1999 WHERE id_contenido=27 AND BINARY titulo='The Matrix' AND anio IS NULL;
-- Blade Runner 2049 · https://www.imdb.com/title/tt1856101/
UPDATE contenido SET anio=2017 WHERE id_contenido=28 AND BINARY titulo='Blade Runner 2049' AND anio IS NULL;
-- Dune · https://www.imdb.com/title/tt1160419/
UPDATE contenido SET anio=2021 WHERE id_contenido=29 AND BINARY titulo='Dune' AND anio IS NULL;
-- Toy Story · https://www.imdb.com/title/tt0114709/
UPDATE contenido SET anio=1995 WHERE id_contenido=51 AND BINARY titulo='Toy Story' AND anio IS NULL;
-- Spirited Away · https://www.imdb.com/title/tt0245429/
UPDATE contenido SET anio=2001 WHERE id_contenido=52 AND BINARY titulo='Spirited Away' AND anio IS NULL;
-- Coco · https://www.imdb.com/title/tt2380307/
UPDATE contenido SET anio=2017 WHERE id_contenido=53 AND BINARY titulo='Coco' AND anio IS NULL;
-- Inside Out · https://www.imdb.com/title/tt2096673/
UPDATE contenido SET anio=2015 WHERE id_contenido=54 AND BINARY titulo='Inside Out' AND anio IS NULL;
-- Spider-Man: Into the Spider-Verse · https://www.imdb.com/title/tt4633694/
UPDATE contenido SET anio=2018 WHERE id_contenido=55 AND BINARY titulo='Spider-Verse' AND anio IS NULL;
-- Raiders of the Lost Ark · https://www.imdb.com/title/tt0082971/
UPDATE contenido SET anio=1981 WHERE id_contenido=56 AND BINARY titulo='Indiana Jones' AND anio IS NULL;
-- Jurassic Park · https://www.imdb.com/title/tt0107290/
UPDATE contenido SET anio=1993 WHERE id_contenido=57 AND BINARY titulo='Jurassic Park' AND anio IS NULL;
-- The Lord of the Rings: The Fellowship of the Ring · https://www.imdb.com/title/tt0120737/
UPDATE contenido SET anio=2001 WHERE id_contenido=58 AND BINARY titulo='The Lord of the Rings' AND anio IS NULL;
-- Pirates of the Caribbean: The Curse of the Black Pearl · https://www.imdb.com/title/tt0325980/
UPDATE contenido SET anio=2003 WHERE id_contenido=59 AND BINARY titulo='Pirates of the Caribbean' AND anio IS NULL;
-- Back to the Future · https://www.imdb.com/title/tt0088763/
UPDATE contenido SET anio=1985 WHERE id_contenido=60 AND BINARY titulo='Back to the Future' AND anio IS NULL;
SELECT id_contenido, titulo FROM contenido WHERE anio IS NULL;
DELIMITER //
IF EXISTS (SELECT 1 FROM contenido WHERE anio IS NULL) THEN
 SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Identifique los años pendientes y repita la migración';
END IF//
DELIMITER ;
ALTER TABLE contenido MODIFY anio SMALLINT UNSIGNED NOT NULL;
-- Conserva la fila más antigua y elimina asociaciones duplicadas antes de imponer unicidad.
DELETE f1 FROM favs f1 JOIN favs f2
 ON f1.usuario=f2.usuario AND f1.id_contenido=f2.id_contenido AND f1.id_fav>f2.id_fav;
ALTER TABLE favs ADD UNIQUE INDEX IF NOT EXISTS uq_usuario_contenido (usuario,id_contenido);

USE control_notas;

-- Profesores
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Ana Lopez', 'ana.lopez@escuela.com', '$2y$10$ywxoiA2fXtSCBgvXWhyh3OZZz6C/ojbW8x1ystwSwp4vFFr4NdqAC', 'profesor');

INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Luis Gomez', 'luisg@colegio.com', '$2y$10$KHiJVgzhwohkKe17TEoXGuD2wDvlF/M.bER.iGqDCfu5qD3O4Q/gm', 'profesor');

INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Carla Martinez', 'carlam@colegio.com', '$2y$10$yshUxbpr/a8nB7V8VYINuOHvB8ekPJTFnGvXnIs.gg49hFZnaBArS', 'profesor');

INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Pedro Fernandez', 'pedro_f@edu.com', '$2y$10$b6sxKTbNqn5QICc1px3Qb.6OSK9nubEib1ROZ4wMs6UwMEiVhLNkq', 'profesor');

-- Estudiantes
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Sofia Ramirez', 'sofia.r@escuela.com', '$2y$10$vEwVnEHZ6WEJMX0bVIrxgenrf/xVKOhLtCQxtTos3hDhRNsSZ81GS', 'estudiante');

INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Miguel Torres', 'miguelT@edu.com', '$2y$10$Jxs8TOIpTELNsbQUxj613OPg3viSE1JffOpcxVH3sKuMmMCX8NUhi', 'estudiante');

INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Laura Castillo', 'laurac@colegio.com', '$2y$10$KQy1BNYN.GhqJC1VCns1G.GPTejNMT9AhktYrfcgrYodYGLhcLx1C', 'estudiante');

INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('David Morales', 'david.m@escuela.com', '$2y$10$BpXmH2g27sNeZfPIJHFxBe4Yw05XpgrB6cqiY1giopTAvmTxkJegW', 'estudiante');

INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Elena Soto', 'elena_s@edu.com', '$2y$10$LZWAYl/Uh6uQhM4pBdw3pudEKKr6K5oT5Gsyh15Mk3vZxS6HImeGu', 'estudiante');

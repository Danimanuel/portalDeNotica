-- =========================================
-- BASE DE DADOS
-- =========================================

DROP DATABASE IF EXISTS portal_noticias;
CREATE DATABASE portal_noticias
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE portal_noticias;

-- =========================================
-- TABELA: administradores
-- =========================================

CREATE TABLE administradores (
  id INT ,
  nome_utilizador VARCHAR(255) NOT NULL,
  palavra_passe VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  ativo TINYINT(1) NOT NULL,
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO administradores
(id, nome_utilizador, palavra_passe, email, ativo, data_criacao, data_atualizacao)
VALUES
(1, 'admin',
'$2y$12$i4LMfeFPQpGSNPTaccIkKuwxAkJ4PhBr3JND7FpXwWFjRvchQn17C',
'campcodes@gmail.com', 1,
'2020-03-27 17:51:00',
'2020-04-24 18:21:07');

-- =========================================
-- TABELA: categorias
-- =========================================

CREATE TABLE categorias (
  id INT primary key auto_increment, 
  nome_categoria VARCHAR(200),
  descricao MEDIUMTEXT,
  data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP NULL,
  ativo TINYINT(1)
) ENGINE=InnoDB;
-- INSERTS PARA CATEGORIAS
-- Portal de Ensino Médio Técnico-Profissional
-- =========================================

INSERT INTO categorias (nome_categoria, descricao, ativo) VALUES
('Institucional', 'Informações institucionais da escola', 1),
('Cursos e Áreas Técnicas', 'Cursos técnicos e áreas de formação profissional', 1),
( 'Académico', 'Informações académicas e pedagógicas', 1),
('Notícias e Comunicados', 'Notícias, avisos e comunicados oficiais', 1),
('Vida Escolar', 'Atividades extracurriculares e vida estudantil', 1),
( 'Estágios e Empregabilidade', 'Estágios, parcerias e oportunidades profissionais', 1),
('Serviços Académicos', 'Serviços administrativos e académicos', 1),
('Biblioteca e Recursos', 'Recursos de apoio ao estudo', 1),
('Tecnologia e Laboratórios', 'Laboratórios, tecnologia e projetos técnicos', 1),
('Contactos e Apoio', 'Contactos e atendimento ao estudante', 1);

-- =========================================
-- TABELA: subcategorias
-- =========================================

CREATE TABLE subcategorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT,
  nome_subcategoria VARCHAR(255),
  descricao MEDIUMTEXT,
  data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP NULL,
  ativo TINYINT(1),
  CONSTRAINT fk_subcategoria_categoria
    FOREIGN KEY (categoria_id)
    REFERENCES categorias(id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO subcategorias (id, categoria_id, nome_subcategoria, descricao, ativo) VALUES
-- Institucional
(1, 1, 'História da Instituição', 'História e evolução da escola', 1),
(2, 1, 'Missão, Visão e Valores', 'Princípios e objetivos institucionais', 1),
(3, 1, 'Direção e Administração', 'Órgãos diretivos da instituição', 1),
(4, 1, 'Corpo Docente', 'Professores e formadores', 1),
(5, 1, 'Infraestruturas', 'Instalações e espaços físicos', 1),
(6, 1, 'Parceiros Institucionais', 'Parcerias e cooperações', 1),
-- Cursos e Áreas Técnicas
(7, 2, 'Informática', 'Curso técnico de informática', 1),
(8, 2, 'Eletricidade', 'Curso técnico de eletricidade', 1),
(9, 2, 'Eletrónica', 'Curso técnico de eletrónica', 1),
(10,2, 'Mecânica', 'Curso técnico de mecânica', 1),
(11,2, 'Construção Civil', 'Curso técnico de construção civil', 1),
(12,2, 'Contabilidade', 'Curso técnico de contabilidade', 1),
(13,2, 'Gestão Empresarial', 'Curso técnico de gestão empresarial', 1),
(14,2, 'Telecomunicações', 'Curso técnico de telecomunicações', 1),

-- Académico
(15,3, 'Calendário Académico', 'Calendário escolar', 1),
(16,3, 'Horários', 'Horários das turmas', 1),
(17,3, 'Avaliações', 'Avaliações contínuas', 1),
(18,3, 'Exames', 'Exames finais e provas', 1),
(19,3, 'Resultados', 'Resultados académicos', 1),
(20,3, 'Regulamento Escolar', 'Normas e regulamentos', 1),

-- Notícias e Comunicados
(21,4, 'Comunicados Oficiais', 'Comunicados da direção', 1),
(22,4, 'Avisos', 'Avisos importantes', 1),
(23,4, 'Eventos', 'Eventos institucionais', 1),
(24,4, 'Concursos', 'Concursos e candidaturas', 1),
(25,4, 'Reuniões', 'Reuniões e encontros', 1),

-- Vida Escolar
(26,5, 'Atividades Culturais', 'Atividades culturais', 1),
(27,5, 'Atividades Desportivas', 'Atividades desportivas', 1),
(28,5, 'Clubes Estudantis', 'Clubes e associações', 1),
(29,5, 'Visitas Técnicas', 'Visitas técnicas pedagógicas', 1),
(30,5, 'Feiras e Exposições', 'Feiras e exposições técnicas', 1),

-- Estágios e Empregabilidade
(31,6, 'Estágios Curriculares', 'Estágios obrigatórios', 1),
(32,6, 'Parcerias com Empresas', 'Empresas parceiras', 1),
(33,6, 'Oportunidades de Emprego', 'Ofertas de emprego', 1),
(34,6, 'Empreendedorismo', 'Iniciativas empreendedoras', 1),
(35,6, 'Antigos Alunos', 'Rede de antigos alunos', 1),

-- Serviços Académicos
(36,7, 'Matrículas', 'Processo de matrícula', 1),
(37,7, 'Transferências', 'Pedidos de transferência', 1),
(38,7, 'Declarações', 'Emissão de declarações', 1),
(39,7, 'Propinas e Taxas', 'Informações financeiras', 1),
(40,7, 'Secretaria Académica', 'Atendimento académico', 1),

-- Biblioteca e Recursos
(41,8, 'Biblioteca Digital', 'Recursos digitais', 1),
(42,8, 'Manuais e Apostilas', 'Material didático', 1),
(43,8, 'Regulamentos', 'Documentos normativos', 1),
(44,8, 'Downloads', 'Ficheiros para download', 1),
(45,8, 'Plataformas de Aprendizagem', 'Sistemas de e-learning', 1),

-- Tecnologia e Laboratórios
(46,9, 'Laboratório de Informática', 'Laboratório de informática', 1),
(47,9, 'Laboratório de Eletricidade', 'Laboratório de eletricidade', 1),
(48,9, 'Laboratório de Mecânica', 'Laboratório de mecânica', 1),
(49,9, 'Projetos Técnicos', 'Projetos desenvolvidos', 1),
(50,9, 'Inovação e Robótica', 'Inovação tecnológica', 1),

-- Contactos e Apoio
(51,10,'Contactos', 'Contactos institucionais', 1),
(52,10,'Localização', 'Mapa e localização', 1),
(53,10,'Atendimento ao Estudante', 'Apoio ao estudante', 1),
(54,10,'Perguntas Frequentes', 'FAQ', 1),
(55,10,'Reclamações e Sugestões', 'Canal de feedback', 1);
-- =========================================
-- TABELA: noticias
-- =========================================

CREATE TABLE noticias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo LONGTEXT,
  categoria_id INT,
  subcategoria_id INT,
  conteudo LONGTEXT,
  data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  ativo TINYINT(1),
  url_noticia MEDIUMTEXT,
  imagem VARCHAR(255),
  CONSTRAINT fk_noticia_categoria
    FOREIGN KEY (categoria_id)
    REFERENCES categorias(id),
  CONSTRAINT fk_noticia_subcategoria
    FOREIGN KEY (subcategoria_id)
    REFERENCES subcategorias(id)
) ENGINE=InnoDB;

-- =========================================
-- INSERTS PARA NOTÍCIAS
-- Portal de Ensino Médio Técnico-Profissional
-- =========================================
-- Pressupõe a tabela `noticias` com campos:
-- id, categoria_id, subcategoria_id, titulo, resumo, conteudo,
-- autor, data_publicacao, status
-- =========================================
-- INSERTS PARA A TABELA `noticias`
-- Portal de Ensino Médio Técnico-Profissional
-- =========================================

INSERT INTO noticias
(titulo, categoria_id, subcategoria_id, conteudo, ativo, url_noticia, imagem) VALUES

-- INSTITUCIONAL
('História da Instituição', 1, 1, 
'O portal apresenta a história e evolução da nossa instituição de ensino técnico-profissional, destacando conquistas e desenvolvimento ao longo dos anos.', 
1, 'historia-da-instituicao', 'historia_instituicao.jpg'),

('Nova Direção Tomou Posse', 1, 3, 
'A nova direção assumiu oficialmente, prometendo melhorias na gestão e qualidade do ensino técnico-profissional.', 
1, 'nova-direcao-tomou-posse', 'direcao_nova.jpg'),

-- CURSOS E ÁREAS TÉCNICAS
('Curso Técnico de Informática', 2, 7, 
'O curso prepara os alunos para atuar nas áreas de programação, redes, suporte técnico e desenvolvimento de soluções digitais.', 
1, 'curso-tecnico-de-informatica', 'curso_informatica.jpg'),

('Curso Técnico de Eletricidade', 2, 8, 
'O curso capacita os alunos a executar instalações elétricas residenciais, industriais e manutenção elétrica.', 
1, 'curso-tecnico-de-eletricidade', 'curso_eletricidade.jpg'),

-- ACADÉMICO
('Calendário Académico 2025', 3, 15, 
'O calendário académico define datas importantes, incluindo início das aulas, períodos de avaliação e férias escolares.', 
1, 'calendario-academico-2025', 'calendario.jpg'),

('Novo Regulamento Escolar', 3, 20, 
'O regulamento escolar estabelece normas de convivência, avaliação, disciplina e direitos dos alunos.', 
1, 'novo-regulamento-escolar', 'regulamento.jpg'),

-- NOTÍCIAS E COMUNICADOS
('Comunicado Oficial da Direção', 4, 21, 
'A direção publica informações e medidas organizacionais para o novo ano letivo, garantindo transparência com a comunidade escolar.', 
1, 'comunicado-oficial-direcao', 'comunicado_direcao.jpg'),

('Semana Académica 2025', 4, 23, 
'O evento contará com palestras, workshops, atividades culturais e técnicas, promovendo integração e aprendizado.', 
1, 'semana-academica-2025', 'semana_academica.jpg'),

-- VIDA ESCOLAR
('Atividade Cultural dos Estudantes', 5, 26, 
'Alunos organizaram apresentações culturais que valorizam a diversidade, criatividade e talento estudantil.', 
1, 'atividade-cultural-estudantes', 'atividade_cultural.jpg'),

('Visita Técnica à Empresa Local', 5, 29, 
'Estudantes visitaram empresas locais para compreender práticas profissionais e aplicar conhecimentos técnicos.', 
1, 'visita-tecnica-empresa-local', 'visita_tecnica.jpg'),

-- ESTÁGIOS E EMPREGABILIDADE
('Estágios Curriculares Abertos', 6, 31, 
'Início do período de candidatura para estágios curriculares, oferecendo experiência prática nas áreas técnicas.', 
1, 'estagios-curriculares-abertos', 'estagios_curriculares.jpg'),

('Oportunidades de Emprego', 6, 33, 
'Empresas parceiras disponibilizam vagas para recém-formados, incentivando a empregabilidade dos alunos.', 
1, 'oportunidades-de-emprego', 'oportunidades_emprego.jpg'),

-- SERVIÇOS ACADÉMICOS
('Abertura de Matrículas', 7, 36, 
'O processo de matrículas está aberto, seguindo o calendário oficial e requisitos administrativos.', 
1, 'abertura-de-matriculas', 'matriculas.jpg'),

('Emissão de Declarações', 7, 38, 
'A secretaria académica emite declarações para alunos, tais como frequência, aprovação e histórico escolar.', 
1, 'emissao-de-declaracoes', 'declaracoes.jpg'),

-- BIBLIOTECA E RECURSOS
('Biblioteca Digital Disponível', 8, 41, 
'Alunos têm acesso a livros, apostilas e artigos em formato digital, garantindo suporte ao estudo remoto e presencial.', 
1, 'biblioteca-digital', 'biblioteca_digital.jpg'),

-- TECNOLOGIA E LABORATÓRIOS
('Projetos Técnicos em Destaque', 9, 49, 
'Alunos apresentam projetos técnicos desenvolvidos em laboratórios, demonstrando competências adquiridas.', 
1, 'projetos-tecnicos-destaque', 'projetos_tecnicos.jpg'),

-- CONTACTOS E APOIO
('Atendimento ao Estudante', 10, 53, 
'O serviço de atendimento ao estudante oferece suporte e orientação sobre processos académicos e administrativos.', 
1, 'atendimento-ao-estudante', 'atendimento_estudante.jpg');


-- =========================================
-- TABELA: comentarios
-- =========================================

CREATE TABLE comentarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  noticia_id INT,
  nome VARCHAR(120),
  email VARCHAR(150),
  comentario MEDIUMTEXT,
  data_comentario TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  estado TINYINT(1),
  CONSTRAINT fk_comentario_noticia
    FOREIGN KEY (noticia_id)
    REFERENCES noticias(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- =========================================
-- INSERTS PARA COMENTÁRIOS
-- =========================================
-- Pressupõe a tabela `comentarios` com campos:
-- id, noticia_id, nome, email, comentario, data_postagem, status
-- =========================================
-- INSERTS PARA A TABELA `comentarios`
-- =========================================

INSERT INTO comentarios
(noticia_id, nome, email, comentario, estado) VALUES

-- Comentários sobre notícias institucionais
(1, 'Joana Silva', 'joana.silva@gmail.com', 'Muito interessante conhecer a história da instituição. Parabéns!', 1),
(2, 'Carlos Mendes', 'c.mendes@gmail.com', 'Desejo sucesso à nova direção! Que traga boas mudanças.', 1),

-- Comentários sobre cursos
(3, 'Ana Pereira', 'ana.pereira@gmail.com', 'O curso de informática parece excelente! Gostaria de mais informações sobre horários.', 1),
(4, 'Miguel Santos', 'miguel.santos@gmail.com', 'Excelente iniciativa oferecer o curso de eletricidade para os alunos.', 1),

-- Comentários sobre informações académicas
(5, 'Rita Lopes', 'rita.lopes@gmail.com', 'O calendário académico está muito bem organizado. Obrigada por disponibilizar online.', 1),
(6, 'Paulo Costa', 'paulo.costa@gmail.com', 'O novo regulamento escolar está claro e justo. Bom trabalho da secretaria.', 1),

-- Comentários sobre eventos e vida escolar
(9, 'Sofia Martins', 'sofia.martins@gmail.com', 'A atividade cultural foi incrível, parabéns aos alunos organizadores!', 1),
(10, 'Leonardo Oliveira', 'leo.oliveira@gmail.com', 'A visita técnica foi muito produtiva, excelente experiência prática.', 1),

-- Comentários sobre estágios e empregabilidade
(11, 'Carla Pinto', 'carla.pinto@gmail.com', 'Já me candidatei ao estágio, muito obrigado pelas informações.', 1),
(12, 'Bruno Ferreira', 'bruno.ferreira@gmail.com', 'As oportunidades de emprego são muito boas para os recém-formados.', 1),

-- Comentários sobre serviços académicos
(13, 'Helena Martins', 'helena.martins@gmail.com', 'O processo de matrícula foi rápido e eficiente.', 1),
(14, 'Daniel Sousa', 'daniel.sousa@gmail.com', 'A emissão de declarações online facilitou bastante o meu trabalho.', 1),

-- Comentários sobre biblioteca e laboratórios
(15, 'Mariana Costa', 'mariana.costa@gmail.com', 'O acesso à biblioteca digital é muito útil para estudos à distância.', 1),
(16, 'Fábio Ramos', 'fabio.ramos@gmail.com', 'Os projetos técnicos apresentados pelos alunos são impressionantes!', 1),

-- Comentários sobre atendimento
(17, 'Sofia Lima', 'sofia.lima@gmail.com', 'O atendimento ao estudante foi muito eficiente e prestativo.', 1);

-- =========================================
-- TABELA: paginas
-- =========================================

CREATE TABLE paginas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome_pagina VARCHAR(200),
  titulo_pagina MEDIUMTEXT,
  conteudo LONGTEXT,
  data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =========================================
-- INSERTS PARA PÁGINAS
-- =========================================
-- Pressupõe a tabela `paginas` com campos:
-- id, nome_pagina, titulo, conteudo, data_criacao, data_atualizacao
-- =========================================
-- INSERTS PARA A TABELA `paginas`
-- =========================================

INSERT INTO paginas
(nome_pagina, titulo_pagina, conteudo) VALUES

('sobre', 'Sobre a Instituição',
'<p>O nosso portal tem como objetivo fornecer informações completas sobre a instituição de ensino técnico-profissional, seus cursos, atividades académicas e oportunidades de emprego. Aqui você encontra a história da escola, missão, visão e valores, bem como informações sobre a direção e corpo docente.</p>'),

('contactos', 'Contactos e Apoio',
'<p><b>Endereço:</b> Rua da Educação, Nº 123, Cidade</p>
<p><b>Telefone:</b> +244 923 000 000</p>
<p><b>Email:</b> info@instituicao.edu</p>
<p>Para dúvidas, sugestões ou reclamações, utilize os canais acima. Estamos à disposição para apoiar todos os estudantes e comunidade escolar.</p>'),

('missao', 'Missão, Visão e Valores',
'<p><b>Missão:</b> Formar profissionais técnicos qualificados, preparados para atuar no mercado de trabalho e contribuir para o desenvolvimento social e económico.</p>
<p><b>Visão:</b> Ser referência em educação técnico-profissional, reconhecida pela excelência do ensino e inovação pedagógica.</p>
<p><b>Valores:</b> Ética, responsabilidade, inovação, inclusão e compromisso com a qualidade.</p>'),

('direcao', 'Direção e Administração',
'<p>A direção da instituição é responsável por gerir e organizar todas as atividades académicas e administrativas, garantindo o cumprimento da missão institucional e promovendo a melhoria contínua.</p>'),

('corpo_docente', 'Corpo Docente',
'<p>O corpo docente é composto por professores qualificados e especializados nas diferentes áreas técnicas, garantindo ensino de qualidade e acompanhamento pedagógico dos alunos.</p>'),

('infraestruturas', 'Infraestruturas',
'<p>A instituição conta com laboratórios equipados, salas de aula modernas, biblioteca física e digital, espaços desportivos e áreas de convivência para os alunos.</p>'),

('parceiros', 'Parceiros Institucionais',
'<p>A instituição mantém parcerias com empresas, outras escolas e organizações, visando a melhoria da qualidade do ensino e oportunidades de estágio e emprego para os alunos.</p>');

CREATE TABLE cursos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome_curso VARCHAR(150) NOT NULL,
  descricao TEXT,
  imagem VARCHAR(255),
  preco DECIMAL(10,2) DEFAULT 0.00,
  estado TINYINT(1) DEFAULT 1,
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO cursos (nome_curso,descricao, preco)
VALUES 
('Programação Web', 'programacao-web',  5000),
('Redes de Computadores','Curso de redes do básico ao avançado', 4000);


-- =========================================
-- ÍNDICES DAS TABELAS
-- =========================================

--
-- Índices para a tabela `administradores`
--
ALTER TABLE administradores
  ADD PRIMARY KEY (id);

-- =========================================
-- AUTO_INCREMENT DAS TABELAS
-- =========================================

--
-- AUTO_INCREMENT para a tabela `administradores`
--
ALTER TABLE administradores
  MODIFY id INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 2;

--
-- AUTO_INCREMENT para a tabela `categorias`
--
ALTER TABLE categorias
  MODIFY id INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 8;

--
-- AUTO_INCREMENT para a tabela `comentarios`
--
ALTER TABLE comentarios
  MODIFY id INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 4;

--
-- AUTO_INCREMENT para a tabela `paginas`
--
ALTER TABLE paginas
  MODIFY id INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 3;

--
-- AUTO_INCREMENT para a tabela `noticias`
--
ALTER TABLE noticias
  MODIFY id INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 13;

--
-- AUTO_INCREMENT para a tabela `subcategorias`
--
ALTER TABLE subcategorias
  MODIFY id INT(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT = 10;

COMMIT;






<?php
declare(strict_types=1);

// Cria/atualiza as tabelas automaticamente (gerado a partir de database/vivasangue.sql).

function garantirEsquema(PDO $pdo, string $db): void {
    $tabelas = [
<<<'SQL'
CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    telefone VARCHAR(30) NULL,
    cidade VARCHAR(100) NULL,
    tipo_sanguineo VARCHAR(3) NULL,
    perfil ENUM('admin','usuario') NOT NULL DEFAULT 'usuario',
    consentimento_lgpd TINYINT(1) NOT NULL DEFAULT 0,
    consentimento_em DATETIME NULL,
    ultimo_acesso DATETIME NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS acessos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    evento ENUM('cadastro','login') NOT NULL,
    ip VARCHAR(45) NULL,
    navegador VARCHAR(255) NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_acessos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS instituicoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(160) NOT NULL,
    site_oficial VARCHAR(255),
    telefone VARCHAR(30),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS locais (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    instituicao_id INT UNSIGNED NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    regiao VARCHAR(100),
    endereco VARCHAR(255) NOT NULL,
    horario VARCHAR(160),
    tipo_atendimento VARCHAR(100),
    latitude DECIMAL(10,7),
    longitude DECIMAL(10,7),
    telefone VARCHAR(30) NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_locais_instituicao FOREIGN KEY (instituicao_id) REFERENCES instituicoes(id)
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS campanhas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    instituicao_id INT UNSIGNED NOT NULL,
    local_id INT UNSIGNED NOT NULL,
    nome VARCHAR(180) NOT NULL,
    data_campanha DATE NOT NULL,
    horario VARCHAR(100) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    informacoes TEXT,
    status ENUM('Agendada','Em andamento','Encerrada') NOT NULL DEFAULT 'Agendada',
    tipo_sanguineo_solicitado VARCHAR(20),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_campanhas_instituicao FOREIGN KEY (instituicao_id) REFERENCES instituicoes(id),
    CONSTRAINT fk_campanhas_local FOREIGN KEY (local_id) REFERENCES locais(id)
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS agenda_doacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    local_id INT UNSIGNED NOT NULL,
    data_doacao DATE NOT NULL,
    horario TIME NULL,
    observacoes VARCHAR(500) NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_agenda_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_agenda_local FOREIGN KEY (local_id) REFERENCES locais(id)
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS interessados (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    campanha_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NULL,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_interessados_campanha FOREIGN KEY (campanha_id) REFERENCES campanhas(id) ON DELETE CASCADE,
    CONSTRAINT fk_interessados_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS perguntas_frequentes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pergunta VARCHAR(255) NOT NULL,
    resposta TEXT NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS tipos_sanguineos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(3) NOT NULL UNIQUE,
    descricao TEXT
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS quiz_perguntas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pergunta VARCHAR(255) NOT NULL,
    opcao_a VARCHAR(200) NOT NULL,
    opcao_b VARCHAR(200) NOT NULL,
    opcao_c VARCHAR(200) NOT NULL,
    opcao_d VARCHAR(200) NOT NULL,
    correta CHAR(1) NOT NULL,
    explicacao TEXT,
    ativo TINYINT(1) NOT NULL DEFAULT 1
)
SQL,
<<<'SQL'
CREATE TABLE IF NOT EXISTS quiz_resultados (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NULL,
    acertos TINYINT UNSIGNED NOT NULL,
    total TINYINT UNSIGNED NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_quiz_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
)
SQL,
    ];
    foreach ($tabelas as $sql) { $pdo->exec($sql); }

    // Colunas novas em bancos criados pela versão antiga
    $novas = [
        'usuarios' => [
            'telefone' => 'VARCHAR(30) NULL',
            'cidade' => 'VARCHAR(100) NULL',
            'tipo_sanguineo' => 'VARCHAR(3) NULL',
            'consentimento_lgpd' => 'TINYINT(1) NOT NULL DEFAULT 0',
            'consentimento_em' => 'DATETIME NULL',
            'ultimo_acesso' => 'DATETIME NULL',
        ],
        'interessados' => ['usuario_id' => 'INT UNSIGNED NULL'],
        'locais' => ['telefone' => 'VARCHAR(30) NULL'],
    ];
    $tem = $pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE table_schema = ? AND table_name = ? AND column_name = ?');
    foreach ($novas as $tabela => $colunas) {
        foreach ($colunas as $col => $def) {
            $tem->execute([$db, $tabela, $col]);
            if ((int)$tem->fetchColumn() === 0) {
                $pdo->exec("ALTER TABLE `$tabela` ADD COLUMN `$col` $def");
            }
        }
    }

    // Conteúdo educativo inicial (só se a tabela estiver vazia)
    $seeds = [
        'perguntas_frequentes' => <<<'SQL'
INSERT INTO perguntas_frequentes (pergunta,resposta) VALUES
('Preciso agendar?','Depende da instituição e da campanha. Confirme diretamente com o local oficial.'),
('Como funciona a doação?','O processo normalmente envolve cadastro, triagem e coleta, seguindo os protocolos do serviço.'),
('Quanto tempo dura o processo?','O tempo total pode variar conforme a instituição e as condições do atendimento.'),
('O que devo levar?','A documentação exigida pode variar. Confirme com a instituição antes de comparecer.'),
('Posso doar se estiver tomando medicamento?','Informe todos os medicamentos à equipe de saúde, que avaliará a situação.')
SQL,
        'tipos_sanguineos' => <<<'SQL'
INSERT INTO tipos_sanguineos (tipo, descricao) VALUES
('A+','Tipo sanguíneo do sistema ABO associado ao fator Rh positivo.'),
('A-','Tipo sanguíneo do sistema ABO associado ao fator Rh negativo.'),
('B+','Tipo sanguíneo do sistema ABO associado ao fator Rh positivo.'),
('B-','Tipo sanguíneo do sistema ABO associado ao fator Rh negativo.'),
('AB+','Tipo sanguíneo do sistema ABO associado ao fator Rh positivo.'),
('AB-','Tipo sanguíneo do sistema ABO associado ao fator Rh negativo.'),
('O+','Tipo sanguíneo do sistema ABO associado ao fator Rh positivo.'),
('O-','Tipo sanguíneo do sistema ABO associado ao fator Rh negativo.')
SQL,
        'quiz_perguntas' => <<<'SQL'
INSERT INTO quiz_perguntas (pergunta,opcao_a,opcao_b,opcao_c,opcao_d,correta,explicacao) VALUES
('Além do sistema ABO, qual sistema é usado para classificar o tipo sanguíneo?','Rh','HLA','Apgar','IMC','A','O fator Rh (positivo ou negativo) complementa o sistema ABO na definição do tipo sanguíneo.'),
('Quem avalia se uma pessoa pode doar sangue no dia?','O próprio doador, sozinho','A equipe de saúde do local de doação','Qualquer pessoa na fila','Este site','B','A avaliação é feita pela equipe de saúde, na triagem. O VivaSangue não determina aptidão para doar.'),
('Quais destes são componentes que podem ser separados do sangue doado?','Hemácias, plaquetas e plasma','Apenas açúcar e sal','Somente água','Nenhum, o sangue é sempre usado inteiro','A','O sangue pode ser separado em componentes, como hemácias, plaquetas e plasma, usados conforme a necessidade de cada paciente.'),
('Como é possível descobrir o próprio tipo sanguíneo?','Pelo formato das mãos','Pela cor da pele','Por exame de sangue (tipagem) ou registro oficial','Pelo horário de nascimento','C','A tipagem sanguínea é feita por exame laboratorial apropriado.'),
('Quais são as etapas que normalmente fazem parte de um atendimento de doação?','Apenas a coleta','Cadastro, triagem e coleta','Somente uma consulta por telefone','Nenhuma etapa, basta comparecer','B','De modo geral há cadastro, triagem com a equipe de saúde e coleta, seguindo os protocolos da instituição.'),
('Antes de ir a um local de doação, qual é a atitude mais recomendada?','Ir sem conferir nada','Confirmar horários e exigências no canal oficial da instituição','Confiar apenas em comentários de redes sociais','Esperar a instituição ligar','B','Horários, documentação e necessidade de agendamento podem mudar. Confirme sempre com a instituição.')
SQL,
    ];
    foreach ($seeds as $tabela => $sql) {
        if ((int)$pdo->query("SELECT COUNT(*) FROM `$tabela`")->fetchColumn() === 0) {
            $pdo->exec($sql);
        }
    }

    // Locais oficiais de coleta COLSAN na Grande São Paulo (endereços consultados em nov/2026).
    $pdo->prepare("INSERT INTO instituicoes (nome, site_oficial, telefone) SELECT ?, ?, ? WHERE NOT EXISTS (SELECT 1 FROM instituicoes WHERE nome = ?)")
        ->execute(['COLSAN – Associação Beneficente de Coleta de Sangue', 'https://colsan.org.br/', null, 'COLSAN – Associação Beneficente de Coleta de Sangue']);
    $colsanId = (int)$pdo->query("SELECT id FROM instituicoes WHERE nome = 'COLSAN – Associação Beneficente de Coleta de Sangue' LIMIT 1")->fetchColumn();
    $locaisColsan = [
        ['Santo André','ABC','Rua Dr. Henrique Calderazzo, 321 – Hospital Estadual Mário Covas','Segunda a sexta, 7h30–14h30; sábado, 7h30–13h30 (exceto feriados)','Posto de coleta','(11) 2324-5780'],
        ['São Bernardo do Campo','ABC','Rua Pedro Jacobucci, 440 – Jardim das Américas','Segunda a sexta, 7h30–14h30; sábado, 7h30–13h30 (exceto feriados)','Hemocentro regional','(11) 2111-0007'],
        ['São Caetano do Sul','ABC','Avenida Vital Brasil Filho, 300 – Osvaldo Cruz','Segunda a sábado, 7h30–13h (exceto feriados)','Posto de coleta','(11) 2759-0888'],
        ['Mauá','ABC','Rua Luiz Lacava, 229 – Centro de Referência Saúde da Mulher, Criança e Adolescente','Segunda a sábado, 7h30–13h (exceto feriados)','Posto de coleta','(11) 2564-1200'],
        ['São Paulo','Zona Leste – Tatuapé','Avenida Celso Garcia, 4815 – entrada pela Rua Síria, 25 – Hospital Municipal Dr. Carmino Caricchio','Segunda a sábado, 7h30–13h (exceto feriados)','Posto de coleta','(11) 5178-1614'],
        ['São Paulo','Zona Leste – Ermelino Matarazzo','Rua Gildo Lao, 1989 – Hospital Municipal Alípio Correa Neto','Segunda a sábado, 7h30–13h (exceto feriados)','Posto de coleta','(11) 5178-2306'],
        ['São Paulo','Centro – Aclimação','Rua Castro Alves, 60 – 4º andar – Hospital do Servidor Público Municipal','Segunda a sábado, 7h30–13h (exceto feriados)','Posto de coleta','(11) 2111-0006'],
        ['Jundiaí','Centro','Rua XV de Novembro, 1848','Segunda a sábado, 7h30–13h (exceto feriados)','Posto de coleta','(11) 4521-4025'],
        ['Sorocaba','Além Ponte','Avenida Comendador Pereira Inácio, 564','Segunda a sábado, 7h–12h30 (exceto feriados)','Hemonúcleo','(15) 3224-2930'],
        ['Santos','Vila Belmiro','Avenida Siqueira Campos, s/n – Ambulatório do Hospital Guilherme Álvaro','Segunda a sábado, 7h30–13h (exceto feriados)','Hemonúcleo','(13) 3223-2860'],
    ];
    $checkLocal = $pdo->prepare('SELECT id FROM locais WHERE instituicao_id=? AND cidade=? AND endereco=? LIMIT 1');
    $addLocal = $pdo->prepare('INSERT INTO locais (instituicao_id,cidade,regiao,endereco,horario,tipo_atendimento,telefone) VALUES (?,?,?,?,?,?,?)');
    foreach ($locaisColsan as $l) {
        $checkLocal->execute([$colsanId, $l[0], $l[2]]);
        if (!$checkLocal->fetchColumn()) { $addLocal->execute([$colsanId, ...$l]); }
    }

    // Remove os dados fictícios da versão antiga, se existirem
    $demo = $pdo->query("SELECT id FROM instituicoes WHERE nome = 'Instituição Demonstrativa VivaSangue'")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($demo as $idInst) {
        $pdo->prepare('DELETE FROM campanhas WHERE instituicao_id = ?')->execute([$idInst]);
        $pdo->prepare('DELETE FROM locais WHERE instituicao_id = ?')->execute([$idInst]);
        $pdo->prepare('DELETE FROM instituicoes WHERE id = ?')->execute([$idInst]);
    }
}

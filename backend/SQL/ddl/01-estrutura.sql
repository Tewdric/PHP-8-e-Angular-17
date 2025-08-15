CREATE TABLE usuarios(
	id int AUTO_INCREMENT PRIMARY KEY, 
    nome varchar(100) not null, 
    email varchar(100) not null unique, 
    cpf varchar(14) not null unique, 
    senha_hash varchar(255) not null, 
    data_criacao timestamp default CURRENT_TIMESTAMP
) engine=INNODB;


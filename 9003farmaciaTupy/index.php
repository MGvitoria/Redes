<?php

	$conexao = new pdo ('sqlite:banco.sqlite');
	$sql = "
		create table if not exists produto ( id integer primary key autoincrement, anvisa text not null unique, nome text not null, valor float not null );
		create table if not exists cliente ( id integer primary key autoincrement, cpf text not null unique, nome text not null );
		create table if not exists venda ( id integer primary key autoincrement, produto integer not null references produto (id), cliente integer not null references cliente (id), datahora datetime not null, valor float not null );
	";
	$conexao->exec( $sql );
	unset($conexao);
	header('Location: cliente_listar.php');

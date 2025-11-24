<?php

require_once("modelo/Cliente.php");
require_once("modelo/ClientePF.php");
require_once("modelo/ClientePJ.php");

class ClienteDao{

    public function inserir(Cliente $cliente)
    {
        $sql = "INSERT INTO clientes (tipo, nome_social, email, nome, cpf, razao_social, cnpj)
        Values 
        (?, ?, ?, ?, ?, ?, ?)";


        $conn = Conexao::getConexao();
        $stmt= $conn->prepare($sql);
        if($cliente instanceof ClientePF){
        $stmt->execute(array($cliente->getTipo(), $cliente->getNomeCompleto(), $cliente->getNomeSocial(), $cliente->getEmail(), $cliente->getCpf(),NULL,NULL));
        }
    }
}
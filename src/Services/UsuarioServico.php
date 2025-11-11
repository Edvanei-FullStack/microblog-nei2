<?php

//src/Services/UsuarioServico.php


class UsuarioServico {
   private PDO $conexao;

   public function __construct()
   {
      $this->conexao = Conecta:: getConexao();
   }

   /* Método CRUD para Usuario */


   // inserir (INSERT)

   public function inserir(Usuario $dadosDoUsuario):void {
      $sql = "INSERT INTO usuarios (nome, email, tipo, senha)
              VALUES(:nome, :email, :tipo, :senha)";

      $consulta = $this->conexao->prepare($sql);
      $consulta->bindValue(":nome", $dadosDoUsuario->getNome());        
      $consulta->bindValue(":email", $dadosDoUsuario->getEmail());        
      $consulta->bindValue(":tipo", $dadosDoUsuario->getTipo());        
      $consulta->bindValue(":senha", $dadosDoUsuario->getSenha()); 
      
      $consulta->execute();

   }

   //buscar (SELECT)

   public function buscar():array {
      $sql = "SELECT * FROM usuarios ORDER BY nome";
      $consulta = $this->conexao->query($sql);
      
      return $consulta->fetchAll();

   }


   //buscar por ID (SELECT/WHERE)

   public function buscarPorId(int $valorId):?array {
      $sql = "SELECT * FROM usuarios WHERE id = :id";
      $consulta = $this->conexao->prepare($sql);
      $consulta->bindValue(":id", $valorId);
      $consulta->execute();

        //usando  o "Elvis Operator ?:" é uma condicional simplificada ou abreviada em que se a condição/expressaão for validade(ou seja, tem dados) ela mesma retorna. Caso contrario é retornado NULL.. semelhante ao IF e ELSE.
      return $consulta->fetch() ?: null;

   }


   //atualizar (UPDATE/WHERE)

   public function atualizar(Usuario $dadosDoUsuario): void {
      $sql = "UPDATE usuarios SET 
      nome = :nome,
      email = :email,
      tipo = :tipo,
      senha = :senha
       WHERE id = :id";

       $consulta = $this->conexao->prepare($sql);
       $consulta->bindValue(":nome", $dadosDoUsuario->getNome());;
       $consulta->bindValue(":email", $dadosDoUsuario->getEmail());
       $consulta->bindValue(":tipo", $dadosDoUsuario->getTipo());
       $consulta->bindValue(":senha", $dadosDoUsuario->getSenha());
       $consulta->bindValue(":id", $dadosDoUsuario->getId());


       $consulta->execute();

   }

   //Excluir usuario (DELETE)

   public function excluir(int $valorId):void {

        $sql = "DELETE FROM usuarios WHERE id = :id";

        $consulta = $this->conexao->prepare($sql);
        $consulta->bindValue(":id", $valorId, PDO::PARAM_INT);
        $consulta->execute();    
      
      }
        
    



   }
<?php 
 require_once('connection/conexao.php'); 
 
 $email = $_POST['email']; 
 $senha = $_POST['senha']; 
 
 $sqlstring = "SELECT * FROM login WHERE email = '$email' and senha='$senha'"; 
 $info = mysqli_query($conexao, $sqlstring); 
 if (!$info) { die('<b>Query Inválida: </b>' . mysqli_error($conexao)); } 
 
    $registro = mysqli_num_rows($info);  
  
 if($registro!=1){ 
  echo "Usuário não localizado!!!!!"; 
  echo "<br><a href='index.html'>Voltar</a>"; 
 }else{ 
  $dados = mysqli_fetch_array($info);  
 
  session_start(); 
  $_SESSION['id'] = $dados['id']; 
  $_SESSION['nome'] = $dados['login']; 
  $_SESSION['log'] = 'ativo';   
   
  header("location:controle.php"); 
 } 
?> 
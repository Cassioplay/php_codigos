<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <form action="aula2.php" method="GET">
  <tr>
<td>Nome</td>
<td><input type="text" name="login"></td>
 </tr>

  <tr>
<td>Senha</td>
<td><input type="text" name="senha"></td>
  </tr>

 <tr>
<td colspan ='2'>
  <input type="radio" value="0" name="tipo">Servidor<br>
  <input type="radio" value="1" name="tipo">Aluno
</td>

</tr>
  <tr>
<td> <input type="submit" value="Enviar"></td>
  </tr>
    
</form>
</table>
</body>
</html>
<?php

$nome = $_GET['login'];
$senha = $_GET['senha'];
$tipo = $_GET['tipo'];

echo "$nome <br>";
echo "$senha <br>";
echo "$tipo <br>";

?>
<table border="4">
<form action="">
        <tr>
            <td>Nome</td>
            <td>
                <input type="text" value="<?php echo $nome; ?>">
            </td>
        </tr>

         <tr>
            <td>Senha</td>
            <td>
                <input type="text" value="<?php echo $senha; ?>">
            </td>
        </tr>
        
        <tr> 
            <td>
                Usuário
            </td>
                <?php
                    if($tipo == 0){ ?>
                        <td>
                        <input type="radio" checked>Servidor<br>
                        <input type="radio">Aluno<br>
                        </td>
                <?php } else { ?>
                        <td>
                        <input type="radio">Servidor<br>
                        <input type="radio" checked>Aluno<br>
                        </td>
                <?php }
            ?>
        </tr>
</form>
</table>

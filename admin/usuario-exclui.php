<?php

require_once "";

require_once "../microblog-nei/src/Services/UsuarioServico.php";

require_once "../microblog-nei/src/Helpers/Utils.php";


$id = Utils::sanitizar($_GET['id'], 'inteiro');

// AO tentar abrir usuario-exclui.php sem o parametro id, redirecionamos
if(!$id) Utils::redirecionarPara("usuarios.php");


$erro = null;
$usuarioServico = new UsuarioServico();



// Tente....
try{
	// Executar o metodo de excluir passando o id de quem será excluido
	$usuarioServico->excluir($id);
} catch (Throwable $e) {

	// Deu ruim/erro? Dispare um erro e monte uma msg com os detalhes
	$erro = "Erro ao excluir usuario. <br>" .$e->getMessage();

}


?>


<div class="row">
	<article class="col-12 bg-white rounded shadow my-1 py-4">

		<h2 class="text-center">
			Excluir usuário
		</h2>

		<?php if($erro):  ?>

			<p class= "alert alert-danger text-center"><?= $erro?></p>
			<?php else: ?>
				<p class="alert alert-success text-center">Usuario excluido com sucesso</p>
				<?php endif; ?>

				<!-- Link/Botão voltar -->
				 <a href="usuarios.php" class="btn btn-secondary">Voltar</a>

			</p>

			

	</article>
</div>


<?php
require_once "../includes/rodape-admin.php";
?>


<form method="post">
<center>
<select name="atendente" class="ui dropdown" id="atendente">
    <option value="">Escolha um atendente ...</option>
   <?php
   $atendente = new \acme\models\userModel;
   $atendentes = $atendente->read();

   foreach($atendentes as $atendente):
    ?>
    <option value="<?php echo $atendente->CODIGO?>"><?php echo $atendente->NOME ?></option>
   <?php endforeach; ?>
</select>
    <button class="ui red button"><i class="check white icon"></i> Selecionar </button>
</center>
</form>

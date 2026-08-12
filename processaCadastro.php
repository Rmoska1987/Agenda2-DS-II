<?php
$nome = $_POST['nome']; /* A variavel $nome recebe o valor enviado pelo campo nome. */
$idade = $_POST['idade']; /* A variavel $idade recebe o valor enviado pelo campo idade. */
$prof = $_POST['profissao']; /* A variavel $prof recebe o valor enviado pelo campo profissao. */
$sal = $_POST['salario']; /* A variavel $sal recebe o valor enviado pelo campo salario. */
$exp = $_POST['experiencia']; /* A variavel $exp recebe o valor enviado pelo campo experiencia. */



echo "Nome " .$nome. "<br>";  /* echo exibe o conteudo na tela. */
echo "Idade " .$idade. "<br>";
echo "Profissão " .$prof. "<br>";
echo "Salário R$" .$sal. "<br><br>"; 
echo "Experiência Profissional: " .$exp. "<br><br>";
echo "Ola " .$nome.", sua idade é " .$idade." anos, você atua como " .$prof." e seu salário é de R$" .$sal." e sua última Experiencia Profissional foi" .$exp;

echo "<br><br>";

echo '<a href="cadastro.html">Voltar ao formulário</a>'; /* Botão que retorna para a página de cadastro. */
?>
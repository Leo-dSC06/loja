<?php
    // $nome="Magrão Caco Véio da Silva";
    // $cpf= 12345678906;
    // $endereco="Rua do Galo 431";
    // $telefone="51 99581-3169";

    // echo"Bom dia<br>";

    // echo"O nome digitado no cadastro é: $nome <br>";
    // echo"O CPF de $nome é: $cpf<br>";
    // echo"O endereço de $nome é: $endereco,";
    // echo" O telefone de $nome é: $telefone"


    // EX 1
    // $num1=15;
    // $num2=14;
    // $soma1e2= $num1 + $num2;

    // echo"A soma de $num1 e $num2 é igual a $soma1e2."


    //EX 2
    // $nome="Magrelo Silvinho Saliva Caco Véio";
    // $idade= 999;

    // echo"Bom dia $nome, ce tem $idade anos, ta véião menó 😂😭"


    //EX 3
    // $base = 30; 
    // $altura = 50; 
    // $area = $base * $altura;

    // echo"A área do retângulo de base $base e altura $altura é igual a $area."


    // EX 4 
    // $num= 64;
    // $dobro= $num*2;
    // echo"O dobro de $num é igual a $dobro."


    // EX 5
    // $num1 = 10;
    // $num2 = 9;
    // $num3 = 6;
    // $media = round(($num1 + $num2 + $num3) / 3, 1);

    // echo"A média aritmética de $num1, $num2 e $num3 é $media";

    // $nome = "Marcão";
    // $idade = 19;

    // echo"Olá, $nome, vocês tem $idade anos <br><br>";

    // $peso = 78.8;
    // $altura = 1.70;
    // $imc = $peso/($altura*$altura);

    // if($imc<=18){
    //     echo"IMC: $imc.<br>Bah meu tu tá um palito, engorda ae véio, ta quase sumindo da realidade. Teu IMC é ". number_format($imc,2);
    // }elseif($imc >= 19 || $imc <= 24){
    //     echo"Vamo menó! Tu ta no peso ideal pivete, continua assim. Teu IMC é ". number_format($imc,2);
    // }else{
    //     echo"IMC: $imc.<br>Baaah pae tu ta gordasso, ta virado em banha meu, vai fazer um exercício. Teu IMC é ". number_format($imc,2);
    // }

//=====================================================================ESTRUTURAS CONDICIONAIS=====================================================================================

    //EX 6
    // $num = 0;

    // if($num < 0){
    //     echo"$num é negativo.";
    // }elseif($num == 0){
    //     echo"$num é zero.";
    // }else{
    //     echo"$num é positivo.";
    // }


    //EX 7
    // $nota1 = 6;
    // $nota2 = 2;
    // $media = ($nota1 + $nota2)/2;

    // if($media >= 6){
    //     echo"Aprovado. Nota: ".number_format($media,1);
    // }elseif($media <4){
    //     echo"Reprovado. Nota: ".number_format($media,1);
    // }else{
    //     echo"Em Recuperação. Nota:".number_format($media,1);
    // }


    //EX 8
    // $idade = 19;
    // if($idade >= 18){
    //     echo"Tu tem $idade anos paizao. Pode bebe e fude carai kkkk.";
    // }else{
    //     echo"Tu tem $idade anos mlk. Ihhh meno, pode bebe não carai kkk.";
    // }


    //EX 9
    // $num = 54;
    // if($num % 2 == 0){
    //     echo"É par sim confia. Deu ".number_format($num,0);
    // }else{
    //     echo"É par não carai kkkk. Deu ".number_format($num,0);
    // }


    //EX 10
    // $num1 = 90;
    // $num2 = 80;
    // $num3 = 21;

    // if($num1 > $num2 && $num1 > $num3){
    //     echo"$num1 é maior que $num2 e $num3.";
    // }elseif($num3 > $num1 && $num3 > $num2){
    //     echo"$num3 é maior que $num2 e $num1";
    // }elseif($num2 > $num1 && $num2 > $num3){
    //     echo"$num2 é maior que $num3 e $num1";
    // }


//========================================================================EXERCICIOS=================================================================================================

    
    //VERIFICAR NÚMERO POSITIVO OU NEGATIVO

    // $num = 18;
    // if(num > 0){
    //     echo"$num é positivo.";
    // }elseif(num == 0){
    //     echo"$num é neutro.";
    // }else{
    //     echo"$num é negativo.";        
    // }


    //VERIFICAR SE É OU NÃO MAIOR DE IDADE

    // $idade = 20;
    // if($idade >= 18){
    //     echo"$idade anos é maior de idade.";
    // }else{
    //     echo"$idade anos é menor de idade.";
    // }


    //VERIFICAR SE O NÚMERO É PAR OU ÍMPAR

    // $num = 20;
    // if($num % 2 == 0){
    //     echo"O número $num é par.";
    // }else{
    //     echo"O número $num é ímpar."
    // }


    //VERIFICAR NÚMERO ENTRE 10 E 20

    // $num = (int) readline("Digite um número: ");
    // if($num < 10 || $num >20){
    //     echo"$num está fora do intervalo.";
    // }else{
    //     echo"$num está dentro do intervalo.";
    // }


//=====================================================================ESTRUTURAS DE REPETIÇÃO=====================================================================================

//EX 1

// for($i = 1; $i <= 10; $i++){
//     echo"Número $i.<br>";
// }


//EX 2

// echo"Números pares de 1 a 50:<br><br>";
// for($i = 1; $i <= 50; $i++){
//     if($i % 2 == 0){
//         echo"Número $i.<br>";
//     }
//  }


//EX 3 

// $soma = 0;
// echo"Soma dos números de 1 a 100:<br><br>";
// for($i = 1; $i <= 100; $i++){
//     $soma += $i;
// }
// echo"$soma";    


//EX 4 

// $num = 8;
// for($i = 1; $i <= 10; $i ++){
//     $res = $num * $i;
//     echo"$num x $i = $res<br>";
// }


//EX 5

// for($i = 1; $i <= 254; $i++){
//     $soma += $i;
// }
// echo"$soma";    





//=====================================================================================================================================================================================


//EX EXTRA

// for($i; $i <= 500; $i++){
//     $ehPrimo = true;

//     for($x = 2; $x < $i; $x++){
//         if($i % $x == 0){
//             $ehPrimo = false;
//             break;
//         }
//     }
//     if($ehPrimo){
//         echo"$i é primo.<br>";
//     }
// }



//=====================================================================================================================================================================================

// for incrementável
// for($i - 0; $i <= 10; $i++){
//     if($i % 2 == 0){
//         echo"Números pares: $i<br>";
//     }
// }

//for decrementável
// for($i<=90; $i>-1; $i--){
//     if($i % 2 == 1){
//         echo"Números ímpares: $i<br>";
//     }
// }

//=====================================================================================PORRAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=========================================================================


// for($i = 1; $i <= 10; $i++){
//     $raio = $i / 2;
//     echo"Para a altura $i, o raio do cilíndro é: $raio<br>";
// }



// $contador = 1; //Inicializa o contador

// while($contador<=10){
//     if($contador % 2 == 0){
//         echo"Aqui ó $contador";
//     }
//     $contador++;
// }


// FIBONACCI

// $n = 10; 

// $a = 0;  
// $b = 1;
// $contador = 0;

// while($contador < $n){
//     $c = $a;
//     $a = $b;
//     $b = $c + $b;
//     echo "Aqui ó: $a<br>";

//     $contador++;
// }


//MÉDIA DE NOTAS

// $nota1 = 10;
// $nota2 = 10;
// $nota3 = 10;
// $media = ($nota1+$nota2+$nota3)/3;

// while ($media < 7) {
//     if($media < 7){
//         echo"Nota: $media. REPROVADO.";
//     }else{
//         echo"Nota: $media. APROVADO.";
//     } 
    
// }


//POTENCIAÇÃO

// $i = 0;

// while($i <= 30){
    
//     if($i % 2 == 1){
//         echo"Números ímpares: ", $i, " Por isso eles serão elevados a potênca cúbica: ", pow($i, 3), "<br>";
//     }

//     $i++;
// }

//=====================================================================================================================================================================================

// $i = 0;

// do{
//     if($i % 2 == 0){
//         echo"Números pares: ", $i, "--> Elevados a quarta potencia: ",pow($i, 4), "<br>";
//     }
//     $i++;
// }while($i <= 40);


// $i = 1;
// $soma = 0;

// do{
//     $soma += $i; // $soma+=$i;
//     echo"A soma dos números até $i é: ", $soma, "<br>"; 
//     $i++;
// }while($i<=50)

//===========================================================================================AQUI É O DO WHILE==========================================================================================

//EX1
//SOMAR NÚMEROS DE 1 A 50

// $i=1;
// $soma=1;

// do{
//     $soma += $i;
//     echo"$soma<br>";

//     $i++;
// }while($i<=50)


//EX 2 
//EXIBIR MÚTLIPLOS DE 5 ATÉ 50

// $i = 1;
// do{
//     $multiplos=$i*5;
//     echo"Os múltiplos de 5 são: ", $multiplos, "<br>";
//     $i++;
// }

//EX 3
//EXIBIR A TABUADA DO 7

// $i = 1;
// do{
//     $res = 7*$i;
//     echo"7 x $i = $res<br>";
//     $i++;
// }while($i<=10)

//EX4

// $i = 1;
// do{
//     if($i % 3 == 0){
//         echo"O número $i é múltiplo de 3<br>";
//     }
//     $i++;
// }while($i <= 100);


//EX 5

// $i = 1;
// $fatorial = 1;

// do{
//     $fatorial *= $i;

//     if($i < 6){
//         echo"$i x ";
//     }else{
//         echo"$i = $fatorial<br>";
//     }
//     $i++;
// }while($i <= 6);

//===========================================================================================ARRAY AQUI==========================================================================================

//EXEMPLO

// $cidades = ["Porto Alegre", "Canoas", "Alvorada", "Viamão", "Gravataí", "São Leopoldo", "Cachoeirinha"];

// echo"Cidades do Rio Grande do Sul<br><br>";

// echo $cidades[0], "<br>";
// echo $cidades[1], "<br>";
// echo $cidades[2], "<br>";
// echo $cidades[3], "<br>";
// echo $cidades[4], "<br>";
// echo $cidades[5], "<br>";
// echo $cidades[6], "<br>";



//EX 1

// $estados = ["Acre<br>", "Alagoas<br>", "Amapá<br>", "Amazonas<br>", "Bahia<br>", "Ceará<br>", "Distrito Federal<br>", "Espírito Santos<br>", "Goiás<br>", "Maranhão<br>", "Mato Grosso<br>","Mato Grosso do Sul<br>","Minas Gerais<br>","Pará<br>","Paraíba<br>","Paraná<br>","Pernambuco<br>","Piauí<br>","Rio de Janeiro<br>","Rio Grande do Norte<br>","Rio Grande do Sul<br>","Rondônia<br>","Roraima<br>","Santa Catarina<br>","São Paulo<br>","Sergipe<br>","Tocantins<br>"];

// echo"Estados do Brasil em ordem alfabética<br><br>";

// $e = 0;

// while ($e <= 26) {
//     echo $estados[$e],"<br>";
//     $e++;
// }


//EX 2

// $i = 1;
// do{
//     $cliente = array("Nome1" => "Márcia<br>", "Nome2" => "Arthur<br>", "Nome3" => "Leo<br>");
//     echo $cliente["Nome$i"];
//     $i++;
// }while(count($cliente)>$i-1);

//EX 3

// $i = 1;

// do{
//     $pessoa = array("nome1" => "Fulano<br>", "idade1" => 50, "cpf1" => "<br>19874523697<br><br>", "nome2" => "Ciclano<br>", "idade2" => 50, "cpf2" => "<br>19874523697<br><br>", "nome3" => "Jorge Henrique<br>", "idade3" => 34, "cpf3" => "<br>05504523697<br><br>", "nome4" => "Pedro<br>", "idade4" => 19, "cpf4" => "<br>05182557002<br><br>", "nome5" => "Fulano<br>", "idade5" => 99, "cpf5" => "<br>66625478040<br><br>");
//     echo $pessoa["nome$i"];
//     echo $pessoa["idade$i"];
//     echo $pessoa["cpf$i"];
//     $i++;
// }while($i <= 5);

//EX 4

// $produtos = array(
//     array(
//         "nome" => "Tênis",
//         "quant" => 50,
//         "marca" => "Puma",
//         "preco" => 299.90,
//         "pago" => false
//     ),
//     array(
//         "nome" => "Iphone",
//         "quant" => 50,
//         "marca" => "Apple",
//         "preco" => 5999.99,
//         "pago" => true
//     ),
//     array(
//         "nome" => "Brinquedo",
//         "quant" => 34,
//         "marca" => "Lego",
//         "preco" => 149.90,
//         "pago" => false
//     ),
//     array(
//         "nome" => "Refri",
//         "quant" => 19,
//         "marca" => "Fruki",
//         "preco" => 5.50,
//         "pago" => true
//     ),
//     array(
//         "nome" => "AK-47",
//         "quant" => 99,
//         "marca" => "Kalashnikov Concern",
//         "preco" => 0.00,
//         "pago" => false
//     )
// );

// $i = 0;

// do {
//     echo $produtos[$i]["nome"] . "<br>";
//     echo $produtos[$i]["quant"] . "<br>";
//     echo $produtos[$i]["marca"] . "<br>";
//     echo "Preço: R$ " . $produtos[$i]["preco"] . "<br>";

//     if ($produtos[$i]["pago"]) {
//         echo "<strong>Status: PAGO</strong><br><p>---------------------------------------------------------------------------------------------------------------</p><br>";
//     } else {
//         echo "<strong>Status: NÃO PAGO </strong><br><p>---------------------------------------------------------------------------------------------------------------</p><br>";
//     }

//     $i++;
// } while ($i < count($produtos));

// $nome = array("Queijo", "Carne", "Catupiry", "Calabreso", "Frango");

// array_push($nome, "Nutella");
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_push($nome, "Chocolate");
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_push($nome, "Ritalina");
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_shift($nome);
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// echo "Número de pessoas na lista: " . count($nome) . "<br>";

//======================================

// $nome = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10);

// array_push($nome, 11);
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_push($nome, 12);
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_push($nome, 13);
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_push($nome, 14);
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_push($nome, 15);
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// array_pop($nome);
// echo "Os nomes que estão na lista: " . implode(", ", $nome) . "<br>";

// echo "Número de pessoas na lista: " . count($nome) . "<br>";




?>

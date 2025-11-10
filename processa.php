<?php

// ---CLASS: Calculadora (métodos estáticos) ---

final class Calculadora {

    //Método estático somar
    public static function somar(float $a, float $b): float {
       return $a + $b;
    }
    //Método estático subtrair
    public static function subtrair(float $a, float $b): float {
        return $a - $b;
    }
    //Método estático multiplicar
    public static function multiplicar(float $a, float $b): float {
        return $a * $b;
    }
    //Método estático dividir
    public static function dividir(float $a, float $b) {
        if ($b === 0.0) {
            // Retornamos string com erro para manter tipo informativo
            return "Erro: Divisão por zero não é permitida.";
        }
        return $a / $b;

}

public static function exibirResultado(?string $er, string $oper,?float $v1, ?float $v2, ?float $resultado){

echo "<h1>Resultado</h1>";

if (!empty($er)){
    echo '<p class="error">' . htmlspecialchars($er, ENT_QUOTES, 'UTF-8') .'</p>';


}else{
    echo  '<p>Operação: <strong>' . htmlspecialchars($oper, ENT_QUOTES, 'UTF-8') .'</strong></p>';
    echo '<p>' . htmlspecialchars($v1, ENT_QUOTES, 'UTF-8') .  '';
    
    switch ($oper){
        case 'somar':
            echo ' + ';
            break;
        case 'subtrair':
            echo ' - ';
            break;
        case 'multiplicar':
            echo ' × ';
            break;
        case 'dividir':
            echo ' ÷ ';
            break;
    }

    echo '' . htmlspecialchars($v2, ENT_QUOTES, 'UTF-8');
    echo ' = <strong>' . htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8') . '</strong></p>';
}

echo '<p><a href="index.html">Voltar</a></p>';


}

//Método estático que limpa/valida os dados de entrada
public static function parse_num($val) : ?float{
    // remove espaços
    $s = trim($val);
    // troca vírgula por ponto (aceitar 1,5 como 1.5)
    $s = str_replace(',', '.', $s);
    // remover qualquer caractere que não seja dígito, sinal, ou ponto - assim mantemos entrda simples
    // importante: para fins didáticos - em produção, use validação mais robusta
    if (!preg_match('/^\s*[+-]?\d+(?:[\.,]\d+)?\s*$/', $s)) {
        return null; // entrada inválida
    }
    return floatval($s);

}





}//fechando a classe estática Calculadora



/*Neste trecho de programa temos o programa principal da solução ou Código de controle,
este, por sua vez é responsável por receber dados, validar validar e exibir
o resultado.  
*/

// Recepção dos dados

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        // Recebendo os valores e a operação

        $valor1 = $_POST['valor1'] ?? '';
        $valor2 = $_POST['valor2'] ?? '';
        $operacao = $_POST['operacao'] ?? '';
        // Validação dos dados

        /*Converte e valida os números recebidos a partir da chamada do método estático parse_num()
        que encontra-se na classe Calculadora.*/

        $val1 = Calculadora::parse_num($valor1);
        $val2 = Calculadora::parse_num($valor2);

        $result = null;
        $error = null;
        
        
        if ($val1 === null || $val2 === null){

            $error = 'Entrada inválida. Certifique-se de informar números válidos.';


        }else{


            /*
            De acordo com a operação escolhida, executa a operação a partir da chamada 
            do método estático correspondente da operação que encontra-se na classe
            estática Calculadora.

            */

            switch ($operacao){
                case 'somar':
                    $result = Calculadora::somar($val1, $val2);
                    break;
                case 'subtrair':
                    $result = Calculadora::subtrair($val1, $val2);
                    break;
                case 'multiplicar':
                    $result = Calculadora::multiplicar($val1, $val2);
                    break;
                case 'dividir':

                    if ($val2 == 0){
                        $error = 'Erro: Divisão por zero não é permitida.';
                    
               }else{
                        $result = Calculadora::dividir($val1, $val2);
                    }
                    break;
                    default:
                    $error = 'Operação inválida.';
                    break;

        }//finaliza switch
        }//finaliza else
      
        /*Exibir resultado chamando o método estático exibirResultado()
        que encontra-se na classe estática Calculadora.
       */

        Calculadora::exibirResultado($error,$operacao,$val1,$val2,$result);

}

?>
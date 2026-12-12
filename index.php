<?php 
class ContaBancaria{

    private $titular;
    private $saldo;
    private $agencia;
    private $conta;
    private $historico;

    public function __construct($titular, $agencia, $conta)
    {
        $this -> setTitular($titular);
        $this -> saldo = 0.0;
        $this -> setAgencia($agencia);
        $this -> setConta($conta);
        
        $this -> historico = [];

    }

    public function setTitular($titular){
    $titular = trim($titular);

        if(empty($titular)){
            throw new InvalidArgumentException("Toda conta deve conter um titular");
        }

        if (strlen($titular) > 100 || strlen($titular) < 3){
            throw new InvalidArgumentException("O nome do titular deve conter entre 4 a 100 caracteres");
        }

        $this -> titular = $titular;
    }

    public function getTitular(){
        return $this -> titular;
    }

    private function setSaldo($saldo){
        if(!is_numeric($saldo)){
            throw new InvalidArgumentException("Digite um valor valido!");
        }
        $this -> saldo = $saldo;
    }

    public function getSaldo(){
        return $this -> saldo;
    }

    public function setAgencia($agencia){
    $agencia = trim($agencia);
        if(empty($agencia)){
            throw new InvalidArgumentException("A agencia precisa ser preenchida");
        }
        
        $this -> agencia = $agencia;
    }

    public function getAgencia(){
        return $this -> agencia;
    }

    public function setConta($conta){
     $conta = trim($conta);
        if(empty($conta)){
            throw new InvalidArgumentException("A conta precisa ser preenchida");
        }
       
        $this -> conta = $conta;
    }

    public function getConta(){
    return $this -> conta;
    }

    public function setHistorico($tipo, $valor){
        $this -> historico[] = 
        ["Tipo" => $tipo,
        "Valor" => $valor,
        "Saldo atual" => $this -> consultaSaldo(),
        "Data" => date("Y-m-d H:i:s"),
        ];
}

    public function getHistorico(){
        foreach ($this -> historico as $transacao){
            echo "\n Tipo: " . $transacao["Tipo"] . "\n Valor: " . $transacao["Valor"] . "\n Saldo atual: " . $transacao["Saldo atual"] . "\n Data: " . $transacao["Data"] . "\n";
        }
    }


    public function consultaSaldo(){
        echo "Saldo atual: {$this -> getSaldo()} \n";
    }

    public function sacarSaldo($valor){
        if(!is_numeric($valor)){
            throw new InvalidArgumentException("Digite um valor valido!");
        
        }
        if($valor > $this -> getSaldo() || $valor <= 0){
            throw new InvalidArgumentException("Não é possivel sacar um valor maior que o saldo atual.");
        }
        
        $valorFinal = $this -> getSaldo() - $valor;
        $this -> setSaldo($valorFinal);

    }

    public function depositarSaldo($valor){
    if(!is_numeric($valor) || $valor <= 0){
        throw new InvalidArgumentException("Precisa digitar um numero valido e maior que zero");
    }
        $this -> saldo += $valor;
    }


    public function consultaConta(){
    echo "Informacoes da conta: \n";
    echo "Titular: {$this -> getTitular()} \n";
    echo "Agencia: {$this -> getAgencia()} \n"; 
    echo "Conta: {$this -> getConta()} \n";
    }

    public function consultaHistorico(){
        return $this -> getHistorico();
    }

}  


try {

    $titular = readline("Digite o nome do titular: ");
    $agencia = readline("Digite o nome da agencia: ");
    $conta = readline("Digite o numero da conta: ");

    $titular = new ContaBancaria($titular, $agencia, $conta);
}

catch (InvalidArgumentException $e) {
    echo $e->getMessage();

}

$escolha = 0;

try{
    if(!isset($titular)){
        throw new InvalidArgumentException("A conta não foi criada!");
        
    }
}

catch (InvalidArgumentException $e) {
    echo $e->getMessage();
    exit;
}

while ($escolha !== 6){
    echo "\n1: Consulta saldo.\n";
    echo "2: Depositar dinheiro.\n";
    echo "3: Sacar saldo.\n";
    echo "4: Consulta conta. \n";
    echo "5: Consulta historico. \n";
    echo "6: Sair.\n";
    echo "Digita a opcao que deseja: ";
    
    $escolha = (int) trim(fgets(STDIN));


    if ($escolha == 1){
        $titular -> consultaSaldo();
    }

    
try {
    if ($escolha == 2){
            $saldo = readline("Digite o valor que deseja depositar: ");
            $titular -> depositarSaldo($saldo);
            $titular -> consultaSaldo();

            $titular -> setHistorico("Deposito", $saldo);
    }



    if ($escolha == 3){
        $saldo = readline("Digite o valor que deseja sacar: ");
        $titular -> sacarSaldo($saldo);
        echo "Foi sacado {$saldo} do valor da sua conta.";
        $titular -> consultaSaldo();

        $titular -> setHistorico("Saque", $saldo);
    }

    if ($escolha == 4){
    $titular -> consultaConta();

    }

    if ($escolha == 5){
        $titular -> consultaHistorico();
    }

    if ($escolha == 6){
        return;
        }

    }

catch (InvalidArgumentException $e) {
    echo $e->getMessage();
}
}
?>
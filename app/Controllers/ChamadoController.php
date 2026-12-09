<?php
declare(strict_types=1);

namespace App\Controllers;
use App\Models\Chamado;

class ChamadoController
{
    private Chamado $chamadoModel;
    public function __construct()
    {
       $this->chamadoModel = new Chamado();
    }
    public function index(): void {
        $chamados = $this->chamadoModel->listarTodos();
        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        unset($_SESSION['flash_mensagem']);

        require __DIR__ . '/Views/chamados/listar.php';
    }
    public function criar(): void 
    {
       $erros = $_SESSION['flash_erros'] ?? [];
       $dadosAntigos = $_SESSION['flash_old'] ?? [];
       unset($_SESSION['flash_erros'], $_SESSION['flash_old']);
       require __DIR__ . '/../Views/chamados/criar.php';

    }
    public function exibir(): void{
        $chamadoModel = new Chamado();
        $lista= $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
    public function salvar() : void {
        //check se requisião foi feita via POST
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('HTTP method response not allowed.');
        }
    }
    public function excluir(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID de chamado inválido para exclusão.';
            $this->redirecionar('?url=chamado/index');
        }

        $this->chamadoModel->excluir($id);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} removido com sucesso.";
        $this->redirecionar('?url=chamado/index');
    }
        private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array
    {
        $erros = [];
        $prioridadesPermitidas = ['Baixa', 'Media', 'Alta'];

        if (mb_strlen($titulo) < 5 || mb_strlen($titulo) > 120) {
            $erros[] = 'O título deve conter entre 5 e 120 caracteres.';
        }

        if (mb_strlen($descricao) < 10) {
            $erros[] = 'A descrição detalhada deve ter pelo menos 10 caracteres.';
        }

        if (!in_array($prioridade, $prioridadesPermitidas, true)) {
            $erros[] = 'A prioridade selecionada é inválida.';
        }

        return $erros;
    }

    // Método auxiliar de redirecionamento HTTP (Status 302)
    private function redirecionar(string $destino): void
    {
        header("Location: {$destino}");
        exit;
    }
}


?>
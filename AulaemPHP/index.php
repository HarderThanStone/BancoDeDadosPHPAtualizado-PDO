<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/conexao.php";
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Biblioteca - PDO</title>
  <style>
    body{ font-family: Arial, sans-serif; margin:20px; background:#f7f7f7; color:#222; }
    h1{ margin-top:0 }
    section{ background:#fff; padding:16px; border-radius:8px; margin-bottom:24px; box-shadow:0 2px 6px rgba(0,0,0,0.12); }
    table{ border-collapse:collapse; width:100%; margin-top:10px; }
    th,td{ border:1px solid #999; padding:8px; text-align:left; background:#fff; font-size:14px; }
    th{ background:#eee; font-weight:bold; }
  </style>
</head>
<body>

  <h1>Sistema de Biblioteca (PDO)</h1>

  <section>
    <h2>Autores</h2>
    <table>
      <tr><th>ID</th><th>Nome</th></tr>
      <?php
        try {
            $rs = $con->query("SELECT id, nome FROM autor ORDER BY id");
            while ($row = $rs->fetch()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".htmlspecialchars($row['nome'])."</td>";
                echo "</tr>";
            }
        } catch (Exception $e) {
            echo "<tr><td colspan='2'>Erro: " . $e->getMessage() . "</td></tr>";
        }
      ?>
    </table>
  </section>

  <section>
    <h2>Clientes</h2>
    <table>
      <tr><th>ID</th><th>Nome</th></tr>
      <?php
        try {
            $rs = $con->query("SELECT id, nome FROM cliente ORDER BY id");
            while ($row = $rs->fetch()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".htmlspecialchars($row['nome'])."</td>";
                echo "</tr>";
            }
        } catch (Exception $e) {
            echo "<tr><td colspan='2'>Erro: " . $e->getMessage() . "</td></tr>";
        }
      ?>
    </table>
  </section>

  <section>
    <h2>Livros</h2>
    <table>
      <tr><th>ID</th><th>Título</th><th>Autor</th></tr>
      <?php
        try {
            $sql = "SELECT l.id, l.titulo, a.nome AS autor
                    FROM livro l
                    JOIN autor a ON a.id = l.autor_id
                    ORDER BY l.id";
            $rs = $con->query($sql);
            while ($row = $rs->fetch()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".htmlspecialchars($row['titulo'])."</td>";
                echo "<td>".htmlspecialchars($row['autor'])."</td>";
                echo "</tr>";
            }
        } catch (Exception $e) {
            echo "<tr><td colspan='3'>Erro: " . $e->getMessage() . "</td></tr>";
        }
      ?>
    </table>
  </section>

  <section>
    <h2>Empréstimos</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Livro</th>
        <th>Cliente</th>
        <th>Data do Empréstimo</th>
        <th>Data Prevista de Devolução</th>
      </tr>
      <?php
        try {
            $sql = "SELECT e.id,
                           l.titulo    AS livro,
                           c.nome      AS cliente,
                           e.data_emprestimo,
                           e.data_prevista
                    FROM emprestimo e
                    JOIN livro l   ON l.id = e.livro_id
                    JOIN cliente c ON c.id = e.cliente_id
                    ORDER BY e.id DESC";
            $rs = $con->query($sql);
            while ($row = $rs->fetch()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".htmlspecialchars($row['livro'])."</td>";
                echo "<td>".htmlspecialchars($row['cliente'])."</td>";
                echo "<td>".$row['data_emprestimo']."</td>";
                echo "<td>".$row['data_prevista']."</td>";
                echo "</tr>";
            }
        } catch (Exception $e) {
            echo "<tr><td colspan='5'>Erro: " . $e->getMessage() . "</td></tr>";
        }
      ?>
    </table>
  </section>

  <section>
    <h2>Devoluções</h2>
    <table>
      <tr><th>ID</th><th>ID do Empréstimo</th><th>Data da Devolução</th></tr>
      <?php
        try {
            $rs = $con->query("SELECT id, emprestimo_id, data_devolucao FROM devolucao ORDER BY id DESC");
            while ($row = $rs->fetch()) {
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['emprestimo_id']."</td>";
                echo "<td>".$row['data_devolucao']."</td>";
                echo "</tr>";
            }
        } catch (Exception $e) {
            echo "<tr><td colspan='3'>Erro: " . $e->getMessage() . "</td></tr>";
        }
      ?>
    </table>
  </section>

</body>
</html>
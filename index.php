<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora com POST</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body class="container">
    <h1>Calculadora com POST</h1>

    <form METHOD="POST" action="calculadora-php.php">
        <div class="mb-3">
            <label for="numero_a" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero_a" name="numero_a">           
        </div>

        <div class="mb-3">
            <label for="numero_b" class="form-label">Digite outro número</label>
            <input type="number" class="form-control" id="numero_b" name="numero_b">
        </div>

        <div class="mb-3">
            <label for="operacao">Selecione uma operação</label>
            <select type="text" class="form-control" placeholder="selecione uma operação" id="operacao" name="operacao">
              <option value="soma"> Soma </option>
              <option value="subtracao"> Subtração </option>
              <option value="multiplicacao"> Multiplicação </option>
              <option value="divisao"> Divisaõ </option>



            </select>
        </div>

        <a href="index.php" class="btn btn-info">VOLTAR</a>
        <button type="reset" class="btn btn-warning">LIMPAR</button>
        <button type="submit" class="btn btn-success">VER RESULTADO COM PHP</button>

    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
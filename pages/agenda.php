<?php
include_once('../include/conexao.php');
include_once('../include/header.php');
echo "Conectado com sucesso!";
?>


<div class="agenda-container">

    <?php include_once('../include/sidebar.php'); ?>

    <!-- TOPO -->
    <div class="agenda-header">
        <h1>Agenda</h1>

        <select id="modoVisualizacao">
            <option value="calendario">Calendário</option>
            <option value="lista">Lista</option>
        </select>
    </div>

    <!-- CALENDÁRIO -->
    <section id="view-calendario">
        <!-- aqui entra o calendário -->
    </section>

    <!-- LISTA -->
    <section id="view-lista" style="display:none;">
        <!-- aqui entra a tabela -->
    </section>

</div>

<?php
include_once('../include/footer.php');
?>